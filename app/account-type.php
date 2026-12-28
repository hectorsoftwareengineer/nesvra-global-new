<?php

declare(strict_types=1);
require_once __DIR__ . '/data/onboarding.php';

$flows = nv_onboarding_flows();
$preselected = strtolower(trim((string) ($_GET['type'] ?? 'customer')));
if (!isset($flows[$preselected])) {
    $preselected = 'customer';
}

$authPageTitle = 'Choose account type';
$authTitle     = 'How will you use NESVRA?';
$authLead      = 'Pick your primary workspace. You can add another account type anytime.';
$authMaxW      = 'max-w-[520px]';
require __DIR__ . '/partials/auth-layout.php';
?>

<form id="acct-type-form" class="space-y-4">
    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2" role="radiogroup" aria-label="Account type">
        <?php foreach ($flows as $key => $flow): ?>
            <?php $checked = ($key === $preselected); ?>
            <label class="group relative flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition hover:border-[#0B57D0]/50 has-[:checked]:border-[#0B57D0] has-[:checked]:bg-[#EEF4FF]/60 has-[:checked]:ring-2 has-[:checked]:ring-[#0B57D0]/15">
                <input
                    type="radio"
                    name="account_type"
                    value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                    <?= $checked ? 'checked' : '' ?>
                    class="sr-only"
                >
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-[#081F5C] transition group-has-[:checked]:bg-[#0B57D0] group-has-[:checked]:text-white">
                    <i class="<?= htmlspecialchars((string) $flow['icon'], ENT_QUOTES, 'UTF-8') ?> text-base leading-none"></i>
                </span>
                <span class="min-w-0">
                    <strong class="block font-heading text-sm font-semibold text-[#111827]">
                        <?= htmlspecialchars((string) $flow['short'], ENT_QUOTES, 'UTF-8') ?>
                    </strong>
                    <span class="mt-0.5 block text-[11.5px] leading-snug text-[#64748B]">
                        <?= htmlspecialchars((string) $flow['tagline'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </span>
            </label>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="group btn-primary w-full justify-center py-3 text-sm">
        <span>Continue to verification</span>
        <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
    </button>
</form>

<p class="mt-5 text-center text-xs text-[#64748B]">
    Already verified? <a href="onboarding?flow=<?= urlencode($preselected) ?>" class="font-semibold text-[#0B57D0] hover:text-brand-orange">Jump to onboarding</a>
</p>

<script>
(function () {
    const form = document.getElementById('acct-type-form');
    if (!form) return;
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const chosen = form.querySelector('input[name="account_type"]:checked')?.value || 'customer';
        try { localStorage.setItem('nv_onboarding_type', chosen); } catch (err) {}
        window.location.href = 'verify?mode=email&type=' + encodeURIComponent(chosen);
    });
})();
</script>

<?php require __DIR__ . '/partials/auth-layout-end.php'; ?>
