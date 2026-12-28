<?php

declare(strict_types=1);
$authPageTitle = 'Sign in';
$authTitle     = 'Welcome back';
$authLead      = 'Sign in to access your codes, eSIMs, bookings and saved numbers.';
$resetDone     = isset($_GET['reset']);
require __DIR__ . '/partials/auth-layout.php';
?>

<?php if ($resetDone): ?>
    <div class="mb-4 flex items-center gap-2.5 rounded-xl bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800">
        <i class="ri-checkbox-circle-line text-base"></i>
        <span>Your password has been updated. Sign in below.</span>
    </div>
<?php endif; ?>

<!-- Primary Email & Password Form First (Fits 100% Above the Fold, Matches Reference) -->
<form
    onsubmit="event.preventDefault(); window.location.href = 'verify?mode=2fa';"
    class="space-y-3.5"
>
    <div>
        <label for="lg-email" class="block text-xs font-semibold text-[#334155]">Email</label>
        <div class="relative mt-1.5">
            <input
                id="lg-email"
                type="email"
                required
                autocomplete="username"
                placeholder="Enter your email"
                class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-3.5 pr-9 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none"
            >
            <i id="lg-email-ok" class="ri-checkbox-circle-fill pointer-events-none absolute right-3 top-1/2 hidden -translate-y-1/2 text-base text-emerald-500"></i>
        </div>
    </div>

    <div>
        <div class="flex items-center justify-between gap-2">
            <label for="lg-pw" class="block text-xs font-semibold text-[#334155]">Password</label>
            <a href="forgot-password" class="text-xs font-medium text-[#0B57D0] transition hover:text-brand-orange">Forgot password?</a>
        </div>
        <div class="relative mt-1.5">
            <input
                id="lg-pw"
                type="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
                class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-3.5 pr-10 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none"
            >
            <button type="button" data-pw-toggle="lg-pw" aria-label="Show password" class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-slate-400 transition hover:text-[#111827]">
                <i class="ri-eye-line text-base"></i>
            </button>
        </div>
    </div>

    <!-- Clean Inline Keep Signed In Row (Not a 3rd Input Box!) -->
    <label class="flex cursor-pointer select-none items-center justify-between pt-0.5">
        <span class="text-xs font-medium text-[#475569]">Keep me signed in on this device</span>
        <span class="inline-flex items-center">
            <input type="checkbox" name="remember" class="sr-only">
            <span class="nv-switch" aria-hidden="true"></span>
        </span>
    </label>

    <button type="submit" class="group btn-primary mt-1 w-full justify-center py-3 text-sm">
        <span>Continue</span>
        <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
    </button>
</form>

<!-- Divider -->
<div class="my-5 flex items-center gap-3 text-[11px] font-medium text-slate-400">
    <span class="h-px flex-1 bg-slate-200/80"></span>
    <span>or</span>
    <span class="h-px flex-1 bg-slate-200/80"></span>
</div>

<!-- Compact Single-Row Social & Passkey Buttons (Matches Reference [ G | Apple | Passkey ]) -->
<div class="grid grid-cols-3 gap-2.5">
    <button
        type="button"
        title="Continue with Google"
        aria-label="Continue with Google"
        onclick="document.getElementById('login-notice').classList.remove('hidden');"
        class="flex h-10 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 text-xs font-medium text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition hover:border-slate-300 hover:bg-[#F8FAFC]"
    >
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82Z"/>
            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24Z"/>
            <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29a11.99 11.99 0 0 0 0 10.76l3.98-3.09Z"/>
            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96Z"/>
        </svg>
        <span class="hidden sm:inline">Google</span>
    </button>

    <button
        type="button"
        title="Continue with Apple"
        aria-label="Continue with Apple"
        onclick="document.getElementById('login-notice').classList.remove('hidden');"
        class="flex h-10 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 text-xs font-medium text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition hover:border-slate-300 hover:bg-[#F8FAFC]"
    >
        <i class="ri-apple-fill text-base leading-none text-[#111827]"></i>
        <span class="hidden sm:inline">Apple</span>
    </button>

    <button
        type="button"
        title="Sign in with a passkey"
        aria-label="Sign in with a passkey"
        onclick="document.getElementById('login-notice').classList.remove('hidden');"
        class="flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 text-xs font-medium text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition hover:border-slate-300 hover:bg-[#F8FAFC]"
    >
        <i class="ri-fingerprint-line text-base leading-none text-[#0B57D0]"></i>
        <span class="hidden sm:inline">Passkey</span>
    </button>
</div>

<p id="login-notice" class="mt-3 hidden rounded-xl bg-blue-50 px-3.5 py-2 text-center text-xs font-medium text-[#0B1F5C]">
    Google, Apple and passkey sign-in activate once the live identity provider is connected.
</p>

<p class="mt-5 text-center text-[13px] text-[#64748B]">
    New to NESVRA?
    <a href="register" class="font-semibold text-[#111827] underline decoration-slate-300 underline-offset-4 transition hover:text-[#0B57D0]">Create account</a>
</p>

<!-- Demo Login: Quick Access to All 8 Workspaces -->
<?php
$demoWorkspaces = [
    ['Customer',   'dashboard/', 'ri-user-smile-line',       'Wallet, eSIMs & orders',   'ada.okafor@nesvra.example'],
    ['Agent',      'agent/',     'ri-user-star-line',        'Float & commissions',      'kemi.stores@nesvra.example'],
    ['Merchant',   'merchant/',  'ri-store-2-line',          'Storefront & settlements', 'payhub@nesvra.example'],
    ['Corporate',  'corporate/', 'ri-building-2-line',       'Budgets & approvals',      'procurement@acme.example'],
    ['Developer',  'developer/', 'ri-code-s-slash-line',     'API keys & webhooks',      'dev@kikit.example'],
    ['Partner',    'partner/',   'ri-shake-hands-line',      'Programmes & white-label', 'partner@horizon.example'],
    ['Admin',      'admin/',     'ri-shield-star-line',      'Platform & modules',       'admin@nesvra.example'],
    ['Operations', 'ops/',       'ri-customer-service-2-line','Fulfilment & support',    'ops@nesvra.example'],
];
?>
<div class="mt-6 rounded-2xl border border-slate-200/80 bg-[#F8FAFC] p-3.5">
    <div class="flex items-center justify-between gap-2">
        <span class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-[#64748B]">Demo login</span>
        <span class="rounded-full bg-[#EEF4FF] px-2 py-0.5 text-[10px] font-semibold text-[#0B57D0]">8 workspaces</span>
    </div>
    <p class="mt-1 text-[11.5px] text-[#475569]">Jump straight into any redesigned dashboard without a password:</p>

    <div class="mt-2.5 grid grid-cols-2 gap-2">
        <?php foreach ($demoWorkspaces as [$wsLabel, $wsHref, $wsIcon, $wsSub, $wsEmail]): ?>
            <a
                href="<?= htmlspecialchars($wsHref, ENT_QUOTES, 'UTF-8') ?>"
                data-demo-login
                data-demo-name="<?= htmlspecialchars($wsLabel, ENT_QUOTES, 'UTF-8') ?> Demo"
                data-demo-email="<?= htmlspecialchars($wsEmail, ENT_QUOTES, 'UTF-8') ?>"
                class="group flex items-center gap-2.5 rounded-xl border border-slate-200/80 bg-white px-2.5 py-2 text-left shadow-2xs transition hover:border-[#0B57D0]/50 hover:bg-[#EEF4FF]/40"
            >
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#EEF4FF] text-[#0B57D0] transition group-hover:bg-[#0B57D0] group-hover:text-white">
                    <i class="<?= htmlspecialchars($wsIcon, ENT_QUOTES, 'UTF-8') ?> text-sm leading-none"></i>
                </span>
                <span class="min-w-0">
                    <strong class="block truncate text-xs font-semibold text-[#111827]"><?= htmlspecialchars($wsLabel, ENT_QUOTES, 'UTF-8') ?></strong>
                    <span class="block truncate text-[10px] text-[#64748B]"><?= htmlspecialchars($wsSub, ENT_QUOTES, 'UTF-8') ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<script>
    (function() {
        var emailIn = document.getElementById('lg-email');
        var emailOk = document.getElementById('lg-email-ok');
        if (emailIn && emailOk) {
            emailIn.addEventListener('input', function() {
                var v = emailIn.value.trim();
                emailOk.classList.toggle('hidden', !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v));
            });
        }
        document.querySelectorAll('[data-demo-login]').forEach(function(link) {
            link.addEventListener('click', function() {
                try {
                    sessionStorage.setItem('nv_session', JSON.stringify({
                        name: link.getAttribute('data-demo-name') || 'NESVRA User',
                        email: link.getAttribute('data-demo-email') || 'demo@nesvra.example'
                    }));
                } catch (e) {}
            });
        });
    })();
</script>

<?php require __DIR__ . '/partials/auth-layout-end.php'; ?>
