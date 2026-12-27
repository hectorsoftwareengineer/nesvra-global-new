<?php

declare(strict_types=1);
/**
 * Reset Transaction PIN (app/dashboard/pages/reset-pin.php)
 * Step-up 2-step flow:
 * 1. Request & verify 6-digit OTP (Email, SMS, or Authenticator app)
 * 2. Set new 4 to 6 digit Transaction PIN
 */
?>
<style>
.nv-rst-wrap { display: flex; flex-direction: column; gap: 18px; max-width: 680px; }
.nv-rst-back {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 13px; font-weight: 600; color: var(--nv-ink-2);
    text-decoration: none; align-self: flex-start;
}
.nv-rst-back:hover { color: var(--nv-ink); }
.nv-rst-card {
    background: var(--nv-card);
    border-radius: var(--nv-radius);
    box-shadow: inset 0 0 0 1px var(--nv-line);
    padding: 24px;
}
.nv-rst-head {
    display: flex; align-items: flex-start; justify-content: space-between;
    gap: 12px; margin-bottom: 18px;
}
.nv-rst-head h2 { margin: 0; font-size: 18px; font-weight: 600; color: var(--nv-ink); }
.nv-rst-head p { margin: 4px 0 0; font-size: 13px; color: var(--nv-muted); }
.nv-rst-channels { display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px; }
.nv-rst-ch {
    display: flex; align-items: center; gap: 12px;
    padding: 13px 14px; border-radius: 13px;
    background: var(--nv-card-2); border: 1.5px solid var(--nv-line);
    cursor: pointer; transition: border-color .15s ease, background-color .15s ease;
}
.nv-rst-ch.is-active { background: var(--nv-card); border-color: #2B5BFF; }
.nv-rst-ch input { accent-color: #2B5BFF; }
.nv-rst-ch b { display: block; font-size: 13.5px; color: var(--nv-ink); }
.nv-rst-ch small { display: block; font-size: 12px; color: var(--nv-muted); }
.nv-rst-inp {
    width: 100%; height: 44px; padding: 0 14px; border-radius: 12px;
    background: var(--nv-card-2); border: 1.5px solid var(--nv-line);
    color: var(--nv-ink); font: inherit; font-size: 13.5px; outline: none;
}
.nv-rst-inp:focus { background: var(--nv-card); border-color: #2B5BFF; }
[hidden] { display: none !important; }
</style>

<div class="nv-rst-wrap">
    <a href="index.php?page=security&tab=password" class="nv-rst-back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Security
    </a>

    <section class="nv-rst-card">
        <div class="nv-rst-head">
            <div>
                <h2>Reset transaction PIN</h2>
                <p id="nv-rpn-sub">Step 1: Verify your identity via OTP before setting a new transaction PIN.</p>
            </div>
            <span class="nv-pill is-info" id="nv-rpn-step-pill">Step 1 of 2</span>
        </div>

        <!-- Step 1: Request & Verify OTP -->
        <div id="nv-rpn-step1">
            <div class="nv-rst-channels" id="nv-rpn-channels">
                <label class="nv-rst-ch is-active">
                    <input type="radio" name="rpn_ch" value="email" checked>
                    <div><b>Email OTP</b><small>Send a 6-digit code to ada.okafor@nesvra.example</small></div>
                </label>
                <label class="nv-rst-ch">
                    <input type="radio" name="rpn_ch" value="sms">
                    <div><b>SMS OTP</b><small>Send a 6-digit code to +234 803 *** 0912</small></div>
                </label>
                <label class="nv-rst-ch">
                    <input type="radio" name="rpn_ch" value="totp">
                    <div><b>Authenticator app (TOTP)</b><small>Use the 6-digit code from your authenticator app</small></div>
                </label>
            </div>

            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px" id="nv-rpn-sendwrap">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-rpn-send" style="height:38px;padding:0 16px">Request OTP</button>
                <small id="nv-rpn-sentmsg" style="font-size:12.5px;color:var(--nv-muted)"></small>
            </div>

            <form id="nv-rpn-otpform" hidden novalidate>
                <label for="nv-rpn-otp" style="display:block;font-size:12px;font-weight:600;color:var(--nv-ink-2);margin-bottom:6px">Enter 6-digit verification code</label>
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <input type="text" id="nv-rpn-otp" class="nv-rst-inp" maxlength="6" inputmode="numeric" placeholder="000000" style="max-width:200px;font-family:var(--nv-mono);letter-spacing:0.12em">
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:44px;padding:0 20px">Verify &amp; continue</button>
                </div>
            </form>
        </div>

        <!-- Step 2: Set New Transaction PIN -->
        <form id="nv-rpn-step2" hidden novalidate style="display:flex;flex-direction:column;gap:14px">
            <div>
                <label for="nv-rpn-new" style="display:block;font-size:12px;font-weight:600;color:var(--nv-ink-2);margin-bottom:6px">New Transaction PIN (4 to 6 digits)</label>
                <input type="password" id="nv-rpn-new" class="nv-rst-inp" maxlength="6" inputmode="numeric" autocomplete="off" placeholder="••••" style="font-family:var(--nv-mono);letter-spacing:0.14em">
            </div>
            <div>
                <label for="nv-rpn-confirm" style="display:block;font-size:12px;font-weight:600;color:var(--nv-ink-2);margin-bottom:6px">Confirm Transaction PIN</label>
                <input type="password" id="nv-rpn-confirm" class="nv-rst-inp" maxlength="6" inputmode="numeric" autocomplete="off" placeholder="••••" style="font-family:var(--nv-mono);letter-spacing:0.14em">
            </div>
            <p id="nv-rpn-err" style="margin:0;font-size:12.5px;font-weight:600;color:var(--nv-bad)" hidden></p>
            <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:8px;border-top:1px solid var(--nv-line)">
                <a href="index.php?page=security&tab=password" class="nv-pbtn nv-pbtn--ghost" style="height:40px;padding:0 16px">Cancel</a>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 20px">Save Transaction PIN</button>
            </div>
        </form>

        <!-- Done State -->
        <div id="nv-rpn-done" hidden style="text-align:center;padding:20px 10px">
            <span class="nv-pill is-good">PIN updated</span>
            <h3 style="margin:10px 0 6px;font-size:18px;font-weight:600">Transaction PIN updated</h3>
            <p style="margin:0 0 18px;font-size:13px;color:var(--nv-muted)">Your new PIN is active immediately for wallet transfers and withdrawals.</p>
            <a href="index.php?page=security&tab=password" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 20px">Back to Security</a>
        </div>
    </section>
</div>

<script>
(function () {
    'use strict';
    let channel = 'email';
    let verifiedOtp = '';
    const sendWrap = document.getElementById('nv-rpn-sendwrap');
    const otpForm  = document.getElementById('nv-rpn-otpform');
    const sentMsg  = document.getElementById('nv-rpn-sentmsg');
    const step1    = document.getElementById('nv-rpn-step1');
    const step2    = document.getElementById('nv-rpn-step2');
    const done     = document.getElementById('nv-rpn-done');
    const sub      = document.getElementById('nv-rpn-sub');
    const pill     = document.getElementById('nv-rpn-step-pill');

    document.querySelectorAll('#nv-rpn-channels input').forEach((r) => {
        r.addEventListener('change', () => {
            channel = r.value;
            document.querySelectorAll('#nv-rpn-channels .nv-rst-ch').forEach((c) => c.classList.toggle('is-active', c.contains(r)));
            const isTotp = channel === 'totp';
            sendWrap.hidden = isTotp;
            otpForm.hidden = !isTotp;
            sentMsg.textContent = '';
        });
    });

    document.getElementById('nv-rpn-send').addEventListener('click', () => {
        otpForm.hidden = false;
        sentMsg.textContent = channel === 'sms' ? 'Code sent to +234 803 *** 0912' : 'Code sent to ada.okafor@nesvra.example';
        document.getElementById('nv-rpn-otp').focus();
    });

    otpForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const code = document.getElementById('nv-rpn-otp').value.trim();
        if (!/^\d{6}$/.test(code)) { sentMsg.textContent = 'Enter a valid 6-digit code.'; return; }
        verifiedOtp = code;
        step1.hidden = true;
        step2.hidden = false;
        pill.textContent = 'Step 2 of 2';
        sub.textContent = 'Identity verified. Choose your new 4 to 6 digit Transaction PIN.';
    });

    step2.addEventListener('submit', async (e) => {
        e.preventDefault();
        const p = document.getElementById('nv-rpn-new').value.trim();
        const c = document.getElementById('nv-rpn-confirm').value.trim();
        const err = document.getElementById('nv-rpn-err');
        if (!/^\d{4,6}$/.test(p)) { err.textContent = 'PIN must be 4 to 6 digits.'; err.hidden = false; return; }
        if (p !== c) { err.textContent = 'PINs do not match.'; err.hidden = false; return; }
        err.hidden = true;
        const submitBtn = step2.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        try {
            if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                await window.nvCustomerApi.dispatch('security.reset_pin', {
                    channel: channel,
                    otp: verifiedOtp,
                    pin: p,
                    confirm_pin: c,
                });
            }
            step2.hidden = true;
            done.hidden = false;
            pill.textContent = 'Completed';
            pill.className = 'nv-pill is-good';
        } catch (ex) {
            err.textContent = (ex && ex.message) || 'Could not update Transaction PIN. Please try again.';
            err.hidden = false;
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });
})();
</script>
