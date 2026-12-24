<?php

declare(strict_types=1);
/**
 * Feedback & Complaints (app/dashboard/pages/feedback.php)
 * Product feedback / idea submissions and formal complaints with 48-hour SLA,
 * synced via localStorage (nv_support_feedback_v1) and seeded from $nvSupportFeedbackSeed.
 */

require dirname(__DIR__) . '/partials/support-data.php';

$activeTab = (($_GET['tab'] ?? '') === 'submissions') ? 'submissions' : 'submit';

$fbCategories = [
    'Checkout & Wallet',
    'Airtime & Data',
    'Travel & Bills',
    'App Experience',
];
?>
<style>
.nv-rcg-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(300px, 1fr);
    gap: var(--nv-gap);
    align-items: start;
}
@media (max-width: 960px) { .nv-rcg-grid { grid-template-columns: minmax(0, 1fr); } }

.nv-fb-form {
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.nv-fb-lbl {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink-2);
    margin-bottom: 7px;
}
.nv-fb-lbl small {
    font-weight: 500;
    color: var(--nv-muted);
}
.nv-fb-input,
.nv-fb-select,
.nv-fb-textarea {
    width: 100%;
    border-radius: 13px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    color: var(--nv-ink);
    font: inherit;
    font-size: 13.5px;
    transition: border-color .16s ease, background-color .16s ease;
    outline: none;
}
.nv-fb-input,
.nv-fb-select {
    height: 44px;
    padding: 0 14px;
}
.nv-fb-textarea {
    padding: 12px 14px;
    min-height: 112px;
    resize: vertical;
    line-height: 1.55;
}
.nv-fb-input:focus,
.nv-fb-select:focus,
.nv-fb-textarea:focus {
    background: var(--nv-card);
    border-color: #2B5BFF;
}
.nv-fb-ref-box {
    padding: 14px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    transition: border-color .18s ease, background-color .18s ease;
}
.nv-fb-ref-box.is-complaint {
    border-color: rgba(255, 138, 0, 0.48);
    background: rgba(255, 138, 0, 0.06);
}
.nv-fb-ref-box .nv-fb-select {
    background: var(--nv-card);
}
.nv-fb-outcome[hidden] {
    display: none !important;
}

.nv-rcg-navy {
    position: relative;
    overflow: hidden;
    border-radius: 22px;
    padding: 24px;
    background:
        radial-gradient(85% 85% at 95% 5%, rgba(255, 138, 0, 0.25) 0%, transparent 60%),
        linear-gradient(145deg, #061B52 0%, #0A2875 100%);
    color: #FFFFFF;
    box-shadow: 0 20px 44px -24px rgba(6, 27, 82, 0.55);
}
.nv-rcg-navy__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px; }
.nv-rcg-navy__tag { font-family: var(--nv-mono); font-size: 10.5px; padding: 3px 9px; border-radius: 999px; background: rgba(255,255,255,0.14); color: rgba(255,255,255,0.92); }
.nv-rcg-navy__hero { margin-bottom: 16px; }
.nv-rcg-navy__hero small { display: block; font-size: 12px; color: rgba(255,255,255,0.72); }
.nv-rcg-navy__hero b { display: block; font-size: 24px; font-weight: 600; letter-spacing: -0.02em; line-height: 1.2; margin-top: 4px; }
.nv-rcg-navy__copy { margin: 0 0 16px; font-size: 13px; line-height: 1.6; color: rgba(255,255,255,0.82); }
.nv-rcg-navy__dl { display: flex; flex-direction: column; gap: 10px; padding: 14px 0; border-top: 1px solid rgba(255,255,255,0.14); border-bottom: 1px solid rgba(255,255,255,0.14); font-size: 13px; }
.nv-rcg-navy__dl > div { display: flex; justify-content: space-between; gap: 12px; }
.nv-rcg-navy__dl span { color: rgba(255,255,255,0.72); }
.nv-rcg-navy__dl b { color: #FFFFFF; font-weight: 600; text-align: right; }

.nv-fb-sumcell {
    white-space: normal !important;
    min-width: 220px;
    max-width: 420px;
    line-height: 1.45;
}
.nv-fb-refmini {
    display: block;
    margin-top: 3px;
    font-family: var(--nv-mono);
    font-size: 11px;
    color: var(--nv-muted);
}
</style>

<div class="nv-ov" id="nv-fb-page">

    <!-- Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Feedback sections">
        <button type="button" data-fb-tab="submit" role="tab" aria-selected="<?= $activeTab === 'submit' ? 'true' : 'false' ?>">
            Submit feedback
        </button>
        <button type="button" data-fb-tab="submissions" role="tab" aria-selected="<?= $activeTab === 'submissions' ? 'true' : 'false' ?>">
            My submissions
            <span class="nv-tabs__badge" id="nv-fb-cnt"><?= count($nvSupportFeedbackSeed) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Submit Feedback / Complaint -->
    <div id="nv-fb-panel-submit" role="tabpanel"<?= $activeTab === 'submit' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">

            <!-- Left Form Card -->
            <section class="nv-card">
                <form id="nv-fb-form" class="nv-fb-form" novalidate>
                    <div>
                        <span class="nv-fb-lbl">Submission type</span>
                        <div class="nv-seg" role="group" aria-label="Feedback type">
                            <span class="nv-seg__thumb" aria-hidden="true"></span>
                            <button type="button" data-fb-type="Product feedback" aria-pressed="true">Product feedback / Idea</button>
                            <button type="button" data-fb-type="Formal complaint" aria-pressed="false">Formal complaint</button>
                        </div>
                    </div>

                    <div>
                        <label class="nv-fb-lbl" for="nv-fb-cat">Area / Category</label>
                        <select id="nv-fb-cat" class="nv-fb-select">
                            <?php foreach ($fbCategories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="nv-fb-ref-box" id="nv-fb-ref-box">
                        <label class="nv-fb-lbl" for="nv-fb-ref">
                            <span>Related order</span>
                            <small id="nv-fb-ref-hint">Optional for ideas</small>
                        </label>
                        <select id="nv-fb-ref" class="nv-fb-select">
                            <option value="">No specific order</option>
                            <?php foreach ($nvSupportRefs as $item): ?>
                                <option value="<?= htmlspecialchars($item['ref'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="nv-fb-lbl" for="nv-fb-details">
                            <span>Details</span>
                            <small id="nv-fb-details-hint">Share what would make NESVRA better</small>
                        </label>
                        <textarea id="nv-fb-details" class="nv-fb-textarea" placeholder="Describe your idea, experience, or issue in detail..." required></textarea>
                    </div>

                    <div class="nv-fb-outcome" id="nv-fb-outcome-wrap" hidden>
                        <label class="nv-fb-lbl" for="nv-fb-outcome">
                            <span>Desired outcome</span>
                            <small>How can we make this right?</small>
                        </label>
                        <textarea id="nv-fb-outcome" class="nv-fb-textarea" style="min-height:84px" placeholder="For example: fee reversal, manual code check, or callback from a specialist..."></textarea>
                    </div>

                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:10px;padding-top:4px">
                        <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:44px;padding:0 24px;font-size:14px">
                            Submit
                        </button>
                    </div>
                </form>
            </section>

            <!-- Right Column: Deep Navy Resolution Commitment Card -->
            <aside style="display:flex;flex-direction:column;gap:14px">
                <section class="nv-rcg-navy" aria-label="Resolution commitment">
                    <div class="nv-rcg-navy__top">
                        <span style="font-size:13px;font-weight:600">Resolution Commitment</span>
                        <span class="nv-rcg-navy__tag">48-hour SLA</span>
                    </div>
                    <div class="nv-rcg-navy__hero">
                        <small>Customer Advocacy &amp; Product Desk</small>
                        <b>Every voice is logged &amp; tracked</b>
                    </div>
                    <p class="nv-rcg-navy__copy">
                        Product ideas are reviewed weekly by our product team to prioritise upcoming releases. Formal complaints are assigned a dedicated case ID and carry a 48-hour resolution SLA.
                    </p>
                    <div class="nv-rcg-navy__dl">
                        <div><span>Product feedback / Ideas</span><b>Reviewed weekly</b></div>
                        <div><span>Formal complaints</span><b>48-hour resolution SLA</b></div>
                        <div><span>Status updates</span><b>Tracked in My submissions</b></div>
                    </div>
                </section>

                <div class="nv-footnote">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>Need urgent help with a live payment or code? <a href="index.php?page=new-ticket" style="color:#2B5BFF;font-weight:600">Open a support ticket</a>.</span>
                </div>
            </aside>

        </div>
    </div>

    <!-- Tab 2: My Submissions -->
    <div id="nv-fb-panel-submissions" role="tabpanel"<?= $activeTab === 'submissions' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-fb-q" placeholder="Search ID, category, or summary..." autocomplete="off">
                </div>
                <div class="nv-tablehead__right">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-fb-go-new" style="height:38px;padding:0 16px">New submission</button>
                </div>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-fb-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Summary</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="nv-fb-tbody"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-fb-empty" hidden style="padding:36px 20px">
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No matching submissions</b>
                <p>Try clearing your search filter or submit new feedback.</p>
            </div>
        </section>
    </div>

</div>

<div class="nv-toast" id="nv-fb-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const STORE_KEY = 'nv_support_feedback_v1';
    const SEED = <?= json_encode($nvSupportFeedbackSeed, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

    const panelSubmit = document.getElementById('nv-fb-panel-submit');
    const panelSubs   = document.getElementById('nv-fb-panel-submissions');
    const tabBtns     = Array.from(document.querySelectorAll('[data-fb-tab]'));
    const cntBadge    = document.getElementById('nv-fb-cnt');

    const typeBtns    = Array.from(document.querySelectorAll('button[data-fb-type]'));
    const catSelect   = document.getElementById('nv-fb-cat');
    const refBox      = document.getElementById('nv-fb-ref-box');
    const refHint     = document.getElementById('nv-fb-ref-hint');
    const refSelect   = document.getElementById('nv-fb-ref');
    const detailsEl   = document.getElementById('nv-fb-details');
    const detailsHint = document.getElementById('nv-fb-details-hint');
    const outcomeWrap = document.getElementById('nv-fb-outcome-wrap');
    const outcomeEl   = document.getElementById('nv-fb-outcome');
    const formEl      = document.getElementById('nv-fb-form');

    const qInput      = document.getElementById('nv-fb-q');
    const tbodyEl     = document.getElementById('nv-fb-tbody');
    const tableEl     = document.getElementById('nv-fb-table');
    const emptyEl     = document.getElementById('nv-fb-empty');
    const toastEl     = document.getElementById('nv-fb-toast');

    let curType = 'Product feedback';
    let toastTimer;

    function showToast(msg) {
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2500);
    }

    function esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function loadItems() {
        try {
            const raw = localStorage.getItem(STORE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length) return parsed;
            }
        } catch (e) {}
        try { localStorage.setItem(STORE_KEY, JSON.stringify(SEED)); } catch (e) {}
        return SEED.slice();
    }

    function saveItems(items) {
        try { localStorage.setItem(STORE_KEY, JSON.stringify(items)); } catch (e) {}
    }

    let items = loadItems();

    function switchTab(t) {
        const isSubs = t === 'submissions';
        panelSubmit.hidden = isSubs;
        panelSubs.hidden = !isSubs;
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.fbTab === t ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isSubs) u.searchParams.set('tab', 'submissions');
            else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }

    tabBtns.forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.fbTab)));
    document.getElementById('nv-fb-go-new').addEventListener('click', () => switchTab('submit'));

    function syncTypeUI() {
        const isComplaint = curType === 'Formal complaint';
        refBox.classList.toggle('is-complaint', isComplaint);
        refHint.textContent = isComplaint ? 'Recommended for complaint tracking' : 'Optional for ideas';
        detailsHint.textContent = isComplaint ? 'Include dates, amounts, and what went wrong' : 'Share what would make NESVRA better';
        outcomeWrap.hidden = !isComplaint;
    }

    typeBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curType = b.dataset.fbType;
            syncTypeUI();
        });
    });

    function statusClass(st) {
        if (st === 'Resolved') return 'is-good';
        if (st === 'Under review') return 'is-warn';
        return 'is-info';
    }

    function typeClass(tp) {
        return tp === 'Formal complaint' ? 'is-warn' : 'is-info';
    }

    function renderTable() {
        const q = (qInput.value || '').trim().toLowerCase();
        cntBadge.textContent = String(items.length);

        const filtered = items.filter((it) => {
            if (!q) return true;
            const hay = `${it.id} ${it.type} ${it.category} ${it.ref || ''} ${it.summary} ${it.status}`.toLowerCase();
            return hay.includes(q);
        });

        tbodyEl.innerHTML = filtered.map((it) => {
            const refLine = it.ref ? `<span class="nv-fb-refmini">Ref: ${esc(it.ref)}</span>` : '';
            return `
                <tr>
                    <td><span class="mono">${esc(it.id)}</span></td>
                    <td><span class="nv-pill ${typeClass(it.type)}">${esc(it.type)}</span></td>
                    <td>${esc(it.category)}</td>
                    <td class="nv-fb-sumcell">${esc(it.summary)}${refLine}</td>
                    <td>${esc(it.date)}</td>
                    <td><span class="nv-pill ${statusClass(it.status)}">${esc(it.status)}</span></td>
                </tr>
            `;
        }).join('');

        tableEl.style.display = filtered.length > 0 ? '' : 'none';
        emptyEl.hidden = filtered.length > 0;
    }

    formEl.addEventListener('submit', (e) => {
        e.preventDefault();
        const details = detailsEl.value.trim();
        if (!details) {
            showToast('Please enter details before submitting.');
            detailsEl.focus();
            return;
        }

        const isComplaint = curType === 'Formal complaint';
        const outcome = outcomeEl.value.trim();
        const summary = isComplaint && outcome
            ? `${details} (Desired outcome: ${outcome})`
            : details;

        const now = new Date();
        const dateStr = now.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        const nextNum = 313 + items.length;

        const newEntry = {
            id: `FDB-${nextNum}`,
            type: curType,
            category: catSelect.value,
            ref: refSelect.value,
            date: dateStr,
            summary: summary,
            status: 'Under review',
        };

        items.unshift(newEntry);
        saveItems(items);
        renderTable();

        formEl.reset();
        curType = 'Product feedback';
        typeBtns.forEach((b, i) => b.setAttribute('aria-pressed', i === 0 ? 'true' : 'false'));
        syncTypeUI();
        window.dispatchEvent(new Event('resize'));

        showToast(`${newEntry.id} submitted (${newEntry.type}).`);
        switchTab('submissions');
    });

    qInput.addEventListener('input', renderTable);

    syncTypeUI();
    renderTable();
})();
</script>
