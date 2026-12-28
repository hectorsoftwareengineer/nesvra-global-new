<?php

declare(strict_types=1);
$mode = strtolower(trim((string) ($_GET['mode'] ?? 'email')));
$type = strtolower(trim((string) ($_GET['type'] ?? '')));
$verifyNext = ($type !== '')
    ? 'onboarding?flow=' . rawurlencode($type)
    : ($mode === '2fa' || $mode === 'totp' ? 'dashboard/index' : 'account-type');

if ($mode === 'phone' || $mode === 'sms') {
    $authTitle = 'Check your phone';
    $authLead  = 'Enter the 6-digit code sent via SMS to +234 •••• 5678.';
} elseif ($mode === '2fa' || $mode === 'totp') {
    $authTitle = 'Two-step verification';
    $authLead  = 'Enter the 6-digit code from your authenticator app.';
} else {
    $mode = 'email';
    $authTitle = 'Verify your email';
    $authLead  = 'Enter the 6-digit code sent to a•••@example.com.';
}
require __DIR__ . '/partials/auth-layout.php';
?>

<form
    onsubmit="event.preventDefault(); window.location.href = '<?= htmlspecialchars($verifyNext, ENT_QUOTES, 'UTF-8') ?>';"
    class="space-y-4"
>
    <!-- 6-Digit Auto-Advancing OTP Inputs -->
    <div class="flex items-center justify-center gap-2 sm:gap-2.5" role="group" aria-label="6-digit verification code" data-otp-group>
        <?php for ($i = 1; $i <= 6; $i++): ?>
            <input
                type="text"
                inputmode="numeric"
                maxlength="1"
                required
                aria-label="Digit <?= $i ?>"
                autocomplete="<?= $i === 1 ? 'one-time-code' : 'off' ?>"
                class="h-12 w-11 rounded-xl border border-slate-200 bg-white text-center font-heading text-lg font-semibold text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none sm:h-13 sm:w-12"
            >
        <?php endfor; ?>
    </div>

    <?php if ($mode === '2fa' || $mode === 'totp'): ?>
        <label class="mx-auto flex max-w-[320px] cursor-pointer select-none items-center justify-between pt-1">
            <span class="text-xs font-medium text-[#475569]">Trust this device for 30 days</span>
            <span class="inline-flex items-center">
                <input type="checkbox" class="sr-only">
                <span class="nv-switch" aria-hidden="true"></span>
            </span>
        </label>
    <?php endif; ?>

    <button type="submit" class="group btn-primary w-full justify-center py-3 text-sm">
        <span>Verify code</span>
        <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
    </button>

    <div id="otp-ok" class="hidden rounded-xl bg-emerald-50 px-4 py-3 text-center text-xs font-semibold text-emerald-800">
        Code verified! Redirecting to your account activates once live identity endpoints are connected.
    </div>
</form>

<!-- Clean Real-World Secondary Actions -->
<div class="mt-5 flex flex-col items-center gap-3 text-xs text-[#64748B]">
    <div class="flex items-center justify-center gap-3">
        <button type="button" onclick="this.textContent = 'New code requested';" class="cursor-pointer font-medium text-[#0B57D0] transition hover:text-brand-orange">
            Resend code
        </button>
        <span aria-hidden="true">&middot;</span>
        <button
            type="button"
            onclick="document.getElementById('alt-methods').classList.toggle('hidden');"
            class="cursor-pointer font-medium text-[#111827] transition hover:text-[#0B57D0]"
        >
            Try another way
        </button>
    </div>

    <div id="alt-methods" class="hidden w-full max-w-xs space-y-1 rounded-2xl border border-slate-200/80 bg-[#F8FAFC] p-2 text-left">
        <?php if ($mode !== 'email'): ?>
            <a href="verify?mode=email" class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold text-[#111827] transition hover:bg-white">
                <span class="flex items-center gap-2"><i class="ri-mail-line text-sm text-[#0B57D0]"></i>Send code by email</span>
                <i class="ri-arrow-right-s-line text-slate-400"></i>
            </a>
        <?php endif; ?>
        <?php if ($mode !== 'phone' && $mode !== 'sms'): ?>
            <a href="verify?mode=phone" class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold text-[#111827] transition hover:bg-white">
                <span class="flex items-center gap-2"><i class="ri-smartphone-line text-sm text-[#0B57D0]"></i>Send code by SMS</span>
                <i class="ri-arrow-right-s-line text-slate-400"></i>
            </a>
        <?php endif; ?>
        <?php if ($mode !== '2fa' && $mode !== 'totp'): ?>
            <a href="verify?mode=2fa" class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold text-[#111827] transition hover:bg-white">
                <span class="flex items-center gap-2"><i class="ri-shield-keyhole-line text-sm text-[#0B57D0]"></i>Use authenticator app</span>
                <i class="ri-arrow-right-s-line text-slate-400"></i>
            </a>
        <?php endif; ?>
    </div>

    <a href="login" class="font-semibold text-[#111827] underline decoration-slate-300 underline-offset-4 transition hover:text-[#0B57D0]">Back to sign in</a>
</div>

<script>
    (function() {
        var group = document.querySelector('[data-otp-group]');
        if (!group) return;
        var inputs = Array.prototype.slice.call(group.querySelectorAll('input'));
        inputs.forEach(function(inp, idx) {
            inp.addEventListener('input', function() {
                inp.value = inp.value.replace(/\D/g, '').slice(0, 1);
                if (inp.value && inputs[idx + 1]) inputs[idx + 1].focus();
            });
            inp.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !inp.value && inputs[idx - 1]) {
                    inputs[idx - 1].focus();
                }
            });
            inp.addEventListener('paste', function(e) {
                var txt = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                if (!txt) return;
                e.preventDefault();
                txt.split('').forEach(function(ch, k) {
                    if (inputs[k]) inputs[k].value = ch;
                });
                if (inputs[Math.min(txt.length, 5)]) inputs[Math.min(txt.length, 5)].focus();
            });
        });
    })();
</script>

<?php require __DIR__ . '/partials/auth-layout-end.php'; ?>
