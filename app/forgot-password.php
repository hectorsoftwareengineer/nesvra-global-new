<?php

declare(strict_types=1);
$authPageTitle = 'Reset password';
$authTitle     = 'Reset your password';
$authLead      = 'Enter your email address and we will send a secure link to get you back in.';
require __DIR__ . '/partials/auth-layout.php';
?>

<form
    onsubmit="event.preventDefault(); document.getElementById('fp-ok').classList.remove('hidden');"
    class="space-y-4"
>
    <div>
        <label for="fp-email" class="block text-xs font-semibold text-[#334155]">Email</label>
        <input
            id="fp-email"
            type="email"
            required
            autocomplete="email"
            placeholder="Enter your email"
            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none"
        >
    </div>

    <button type="submit" class="group btn-primary w-full justify-center py-3 text-sm">
        <span>Send reset link</span>
        <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
    </button>

    <div id="fp-ok" class="hidden rounded-xl bg-emerald-50 px-4 py-3 text-xs font-medium leading-relaxed text-emerald-900">
        <p class="font-semibold">Reset link prepared</p>
        <p class="mt-1">If an account exists for that email, a link is on its way (expires in 30 minutes).
            <a href="reset-password.php" class="font-semibold underline">I have a reset link &rarr;</a>
        </p>
    </div>
</form>

<p class="mt-5 text-center text-[13px] text-[#64748B]">
    Remembered it?
    <a href="login.php" class="font-semibold text-[#111827] underline decoration-slate-300 underline-offset-4 transition hover:text-[#0B57D0]">Sign in</a>
</p>

<?php require __DIR__ . '/partials/auth-layout-end.php'; ?>
