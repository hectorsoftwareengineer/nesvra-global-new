<?php

declare(strict_types=1);
$authPageTitle = 'Create account';
$authTitle     = 'Create your account';
$authLead      = 'Free forever. Add a business or developer workspace anytime.';
$authMaxW      = 'max-w-[440px]';
require __DIR__ . '/partials/auth-layout.php';
$regType = strtolower(trim((string) ($_GET['type'] ?? '')));
$nextAfterReg = $regType !== ''
    ? 'account-type?type=' . rawurlencode($regType)
    : 'account-type';
?>

<form
    onsubmit="event.preventDefault(); window.location.href = '<?= htmlspecialchars($nextAfterReg, ENT_QUOTES, 'UTF-8') ?>';"
    class="space-y-3.5"
>
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <div>
            <label for="rg-first" class="block text-xs font-semibold text-[#334155]">First name</label>
            <input id="rg-first" type="text" required autocomplete="given-name" placeholder="Ada" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none">
        </div>
        <div>
            <label for="rg-last" class="block text-xs font-semibold text-[#334155]">Last name</label>
            <input id="rg-last" type="text" required autocomplete="family-name" placeholder="Okafor" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none">
        </div>
    </div>

    <div>
        <label for="rg-email" class="block text-xs font-semibold text-[#334155]">Email</label>
        <input id="rg-email" type="email" required autocomplete="email" placeholder="Enter your email" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none">
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
        <div class="sm:col-span-5">
            <label for="rg-country" class="block text-xs font-semibold text-[#334155]">Country</label>
            <select id="rg-country" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none">
                <option value="NG" data-dial="+234">Nigeria</option>
                <option value="GH" data-dial="+233">Ghana</option>
                <option value="KE" data-dial="+254">Kenya</option>
                <option value="ZA" data-dial="+27">South Africa</option>
                <option value="GB" data-dial="+44">United Kingdom</option>
                <option value="US" data-dial="+1">United States</option>
                <option value="CA" data-dial="+1">Canada</option>
                <option value="AE" data-dial="+971">UAE</option>
            </select>
        </div>

        <div class="sm:col-span-7">
            <label for="rg-phone" class="block text-xs font-semibold text-[#334155]">Mobile number</label>
            <div class="mt-1.5 flex gap-1.5">
                <select id="rg-dial" aria-label="Calling code" class="w-[78px] shrink-0 rounded-xl border border-slate-200 bg-white px-2 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] focus:border-[#0B57D0] focus:outline-none">
                    <option value="+234">+234</option>
                    <option value="+233">+233</option>
                    <option value="+254">+254</option>
                    <option value="+27">+27</option>
                    <option value="+44">+44</option>
                    <option value="+1">+1</option>
                    <option value="+971">+971</option>
                </select>
                <input id="rg-phone" type="tel" required inputmode="tel" placeholder="801 234 5678" class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none">
            </div>
        </div>
    </div>

    <div>
        <label for="rg-pw" class="block text-xs font-semibold text-[#334155]">Password</label>
        <div class="relative mt-1.5">
            <input id="rg-pw" type="password" required minlength="10" autocomplete="new-password" placeholder="Choose a password (10+ characters)" class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-3.5 pr-10 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none">
            <button type="button" data-pw-toggle="rg-pw" aria-label="Show password" class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-slate-400 transition hover:text-[#111827]">
                <i class="ri-eye-line text-base"></i>
            </button>
        </div>
        <div class="mt-1.5 flex items-center gap-3" data-pw-meter="rg-pw">
            <div class="h-1 flex-1 overflow-hidden rounded-full bg-slate-100">
                <div data-pw-bar class="h-full w-0 rounded-full transition-all duration-300"></div>
            </div>
            <span data-pw-label class="w-11 text-right text-[11px] font-semibold text-[#475569]"></span>
        </div>
    </div>

    <label class="flex cursor-pointer select-none items-start gap-2.5 pt-0.5 text-xs leading-relaxed text-[#64748B]">
        <input type="checkbox" required class="sr-only">
        <span class="nv-checkbox mt-0.5" aria-hidden="true">
            <svg width="11" height="11" viewBox="0 0 12 12" fill="none">
                <path d="M2.5 6.3 5 8.8 9.5 3.5" stroke="#FFFFFF" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <span>I agree to the <a href="legal?doc=terms" class="font-semibold text-[#111827] underline decoration-slate-300">Terms</a> and <a href="legal?doc=privacy" class="font-semibold text-[#111827] underline decoration-slate-300">Privacy Policy</a>.</span>
    </label>

    <button type="submit" class="group btn-primary mt-1 w-full justify-center py-3 text-sm">
        <span>Create account</span>
        <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
    </button>
</form>

<!-- Divider -->
<div class="my-5 flex items-center gap-3 text-[11px] font-medium text-slate-400">
    <span class="h-px flex-1 bg-slate-200/80"></span>
    <span>or</span>
    <span class="h-px flex-1 bg-slate-200/80"></span>
</div>

<!-- Compact Single-Row OAuth Sign Up -->
<div class="grid grid-cols-2 gap-2.5">
    <button
        type="button"
        onclick="document.getElementById('reg-notice').classList.remove('hidden');"
        class="flex h-10 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 text-xs font-medium text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition hover:border-slate-300 hover:bg-[#F8FAFC]"
    >
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82Z"/>
            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24Z"/>
            <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29a11.99 11.99 0 0 0 0 10.76l3.98-3.09Z"/>
            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96Z"/>
        </svg>
        <span>Google</span>
    </button>

    <button
        type="button"
        onclick="document.getElementById('reg-notice').classList.remove('hidden');"
        class="flex h-10 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 text-xs font-medium text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition hover:border-slate-300 hover:bg-[#F8FAFC]"
    >
        <i class="ri-apple-fill text-base leading-none text-[#111827]"></i>
        <span>Apple</span>
    </button>
</div>

<p id="reg-notice" class="mt-3 hidden rounded-xl bg-blue-50 px-3.5 py-2 text-center text-xs font-medium text-[#0B1F5C]">
    Google and Apple sign-up activate once the live identity provider is connected.
</p>

<p class="mt-5 text-center text-[13px] text-[#64748B]">
    Already have an account?
    <a href="login" class="font-semibold text-[#111827] underline decoration-slate-300 underline-offset-4 transition hover:text-[#0B57D0]">Sign in</a>
</p>

<script>
    (function() {
        var country = document.getElementById('rg-country');
        var dial = document.getElementById('rg-dial');
        if (country && dial) {
            country.addEventListener('change', function() {
                var opt = country.options[country.selectedIndex];
                var d = opt ? opt.getAttribute('data-dial') : '';
                if (d) dial.value = d;
            });
        }
    })();
</script>

<?php require __DIR__ . '/partials/auth-layout-end.php'; ?>
