<?php

declare(strict_types=1);
/**
 * Create Support Ticket (app/dashboard/pages/new-ticket.php)
 * 2-column .nv-rcg-grid form + Deep Navy Support SLA & Tips Card.
 * Saves new tickets to localStorage (nv_support_tickets_v1).
 */

require_once dirname(__DIR__) . '/partials/support-data.php';

$topics = ['Orders', 'Payments', 'eSIM', 'Recharge', 'Account'];
$priorities = ['Low', 'Normal', 'High', 'Urgent'];
?>
<style>
.nv-rcg-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(300px, 1fr);
    gap: var(--nv-gap);
    align-items: start;
}
@media (max-width: 960px) { .nv-rcg-grid { grid-template-columns: minmax(0, 1fr); } }

.nv-nt-form { display: flex; flex-direction: column; gap: 16px; }
.nv-nt-row2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}
@media (max-width: 580px) { .nv-nt-row2 { grid-template-columns: minmax(0, 1fr); } }

.nv-nt-field label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink-2);
    margin-bottom: 6px;
}
.nv-nt-input, .nv-nt-select, .nv-nt-textarea {
    width: 100%;
    padding: 0 13px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    color: var(--nv-ink);
    font: inherit;
    font-size: 13.5px;
    outline: none;
    transition: border-color .15s ease, background-color .15s ease;
}
.nv-nt-input, .nv-nt-select { height: 46px; }
.nv-nt-textarea {
    min-height: 132px;
    padding: 12px 13px;
    resize: vertical;
    line-height: 1.5;
}
.nv-nt-input:focus, .nv-nt-select:focus, .nv-nt-textarea:focus {
    border-color: #2B5BFF;
    background: var(--nv-card);
}

.nv-nt-filebox {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1.5px dashed var(--nv-line-2);
    background: var(--nv-card-2);
}
.nv-nt-filebox__info {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    font-size: 13px;
    color: var(--nv-ink-2);
}
.nv-nt-filebox__info span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.nv-nt-filebox__btns { display: flex; align-items: center; gap: 6px; flex: none; }

.nv-nt-err {
    font-size: 12px;
    color: var(--nv-bad);
    margin-top: 5px;
    display: none;
}
.nv-nt-err.is-show { display: block; }

/* Right Column Deep Navy SLA & Tips Card */
.nv-nt-sla {
    border-radius: 22px;
    padding: 24px;
    background:
        radial-gradient(85% 85% at 95% 5%, rgba(255, 138, 0, 0.24) 0%, transparent 60%),
        linear-gradient(145deg, #061B52 0%, #0A2875 100%);
    color: #FFFFFF;
    box-shadow: 0 20px 44px -24px rgba(6, 27, 82, 0.55);
}
.nv-nt-sla__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(255, 138, 0, 0.2);
    color: #FFB35C;
    font-size: 11.5px;
    font-weight: 600;
    margin-bottom: 12px;
}
.nv-nt-sla h3 {
    margin: 0 0 6px;
    font-size: 20px;
    font-weight: 600;
    letter-spacing: -0.02em;
    color: #FFFFFF;
}
.nv-nt-sla__lead {
    margin: 0;
    font-size: 13px;
    line-height: 1.5;
    color: rgba(255, 255, 255, 0.78);
}
.nv-nt-sla__list {
    margin: 18px 0 0;
    padding: 16px 0 0;
    border-top: 1px solid rgba(255, 255, 255, 0.14);
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 11px;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.88);
}
.nv-nt-sla__list li {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    line-height: 1.45;
}
.nv-nt-sla__list svg { flex: none; margin-top: 2px; color: #FF8A00; }
.nv-nt-sla__warn {
    margin-top: 16px;
    padding: 12px 14px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.14);
    font-size: 12.5px;
    line-height: 1.45;
    color: rgba(255, 255, 255, 0.9);
}
.nv-nt-sla__links {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 18px;
}
.nv-nt-sla__link {
    display: inline-flex;
    align-items: center;
    height: 36px;
    padding: 0 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.14);
    color: #FFFFFF;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color .16s ease;
}
.nv-nt-sla__link:hover { background: rgba(255, 255, 255, 0.24); }
</style>

<div class="nv-ov" id="nv-nt-page">
    <div class="nv-rcg-grid">

        <!-- Left Card: Ticket Form -->
        <section class="nv-card">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px">
                <div>
                    <h2 style="margin:0;font-size:18px;font-weight:600;color:var(--nv-ink)">Open a support ticket</h2>
                    <p style="margin:4px 0 0;font-size:13px;color:var(--nv-muted)">Tell us what happened and link an order or transaction if applicable.</p>
                </div>
                <a href="index.php?page=tickets" class="nv-pbtn nv-pbtn--ghost" style="height:36px;padding:0 14px;font-size:12.5px;flex:none">My tickets</a>
            </div>

            <form class="nv-nt-form" id="nv-nt-form" novalidate>
                <div class="nv-nt-row2">
                    <div class="nv-nt-field">
                        <label for="nv-nt-topic">Topic</label>
                        <select id="nv-nt-topic" class="nv-nt-select" required>
                            <?php foreach ($topics as $tp): ?>
                                <option value="<?= htmlspecialchars($tp, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($tp, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="nv-nt-field">
                        <label for="nv-nt-priority">Priority</label>
                        <select id="nv-nt-priority" class="nv-nt-select" required>
                            <?php foreach ($priorities as $pr): ?>
                                <option value="<?= htmlspecialchars($pr, ENT_QUOTES, 'UTF-8') ?>"<?= $pr === 'Normal' ? ' selected' : '' ?>><?= htmlspecialchars($pr, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="nv-nt-field">
                    <label for="nv-nt-ref">Related order / transaction</label>
                    <select id="nv-nt-ref" class="nv-nt-select">
                        <?php foreach ($nvSupportRefs as $item): ?>
                            <option value="<?= htmlspecialchars($item['ref'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                        <option value="__custom__">None / Other</option>
                    </select>
                </div>

                <div class="nv-nt-field" id="nv-nt-custom-wrap" hidden>
                    <label for="nv-nt-custom-ref">Custom reference (optional)</label>
                    <input type="text" id="nv-nt-custom-ref" class="nv-nt-input" placeholder="e.g. ORD-8401 or leave blank" autocomplete="off">
                </div>

                <div class="nv-nt-field">
                    <label for="nv-nt-subject">Subject</label>
                    <input type="text" id="nv-nt-subject" class="nv-nt-input" placeholder="Brief summary of your issue" maxlength="120" required>
                    <div class="nv-nt-err" id="nv-nt-err-subject">Please enter a subject (at least 4 characters).</div>
                </div>

                <div class="nv-nt-field">
                    <label for="nv-nt-details">
                        <span>Details</span>
                        <span id="nv-nt-charcount" style="font-weight:500;color:var(--nv-muted)">0 / 15 min chars</span>
                    </label>
                    <textarea id="nv-nt-details" class="nv-nt-textarea" placeholder="Include any relevant details, error messages, or steps you already tried (minimum 15 characters)..." required></textarea>
                    <div class="nv-nt-err" id="nv-nt-err-details">Please provide at least 15 characters of detail.</div>
                </div>

                <div class="nv-nt-field">
                    <label for="nv-nt-file">Attachment (optional)</label>
                    <input type="file" id="nv-nt-file" hidden>
                    <div class="nv-nt-filebox">
                        <div class="nv-nt-filebox__info">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                            <span id="nv-nt-filelabel">No file selected (PNG, JPG, PDF)</span>
                        </div>
                        <div class="nv-nt-filebox__btns">
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-nt-pick" style="height:32px;padding:0 12px;font-size:12px">Choose file</button>
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-nt-clearfile" style="height:32px;padding:0 10px;font-size:12px" hidden>Clear</button>
                        </div>
                    </div>
                </div>

                <div style="display:flex;align-items:center;justify-content:flex-end;gap:10px;padding-top:6px">
                    <a href="index.php?page=tickets" class="nv-pbtn nv-pbtn--ghost" style="height:44px;padding:0 18px">Cancel</a>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-nt-submit" style="height:44px;padding:0 22px">Submit ticket</button>
                </div>
            </form>
        </section>

        <!-- Right Column: Deep Navy Support SLA & Tips Card -->
        <aside class="nv-nt-sla">
            <span class="nv-nt-sla__eyebrow">24/7 Customer Care</span>
            <h3>Typical first reply: under 15 mins</h3>
            <p class="nv-nt-sla__lead">Our support specialists review wallet, order, eSIM, and bill inquiries around the clock.</p>

            <ul class="nv-nt-sla__list">
                <li>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Linking your order or transaction reference helps us pull logs immediately.</span>
                </li>
                <li>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Attach screenshots of error messages for faster digital code or eSIM checks.</span>
                </li>
                <li>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Track every reply and status update in real time from My tickets.</span>
                </li>
            </ul>

            <div class="nv-nt-sla__warn">
                <strong>Security reminder:</strong> Never share your account password, Transaction PIN, 2FA codes, or full card numbers in a support ticket. NESVRA Support will never ask for them.
            </div>

            <div class="nv-nt-sla__links">
                <a href="index.php?page=help-centre" class="nv-nt-sla__link">Help Centre</a>
                <a href="index.php?page=tickets" class="nv-nt-sla__link">My tickets</a>
            </div>
        </aside>

    </div>
</div>

<div class="nv-toast" id="nv-nt-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const STORAGE_KEY = 'nv_support_tickets_v1';
    const SEED = <?= json_encode($nvSupportTicketsSeed, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    const CUSTOMER_NAME = <?= json_encode((string) ($nvCustomerProfile['name'] ?? 'Ada Okafor'), JSON_UNESCAPED_UNICODE) ?>;

    function loadTickets() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length > 0) return parsed;
            }
        } catch (e) {}
        return JSON.parse(JSON.stringify(SEED));
    }

    function saveTickets(list) {
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(list)); } catch (e) {}
    }

    const form = document.getElementById('nv-nt-form');
    const topicEl = document.getElementById('nv-nt-topic');
    const prioEl = document.getElementById('nv-nt-priority');
    const refEl = document.getElementById('nv-nt-ref');
    const customWrap = document.getElementById('nv-nt-custom-wrap');
    const customRefEl = document.getElementById('nv-nt-custom-ref');
    const subjEl = document.getElementById('nv-nt-subject');
    const detailsEl = document.getElementById('nv-nt-details');
    const charCountEl = document.getElementById('nv-nt-charcount');
    const errSubj = document.getElementById('nv-nt-err-subject');
    const errDetails = document.getElementById('nv-nt-err-details');

    const fileInput = document.getElementById('nv-nt-file');
    const fileLabel = document.getElementById('nv-nt-filelabel');
    const pickBtn = document.getElementById('nv-nt-pick');
    const clearFileBtn = document.getElementById('nv-nt-clearfile');
    const submitBtn = document.getElementById('nv-nt-submit');
    const toastEl = document.getElementById('nv-nt-toast');

    let selectedFile = null;
    let toastTimer;

    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2800);
    }

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    refEl.addEventListener('change', () => {
        const isCustom = refEl.value === '__custom__';
        customWrap.hidden = !isCustom;
        if (isCustom) customRefEl.focus();
    });

    detailsEl.addEventListener('input', () => {
        const len = detailsEl.value.trim().length;
        charCountEl.textContent = `${len} / 15 min chars`;
        charCountEl.style.color = len >= 15 ? 'var(--nv-good)' : 'var(--nv-muted)';
        if (len >= 15) errDetails.classList.remove('is-show');
    });

    subjEl.addEventListener('input', () => {
        if (subjEl.value.trim().length >= 4) errSubj.classList.remove('is-show');
    });

    pickBtn.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', () => {
        const f = fileInput.files && fileInput.files[0];
        if (!f) return;
        selectedFile = { name: f.name, size: formatSize(f.size) };
        fileLabel.textContent = `${selectedFile.name} (${selectedFile.size})`;
        clearFileBtn.hidden = false;
    });
    clearFileBtn.addEventListener('click', () => {
        fileInput.value = '';
        selectedFile = null;
        fileLabel.textContent = 'No file selected (PNG, JPG, PDF)';
        clearFileBtn.hidden = true;
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const subject = subjEl.value.trim();
        const details = detailsEl.value.trim();
        let valid = true;

        if (subject.length < 4) {
            errSubj.classList.add('is-show');
            valid = false;
        } else {
            errSubj.classList.remove('is-show');
        }

        if (details.length < 15) {
            errDetails.classList.add('is-show');
            valid = false;
        } else {
            errDetails.classList.remove('is-show');
        }

        if (!valid) {
            showToast('Please fix the highlighted fields.');
            return;
        }

        const list = loadTickets();
        const existingIds = new Set(list.map((x) => x.id));
        let newId = '';
        do {
            newId = 'TKT-' + Math.floor(2100 + Math.random() * 7899);
        } while (existingIds.has(newId));

        const refVal = refEl.value === '__custom__' ? customRefEl.value.trim() : refEl.value;
        const newTicket = {
            id: newId,
            subject: subject,
            topic: topicEl.value,
            ref: refVal,
            priority: prioEl.value,
            status: 'Open',
            updated: 'Just now',
            attachment: selectedFile,
            messages: [
                {
                    from: CUSTOMER_NAME,
                    role: 'user',
                    time: 'Just now',
                    text: details,
                },
            ],
        };

        submitBtn.disabled = true;
        try {
            if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                const res = await window.nvCustomerApi.dispatch('support.create_ticket', {
                    id: newTicket.id,
                    subject: newTicket.subject,
                    topic: newTicket.topic,
                    ref: newTicket.ref,
                    priority: newTicket.priority,
                    details: details,
                    attachment: newTicket.attachment,
                });
                const serverId = res && res.data && ((res.data.ticket && res.data.ticket.id) || res.data.id);
                if (serverId) newTicket.id = String(serverId);
            }
            list.unshift(newTicket);
            saveTickets(list);

            showToast(`Ticket ${newTicket.id} created! Redirecting to My tickets...`);
            setTimeout(() => {
                window.location.href = 'index.php?page=tickets';
            }, 700);
        } catch (err) {
            submitBtn.disabled = false;
            showToast((err && err.message) || 'Could not create support ticket. Please try again.');
        }
    });
})();
</script>
