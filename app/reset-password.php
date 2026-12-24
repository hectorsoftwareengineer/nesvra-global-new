<?php

declare(strict_types=1);
$authPageTitle = 'Choose a new password';
$authTitle     = 'Choose a new password';
$authLead      = 'Use a strong password you do not use anywhere else.';
require __DIR__ . '/partials/auth-layout.php';
?>

<form
    onsubmit="event.preventDefault(); var p1 = document.getElementById('rs-pw').value; var p2 = document.getElementById('rs-pw2').value; if (p1 !== p2) { document.getElementById('rs-err').classList.remove('hidden'); return; } window.location.href = 'login.php?reset=1';"
    class="space-y-3.5"
>
    <div>
        <label for="rs-pw" class="block text-xs font-semibold text-[#334155]">New password</label>
        <div class="relative mt-1.5">
            <input id="rs-pw" type="password" required minlength="10" autocomplete="new-password" placeholder="10+ characters" class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-3.5 pr-10 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none">
            <button type="button" data-pw-toggle="rs-pw" aria-label="Show password" class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-slate-400 transition hover:text-[#111827]">
                <i class="ri-eye-line text-base"></i>
            </button>
        </div>
        <div class="mt-1.5 flex items-center gap-3" data-pw-meter="rs-pw">
            <div class="h-1 flex-1 overflow-hidden rounded-full bg-slate-100">
                <div data-pw-bar class="h-full w-0 rounded-full transition-all duration-300"></div>
            </div>
            <span data-pw-label class="w-11 text-right text-[11px] font-semibold text-[#475569]"></span>
        </div>
    </div>

    <div>
        <label for="rs-pw2" class="block text-xs font-semibold text-[#334155]">Confirm new password</label>
        <input id="rs-pw2" type="password" required autocomplete="new-password" placeholder="Re-enter password" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none">
    </div>

    <p id="rs-err" class="hidden text-xs font-semibold text-rose-600">Passwords do not match. Please try again.</p>

    <button type="submit" class="group btn-primary mt-1 w-full justify-center py-3 text-sm">
        <span>Save password</span>
        <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
    </button>
</form>

<p class="mt-5 text-center text-[13px] text-[#64748B]">
    <a href="login.php" class="font-semibold text-[#111827] underline decoration-slate-300 underline-offset-4 transition hover:text-[#0B57D0]">Back to sign in</a>
</p>

<?php require __DIR__ . '/partials/auth-layout-end.php'; ?>
