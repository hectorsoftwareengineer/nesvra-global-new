<?php

declare(strict_types=1);
/**
 * Help Centre (app/dashboard/pages/help-centre.php)
 * Searchable Tostra-styled FAQ page with .nv-tabs category filter
 * and 1-per-row accordion cards rendered from $nvHelpCentreFaqs.
 */

require_once dirname(__DIR__) . '/partials/support-data.php';

$hcTabs = [
    ['all',      'All topics'],
    ['payments', 'Payments'],
    ['wallet',   'Wallet'],
    ['delivery', 'Delivery & codes'],
    ['refunds',  'Refunds'],
    ['esim',     'Recharge & eSIM'],
    ['account',  'Account'],
];

$hcCounts = ['all' => count($nvHelpCentreFaqs)];
foreach ($nvHelpCentreFaqs as $faq) {
    $c = $faq['cat'];
    $hcCounts[$c] = ($hcCounts[$c] ?? 0) + 1;
}
?>
<style>
.nv-hc-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}
.nv-hc-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.nv-hc-acc {
    padding: 0;
    overflow: hidden;
    transition: border-color .18s ease, box-shadow .18s ease;
}
.nv-hc-acc.is-open {
    border-color: rgba(43, 91, 255, 0.32);
}
.nv-hc-trigger {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 16px 20px;
    background: transparent;
    border: 0;
    color: var(--nv-ink);
    font: inherit;
    text-align: left;
    cursor: pointer;
}
.nv-hc-trigger:hover {
    background: var(--nv-card-2);
}
.nv-hc-q {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.nv-hc-q__ico {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: var(--nv-card-2);
    color: #2B5BFF;
    flex: none;
}
.nv-hc-q__copy {
    min-width: 0;
}
.nv-hc-q__copy h3 {
    margin: 0;
    font-size: 14.5px;
    font-weight: 600;
    line-height: 1.35;
    color: var(--nv-ink);
}
.nv-hc-q__copy small {
    display: block;
    font-size: 12px;
    color: var(--nv-muted);
    margin-top: 2px;
}
.nv-hc-right {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex: none;
}
.nv-hc-chev {
    display: grid;
    place-items: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    transition: transform .2s ease, background-color .18s ease, color .18s ease;
}
.nv-hc-acc.is-open .nv-hc-chev {
    transform: rotate(180deg);
    background: rgba(43, 91, 255, 0.12);
    color: #2B5BFF;
}
.nv-hc-body {
    padding: 14px 20px 18px 66px;
    border-top: 1px solid var(--nv-line);
    font-size: 13.5px;
    line-height: 1.6;
    color: var(--nv-ink-2);
}
.nv-hc-body[hidden] { display: none !important; }
.nv-hc-body p { margin: 0; }
@media (max-width: 640px) {
    .nv-hc-body { padding: 14px 18px 18px; }
    .nv-hc-right .nv-pill { display: none; }
}
.nv-hc-help {
    margin-top: 16px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}
.nv-hc-help__copy { max-width: 620px; }
.nv-hc-help__copy h3 { margin: 0 0 4px; font-size: 15px; font-weight: 600; }
.nv-hc-help__copy p { margin: 0; font-size: 13px; line-height: 1.55; color: var(--nv-muted); }
.nv-hc-help__ctas { display: flex; flex-wrap: wrap; gap: 8px; }
</style>

<div class="nv-ov" id="nv-hc-page">

    <!-- Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Help centre topics">
        <?php foreach ($hcTabs as [$k, $lbl]): ?>
            <button
                type="button"
                data-hc-cat="<?= htmlspecialchars($k, ENT_QUOTES, 'UTF-8') ?>"
                role="tab"
                aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"
            >
                <?= htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8') ?>
                <span class="nv-tabs__badge"><?= (int) ($hcCounts[$k] ?? 0) ?></span>
            </button>
        <?php endforeach; ?>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Search Bar -->
    <div class="nv-hc-bar">
        <div class="nv-mkt-search" style="max-width:380px;height:40px;box-shadow:none">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="search" id="nv-hc-q" placeholder="Search payments, wallet, eSIM, refunds..." autocomplete="off">
        </div>
        <span id="nv-hc-count" style="font-size:12.5px;color:var(--nv-muted)"></span>
    </div>

    <!-- 1-per-row Accordion FAQ Cards -->
    <div class="nv-hc-list" id="nv-hc-list">
        <?php foreach ($nvHelpCentreFaqs as $idx => $faq): ?>
            <article
                class="nv-card nv-hc-acc"
                data-hc-card
                data-cat="<?= htmlspecialchars($faq['cat'], ENT_QUOTES, 'UTF-8') ?>"
                data-q="<?= htmlspecialchars(strtolower($faq['badge'] . ' ' . $faq['q'] . ' ' . $faq['a']), ENT_QUOTES, 'UTF-8') ?>"
            >
                <button
                    type="button"
                    class="nv-hc-trigger"
                    aria-expanded="false"
                    aria-controls="nv-hc-body-<?= $idx ?>"
                >
                    <div class="nv-hc-q">
                        <span class="nv-hc-q__ico" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        </span>
                        <div class="nv-hc-q__copy">
                            <h3><?= htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <small><?= htmlspecialchars($faq['badge'], ENT_QUOTES, 'UTF-8') ?> &middot; Click to read answer</small>
                        </div>
                    </div>
                    <div class="nv-hc-right">
                        <span class="nv-pill is-info"><?= htmlspecialchars($faq['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="nv-hc-chev" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                </button>

                <div class="nv-hc-body" id="nv-hc-body-<?= $idx ?>" hidden>
                    <p><?= htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- Empty Filter State -->
    <div class="nv-card nv-empty" id="nv-hc-empty" hidden>
        <span class="nv-empty__icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </span>
        <b>No matching help articles</b>
        <p>Try a different keyword or switch back to all topics.</p>
        <button type="button" class="nv-link-pill" id="nv-hc-reset" style="margin-top:8px">Reset filters</button>
    </div>

    <!-- Bottom Still Need Help Card -->
    <section class="nv-card nv-hc-help" aria-label="Still need help">
        <div class="nv-hc-help__copy">
            <h3>Still need help?</h3>
            <p>
                If your question is about a specific order, pending deposit, or eSIM line, our support team can review your reference directly.
            </p>
        </div>
        <div class="nv-hc-help__ctas">
            <a href="index.php?page=tickets" class="nv-link-pill">My tickets</a>
            <a href="index.php?page=new-ticket" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Create support ticket</a>
        </div>
    </section>

</div>

<script>
(function () {
    'use strict';
    const cards   = Array.from(document.querySelectorAll('[data-hc-card]'));
    const catBtns = Array.from(document.querySelectorAll('button[data-hc-cat]'));
    const qInput  = document.getElementById('nv-hc-q');
    const listEl  = document.getElementById('nv-hc-list');
    const emptyEl = document.getElementById('nv-hc-empty');
    const cntEl   = document.getElementById('nv-hc-count');
    let curCat    = 'all';

    /* Accordion toggle (collapsed by default, one open at a time) */
    cards.forEach((card) => {
        const btn  = card.querySelector('.nv-hc-trigger');
        const body = card.querySelector('.nv-hc-body');
        btn.addEventListener('click', () => {
            const willOpen = body.hidden;
            cards.forEach((other) => {
                other.classList.remove('is-open');
                other.querySelector('.nv-hc-trigger').setAttribute('aria-expanded', 'false');
                other.querySelector('.nv-hc-body').hidden = true;
            });
            if (willOpen) {
                card.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
                body.hidden = false;
            }
        });
    });

    function render() {
        const q = (qInput.value || '').trim().toLowerCase();
        let shown = 0;
        cards.forEach((c) => {
            const ok = (curCat === 'all' || c.dataset.cat === curCat) && (!q || c.dataset.q.includes(q));
            c.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });
        listEl.style.display = shown > 0 ? '' : 'none';
        emptyEl.hidden = shown > 0;
        cntEl.textContent = `${shown} ${shown === 1 ? 'topic' : 'topics'}`;
    }

    catBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curCat = b.dataset.hcCat;
            catBtns.forEach((x) => x.setAttribute('aria-selected', x === b ? 'true' : 'false'));
            window.dispatchEvent(new Event('resize'));
            render();
        });
    });

    qInput.addEventListener('input', render);

    document.getElementById('nv-hc-reset').addEventListener('click', () => {
        qInput.value = '';
        curCat = 'all';
        catBtns.forEach((x, i) => x.setAttribute('aria-selected', i === 0 ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        render();
    });

    render();
})();
</script>
