#!/usr/bin/env python3
"""Regenerate core/data/geo-world.php and core/data/geo-currencies.php from authoritative sources.

Sources
  - ISO 3166-1 countries and ISO 4217 currencies: pycountry
  - English names, currency symbols and minor units: Unicode CLDR via babel
  - International dialling codes: libphonenumber metadata via phonenumbers
  - Continents: flag-icons country.json (the same package that supplies assets/img/flags, MIT licence)

Usage (run on a workstation, not on the server):
  pip install pycountry babel phonenumbers
  npm pack flag-icons@7.6.0 && tar xzf flag-icons-7.6.0.tgz      # provides package/country.json
  python3 docs/tools/generate-geo.py --flag-icons package/country.json --out core/data

Review the diff before committing. Service availability per market is maintained separately in
core/data/geo.php and in Admin > Countries; this script never changes it.
"""
import argparse, json, os
import pycountry, phonenumbers
from babel import Locale
from babel.numbers import get_territory_currencies, get_currency_symbol, get_currency_precision, get_currency_name

LOCALE = Locale('en')


def php(s):
    return "'" + str(s).replace('\\', '\\\\').replace("'", "\\'") + "'"


def countries(flag_meta):
    continent = {c['code'].upper(): c.get('continent') or '' for c in flag_meta}
    rows = []
    for c in sorted(pycountry.countries, key=lambda c: c.alpha_2):
        cc = c.alpha_2
        name = LOCALE.territories.get(cc) or c.name
        code = phonenumbers.country_code_for_region(cc)
        dial = f'+{code}' if code else ''
        try:
            cur = get_territory_currencies(cc, tender=True)
            cur = cur[0] if cur else ''
        except Exception:
            cur = ''
        rows.append((cc, name, c.alpha_3, c.numeric, dial, cur, continent.get(cc, '')))
    return rows


def currencies():
    rows = []
    for c in sorted(pycountry.currencies, key=lambda c: c.alpha_3):
        code = c.alpha_3
        if code.startswith('X') and code not in ('XAF', 'XOF', 'XCD', 'XPF'):
            continue  # skip metals, testing and fund codes
        try:
            name = get_currency_name(code, locale='en')
        except Exception:
            name = c.name
        rows.append((code, name, c.numeric, get_currency_symbol(code, locale='en'), get_currency_precision(code)))
    return rows


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--flag-icons', required=True, help='path to flag-icons package/country.json')
    ap.add_argument('--out', default='core/data')
    a = ap.parse_args()
    meta = json.load(open(a.flag_icons, encoding='utf-8'))

    head_w = """<?php
/**
 * World country registry (ISO 3166-1), generated from authoritative sources:
 *  - names and codes: ISO 3166-1 via the pycountry package, English names from Unicode CLDR (babel)
 *  - dialling codes: libphonenumber metadata (phonenumbers package)
 *  - official currency: Unicode CLDR territory currency data
 *  - continent: flag-icons country metadata (flags in assets/img/flags, MIT licence)
 * Regenerate with docs/tools/generate-geo.py. Do not edit by hand.
 * Service availability per market is defined separately in core/data/geo.php ('countries').
 */
return [
"""
    lines = [f"    {php(cc)} => ['name' => {php(n)}, 'iso3' => {php(i3)}, 'num' => {php(num)}, 'dial' => {php(d)}, 'currency' => {php(cur)}, 'continent' => {php(ct)}],"
             for cc, n, i3, num, d, cur, ct in countries(meta)]
    with open(os.path.join(a.out, 'geo-world.php'), 'w', encoding='utf-8') as f:
        f.write(head_w + '\n'.join(lines) + '\n];\n')

    head_c = """<?php
/**
 * ISO 4217 currency registry, generated from pycountry (codes) and Unicode CLDR (names, symbols, minor units).
 * Display conversion is offered only for currencies that have an indicative rate in core/data/geo.php.
 * Regenerate with docs/tools/generate-geo.py. Do not edit by hand.
 */
return [
"""
    lines = [f"    {php(c)} => ['name' => {php(n)}, 'numeric' => {php(num)}, 'symbol' => {php(sym)}, 'decimals' => {dec}],"
             for c, n, num, sym, dec in currencies()]
    with open(os.path.join(a.out, 'geo-currencies.php'), 'w', encoding='utf-8') as f:
        f.write(head_c + '\n'.join(lines) + '\n];\n')
    print('wrote geo-world.php and geo-currencies.php')


if __name__ == '__main__':
    main()
