<?php

declare(strict_types=1);
/**
 * Identity Verification Page (app/dashboard/pages/verify.php)
 * Dedicated KYC submission page reached from Account -> Verification.
 * Syncs verification state via localStorage (nv_kyc_status_v1).
 */
?>
<style>
.nv-ver-wrap { display: flex; flex-direction: column; gap: 18px; max-width: 860px; }
.nv-ver-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink-2);
    text-decoration: none;
    align-self: flex-start;
}
.nv-ver-back:hover { color: var(--nv-ink); }
.nv-ver-card {
    background: var(--nv-card);
    border-radius: var(--nv-radius);
    box-shadow: inset 0 0 0 1px var(--nv-line);
    padding: 24px;
}
.nv-ver-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
}
.nv-ver-head h2 { margin: 0; font-size: 18px; font-weight: 600; color: var(--nv-ink); }
.nv-ver-head p { margin: 4px 0 0; font-size: 13px; color: var(--nv-muted); }
.nv-ver-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}
@media (max-width: 680px) { .nv-ver-grid { grid-template-columns: minmax(0, 1fr); } }
.nv-ver-span2 { grid-column: 1 / -1; }
.nv-ver-lbl { display: block; font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 6px; }
.nv-ver-sel {
    width: 100%;
    height: 44px;
    padding: 0 13px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
    font: inherit;
    font-size: 13.5px;
    outline: none;
}
.nv-ver-sel:focus { border-color: #2B5BFF; background: var(--nv-card); }
.nv-ver-drop {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px;
    border-radius: 12px;
    border: 1.5px dashed var(--nv-line-2);
    background: var(--nv-card-2);
}
.nv-ver-drop__meta { display: flex; align-items: center; gap: 10px; min-width: 0; }
.nv-ver-drop__thumb { width: 42px; height: 42px; border-radius: 8px; object-fit: cover; border: 1px solid var(--nv-line); display: none; flex: none; }
.nv-ver-drop__thumb.is-visible { display: block; }
.nv-ver-drop__name { font-size: 13px; font-weight: 500; color: var(--nv-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.nv-ver-drop__hint { display: block; font-size: 11.5px; color: var(--nv-muted); }
.nv-ver-done {
    text-align: center;
    padding: 28px 18px;
}
.nv-ver-done h3 { margin: 10px 0 6px; font-size: 18px; font-weight: 600; color: var(--nv-ink); }
.nv-ver-done p { margin: 0 0 18px; font-size: 13.5px; color: var(--nv-muted); max-width: 460px; margin-inline: auto; }
</style>

<div class="nv-ver-wrap">
    <a href="index.php?page=account&tab=verification" class="nv-ver-back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Account verification
    </a>

    <section class="nv-ver-card">
        <div class="nv-ver-head">
            <div>
                <h2>Submit identity verification</h2>
                <p>Upload a clear government ID and matching selfie to unlock Level 2 limits.</p>
            </div>
            <span class="nv-pill is-warn" id="nv-ver-pill">Not submitted</span>
        </div>

        <form id="nv-ver-form" novalidate>
            <div class="nv-ver-grid">
                <div class="nv-ver-span2">
                    <label class="nv-ver-lbl" for="nv-ver-type">Document type</label>
                    <select id="nv-ver-type" class="nv-ver-sel">
                        <option value="Passport">Passport</option>
                        <option value="National ID">National ID</option>
                        <option value="Driving licence">Driving licence</option>
                    </select>
                </div>

                <div>
                    <span class="nv-ver-lbl">Front ID document</span>
                    <div class="nv-ver-drop">
                        <div class="nv-ver-drop__meta">
                            <img src="" alt="" class="nv-ver-drop__thumb" id="nv-ver-front-thumb">
                            <div style="min-width:0">
                                <span class="nv-ver-drop__name" id="nv-ver-front-name">No file selected</span>
                                <span class="nv-ver-drop__hint">JPG, PNG or PDF up to 10 MB</span>
                            </div>
                        </div>
                        <label class="nv-pbtn nv-pbtn--ghost" style="height:34px;padding:0 12px;font-size:12px;cursor:pointer">
                            Choose file
                            <input type="file" id="nv-ver-front" accept="image/*,.pdf" hidden>
                        </label>
                    </div>
                </div>

                <div>
                    <span class="nv-ver-lbl">Selfie photo</span>
                    <div class="nv-ver-drop">
                        <div class="nv-ver-drop__meta">
                            <img src="" alt="" class="nv-ver-drop__thumb" id="nv-ver-selfie-thumb">
                            <div style="min-width:0">
                                <span class="nv-ver-drop__name" id="nv-ver-selfie-name">No file selected</span>
                                <span class="nv-ver-drop__hint">Clear front-facing photo</span>
                            </div>
                        </div>
                        <label class="nv-pbtn nv-pbtn--ghost" style="height:34px;padding:0 12px;font-size:12px;cursor:pointer">
                            Choose file
                            <input type="file" id="nv-ver-selfie" accept="image/*" hidden>
                        </label>
                    </div>
                </div>

                <div class="nv-ver-span2">
                    <label style="display:flex;align-items:flex-start;gap:10px;font-size:13px;color:var(--nv-ink-2);cursor:pointer">
                        <input type="checkbox" id="nv-ver-consent" style="margin-top:3px">
                        <span>I confirm that the uploaded document belongs to me and consent to NESVRA verifying my identity.</span>
                    </label>
                </div>
            </div>

            <p id="nv-ver-err" style="margin:10px 0 0;font-size:12.5px;font-weight:600;color:var(--nv-bad)" hidden></p>

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;padding-top:14px;border-top:1px solid var(--nv-line)">
                <a href="index.php?page=account&tab=verification" class="nv-pbtn nv-pbtn--ghost" style="height:40px;padding:0 16px">Cancel</a>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 20px">Submit for review</button>
            </div>
        </form>

        <div class="nv-ver-done" id="nv-ver-done" hidden>
            <span class="nv-pill is-info">Under review</span>
            <h3>Verification documents submitted</h3>
            <p id="nv-ver-done-desc">We are reviewing your ID document. Most checks complete within 2 hours.</p>
            <a href="index.php?page=account&tab=verification" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 20px">Return to Account</a>
        </div>
    </section>
</div>

<script>
(function () {
    'use strict';
    const KEY = 'nv_kyc_status_v1';
    const form = document.getElementById('nv-ver-form');
    const done = document.getElementById('nv-ver-done');
    const pill = document.getElementById('nv-ver-pill');
    const errEl = document.getElementById('nv-ver-err');

    let frontFile = '', selfieFile = '';
    function bindFile(inputId, nameId, thumbId, setter) {
        document.getElementById(inputId).addEventListener('change', (e) => {
            const f = e.target.files?.[0];
            if (!f) return;
            setter(f.name);
            document.getElementById(nameId).textContent = f.name;
            const th = document.getElementById(thumbId);
            if (f.type.startsWith('image/')) {
                const r = new FileReader();
                r.onload = () => { th.src = r.result; th.classList.add('is-visible'); };
                r.readAsDataURL(f);
            } else {
                th.classList.remove('is-visible');
            }
        });
    }
    bindFile('nv-ver-front', 'nv-ver-front-name', 'nv-ver-front-thumb', (v) => { frontFile = v; });
    bindFile('nv-ver-selfie', 'nv-ver-selfie-name', 'nv-ver-selfie-thumb', (v) => { selfieFile = v; });

    function showDone(docType) {
        form.hidden = true;
        done.hidden = false;
        pill.textContent = 'Under review';
        pill.className = 'nv-pill is-info';
        document.getElementById('nv-ver-done-desc').textContent = `Your ${docType || 'identity document'} is under review. Most checks complete within 2 hours.`;
    }

    try {
        const cur = JSON.parse(localStorage.getItem(KEY) || 'null');
        if (cur && cur.status === 'Under review') showDone(cur.docType);
    } catch (e) {}

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!frontFile) { errEl.textContent = 'Please upload the front of your ID document.'; errEl.hidden = false; return; }
        if (!selfieFile) { errEl.textContent = 'Please upload a selfie photo.'; errEl.hidden = false; return; }
        if (!document.getElementById('nv-ver-consent').checked) { errEl.textContent = 'Please confirm identity verification consent.'; errEl.hidden = false; return; }
        errEl.hidden = true;
        const docType = document.getElementById('nv-ver-type').value;
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        try {
            if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                await window.nvCustomerApi.dispatch('verify.submit', {
                    doc_type: docType,
                    front_file: frontFile,
                    selfie_file: selfieFile,
                    consent: true,
                });
            }
            try {
                localStorage.setItem(KEY, JSON.stringify({
                    status: 'Under review',
                    docType,
                    frontFile,
                    frontName: frontFile,
                    selfieName: selfieFile,
                }));
            } catch (ex) {}
            showDone(docType);
        } catch (err) {
            errEl.textContent = (err && err.message) || 'Could not submit verification documents. Please try again.';
            errEl.hidden = false;
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });
})();
</script>
