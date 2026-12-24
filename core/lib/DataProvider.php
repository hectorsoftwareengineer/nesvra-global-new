<?php
/**
 * Central data provider used by every view.
 * Reads the bundled catalogue and datasets through the local adapter. With the http adapter each method
 * maps to an API endpoint (see the comment above each method) and the adapter performs the HTTP call.
 */
class NesvraData
{
    private array $cache = [];

    public function __construct(private NesvraAdapter $adapter)
    {
    }

    public function adapter(): NesvraAdapter
    {
        return $this->adapter;
    }

    private function d(string $key)
    {
        return $GLOBALS['NV_DATA'][$key] ?? [];
    }

    private function lazy(string $file)
    {
        if (!isset($this->cache[$file])) {
            $this->cache[$file] = require NESVRA_APP . '/data/' . $file . '.php';
        }
        return $this->cache[$file];
    }

    /** True when pages read from the NESVRA API instead of the bundled registries. */
    public function live(): bool
    {
        return $this->adapter instanceof HttpApiAdapter;
    }

    /** Endpoints that failed during this request, so views can show an honest "could not load" state. */
    public array $errors = [];

    /**
     * Calls a read endpoint once per request. Returns the response data, or null when the call failed.
     * A failed read never falls back to bundled records: the page shows that the data could not be loaded.
     */
    private function remote(string $endpoint, array $params = [])
    {
        $key = 'r:' . $endpoint . ':' . md5(serialize($params));
        if (!array_key_exists($key, $this->cache)) {
            $r = $this->adapter->call($endpoint, $params);
            if (empty($r['ok'])) {
                $this->errors[$endpoint] = $r['error'] ?? ['code' => 'failed'];
            }
            $this->cache[$key] = !empty($r['ok']) ? $r['data'] : null;
        }
        return $this->cache[$key];
    }

    /** Dataset name => dedicated list endpoint. Others use workspace.datasets.list. */
    private const DATASET_ENDPOINTS = [
        'orders' => 'orders.list', 'transactions' => 'wallet.transactions', 'sessions' => 'me.sessions.list',
        'float_ledger' => 'agent.float.ledger', 'commissions' => 'agent.commissions', 'settlements' => 'merchant.settlements',
        'departments' => 'corporate.departments', 'users' => 'admin.users.list', 'journal' => 'admin.ledger.journals', 'audit' => 'admin.audit',
    ];

    /** catalogue.products.list */
    public function products(array $f = []): array
    {
        if ($this->live()) {
            $data = $this->remote('catalogue.products.list', array_filter($f + ['market' => market()], fn($v) => $v !== null && $v !== ''));
            return is_array($data) ? array_values($data) : [];
        }
        $list = array_values($this->d('products'));
        $list = array_filter($list, function ($p) use ($f) {
            if (!empty($f['division']) && $p['division'] !== $f['division']) return false;
            if (!empty($f['sub']) && $p['sub'] !== $f['sub']) return false;
            if (!empty($f['brand']) && $p['brand_slug'] !== $f['brand']) return false;
            if (!empty($f['country']) && $p['countries'] !== '*' && !in_array($f['country'], $p['countries'], true)) return false;
            if (!empty($f['q'])) {
                $hay = strtolower($p['name'] . ' ' . $p['brand'] . ' ' . $p['sub'] . ' ' . $p['division']);
                foreach (preg_split('/\s+/', strtolower(trim($f['q']))) as $w) {
                    if ($w !== '' && strpos($hay, $w) === false) return false;
                }
            }
            return true;
        });
        $sort = $f['sort'] ?? 'popular';
        usort($list, function ($a, $b) use ($sort) {
            return match ($sort) {
                'newest' => strcmp($b['created'], $a['created']),
                'price-asc' => $a['price_from'] <=> $b['price_from'],
                default => $b['popularity'] <=> $a['popularity'],
            };
        });
        if (!empty($f['limit'])) {
            $list = array_slice($list, 0, (int) $f['limit']);
        }
        return $list;
    }

    /** catalogue.products.show */
    public function product(string $slug): ?array
    {
        if ($this->live()) {
            $data = $this->remote('catalogue.products.show', ['slug' => $slug, 'market' => market()]);
            return is_array($data) && $data ? $data : null;
        }
        return $this->d('products')[$slug] ?? null;
    }

    public function brands(?string $division = null): array
    {
        $out = [];
        foreach ($this->products(['division' => $division]) as $p) {
            $out[$p['brand_slug']] ??= ['slug' => $p['brand_slug'], 'name' => $p['brand'], 'colors' => $p['colors'], 'icon' => $p['icon'], 'count' => 0, 'divisions' => []];
            $out[$p['brand_slug']]['count']++;
            $out[$p['brand_slug']]['divisions'][$p['division']] = true;
        }
        ksort($out);
        return $out;
    }

    /** esim.plans.list */
    public function esimPlans(array $f = []): array
    {
        if ($this->live()) {
            $data = $this->remote('esim.plans.list', array_filter($f, fn($v) => $v !== null && $v !== ''));
            return is_array($data) ? array_values($data) : [];
        }
        $list = array_values($this->d('esim'));
        return array_values(array_filter($list, function ($p) use ($f) {
            if (!empty($f['scope']) && $p['scope'] !== $f['scope']) return false;
            if (!empty($f['target']) && $p['target'] !== $f['target']) return false;
            return true;
        }));
    }

    public function esimPlan(string $slug): ?array
    {
        if ($this->live()) {
            foreach ($this->esimPlans() as $p) {
                if (($p['slug'] ?? '') === $slug) return $p;
            }
            return null;
        }
        return $this->d('esim')[$slug] ?? null;
    }

    /** Workspace datasets: app/data/datasets.php */
    public function dataset(string $name): array
    {
        $specs = $this->lazy('datasets');
        if (!isset($this->cache['ds_' . $name])) {
            if ($this->live() && isset($specs[$name]) && !empty($specs[$name]['cols'])) {
                $spec = $specs[$name];
                $ep = self::DATASET_ENDPOINTS[$name] ?? 'workspace.datasets.list';
                $q = ['per_page' => 100] + ($ep === 'workspace.datasets.list' ? ['name' => $name] : []);
                $rows = $this->remote($ep, $q);
                $shape = generate_dataset(['cols' => $spec['cols'], 'id' => $spec['id'] ?? null, 'filters' => $spec['filters'] ?? []] + ['n' => 0], $name);
                $shape['rows'] = is_array($rows) ? array_values($rows) : [];
                $shape['unavailable'] = !is_array($rows);
                $this->cache['ds_' . $name] = $shape;
            } elseif ($name === 'fx_rates') {
                $this->cache['ds_' . $name] = $this->fxRates();
            } elseif (isset($specs[$name]) && !empty($specs[$name]['cols'])) {
                $this->cache['ds_' . $name] = generate_dataset($specs[$name], $name);
            } else {
                $this->cache['ds_' . $name] = ['id' => 'id', 'columns' => [], 'all_columns' => [], 'rows' => [], 'filters' => []];
            }
        }
        return $this->cache['ds_' . $name];
    }

    /** Indicative FX table derived from the same reference rates used for price display, so pages agree. */
    private function fxRates(): array
    {
        $rows = [];
        foreach (currencies() as $code => $c) {
            if ($code === 'USD') continue;
            $spread = in_array($code, ['EUR', 'GBP', 'CAD'], true) ? 0.6 : 1.8;
            $rows[] = ['code' => 'USD-' . $code, 'pair' => 'USD/' . $code, 'mid' => $c['rate'], 'buy' => round($c['rate'] * (1 - $spread / 200), 4), 'sell' => round($c['rate'] * (1 + $spread / 200), 4), 'spread' => $spread, 'source' => 'Indicative reference rate', 'updated' => '2026-11-25 18:00'];
        }
        $cols = [
            ['k' => 'pair', 'l' => 'Pair', 't' => 'strong'], ['k' => 'mid', 'l' => 'Indicative mid', 't' => 'text'], ['k' => 'buy', 'l' => 'We buy', 't' => 'text'], ['k' => 'sell', 'l' => 'We sell', 't' => 'text'],
            ['k' => 'spread', 'l' => 'Spread', 't' => 'pct'], ['k' => 'source', 'l' => 'Source', 't' => 'text'], ['k' => 'updated', 'l' => 'Updated', 't' => 'date']];
        return ['id' => 'code', 'filters' => [], 'rows' => $rows, 'columns' => $cols, 'all_columns' => array_merge([['k' => 'code', 'l' => 'Reference', 't' => 'mono']], $cols)];
    }

    public function record(string $dataset, string $id): ?array
    {
        if ($this->live()) {
            $data = $this->remote('workspace.datasets.show', ['name' => $dataset, 'id' => $id]);
            return is_array($data) && $data ? $data : null;
        }
        $ds = $this->dataset($dataset);
        foreach ($ds['rows'] as $r) {
            if ((string) ($r[$ds['id'] ?? 'id'] ?? '') === $id) {
                return $r;
            }
        }
        return null;
    }

    /** content.articles.list */
    public function articles(): array { return $this->lazy('content-blog'); }
    public function article(string $slug): ?array { return $this->articles()[$slug] ?? null; }
    /** content.press.list */
    public function press(): array { return $this->lazy('content-press'); }
    public function pressRelease(string $slug): ?array { return $this->press()[$slug] ?? null; }
    /** content.knowledge.list */
    public function knowledge(): array { return $this->lazy('content-knowledge'); }
    public function faqs(): array { return $this->lazy('content-faq'); }
    public function legal(): array { return $this->lazy('content-legal'); }
    public function pages(): array
    {
        if (!isset($this->cache['pages-merged'])) {
            $pages = $this->lazy('content-pages');
            $extra = $this->lazy('content-help');
            foreach ($extra as $group => $entries) {
                foreach ($entries as $key => $blocks) {
                    $have = [];
                    foreach ($pages[$group][$key] ?? [] as $b) { if (isset($b['h'])) $have[$b['h']] = true; }
                    foreach ($blocks as $b) {
                        if (isset($b['h'], $have[$b['h']])) continue;
                        $pages[$group][$key][] = $b;
                    }
                }
            }
            $this->cache['pages-merged'] = $pages;
        }
        return $this->cache['pages-merged'];
    }
    public function workspaces(): array { return $this->lazy('workspaces'); }
}

function db(): NesvraData
{
    return $GLOBALS['NV_DB'];
}
