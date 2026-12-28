<?php

declare(strict_types=1);
require_once __DIR__ . '/data/onboarding.php';

$flows = nv_onboarding_flows();
$flowKey = strtolower(trim((string) ($_GET['flow'] ?? $_GET['type'] ?? 'customer')));
if (!isset($flows[$flowKey])) {
    $flowKey = 'customer';
}

$flow = $flows[$flowKey];
$steps = $flow['steps'];
$totalSteps = count($steps);
$stepIndex = max(0, min($totalSteps - 1, (int) ($_GET['step'] ?? 0)));
$currentStep = $steps[$stepIndex];
$isLast = ($stepIndex === $totalSteps - 1);
$isStatus = empty($currentStep['fields']);

$nextUrl = $isLast
    ? (string) $flow['done']
    : 'onboarding?flow=' . rawurlencode($flowKey) . '&step=' . ($stepIndex + 1);
$prevUrl = $stepIndex > 0
    ? 'onboarding?flow=' . rawurlencode($flowKey) . '&step=' . ($stepIndex - 1)
    : 'account-type?type=' . rawurlencode($flowKey);

$authPageTitle = $flow['name'] . ' — ' . $currentStep['title'];
$authTitle     = $currentStep['title'];
$authLead      = $currentStep['intro'];
$authMaxW      = 'max-w-[500px]';
require __DIR__ . '/partials/auth-layout.php';
?>

<!-- Category + Stepper Header -->
<div class="mb-5">
    <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center gap-2 rounded-full bg-[#EEF4FF] px-3 py-1 text-[11px] font-semibold text-[#0B57D0]">
            <i class="<?= htmlspecialchars((string) $flow['icon'], ENT_QUOTES, 'UTF-8') ?> text-sm leading-none"></i>
            <span><?= htmlspecialchars((string) $flow['name'], ENT_QUOTES, 'UTF-8') ?></span>
        </span>
        <span class="font-mono text-[11px] font-medium text-[#64748B]">
            Step <?= $stepIndex + 1 ?> of <?= $totalSteps ?>
        </span>
    </div>

    <ol class="mt-3 grid gap-1.5" style="grid-template-columns: repeat(<?= $totalSteps ?>, minmax(0, 1fr));" aria-label="Onboarding progress">
        <?php foreach ($steps as $i => $st): ?>
            <li
                class="h-1.5 rounded-full transition-colors <?= $i < $stepIndex ? 'bg-[#0B57D0]' : ($i === $stepIndex ? 'bg-brand-orange' : 'bg-slate-200') ?>"
                title="<?= htmlspecialchars((string) $st['title'], ENT_QUOTES, 'UTF-8') ?>"
            ></li>
        <?php endforeach; ?>
    </ol>
</div>

<?php if (!$isStatus): ?>
<form id="ob-form" data-ob-flow="<?= htmlspecialchars($flowKey, ENT_QUOTES, 'UTF-8') ?>" data-next-url="<?= htmlspecialchars($nextUrl, ENT_QUOTES, 'UTF-8') ?>" class="space-y-3.5">
    <?php foreach ($currentStep['fields'] as $fd):
        [$name, $label, $type, $opts] = $fd;
        $id = 'ob-' . $flowKey . '-' . $name;
        $req = !empty($opts['required']);
        $ph = (string) ($opts['placeholder'] ?? '');
        $hint = (string) ($opts['hint'] ?? '');
        $val = (string) ($opts['value'] ?? '');
    ?>
        <?php if ($type === 'checkbox'): ?>
            <label for="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/70 px-3.5 py-2.5 text-xs leading-relaxed text-[#475569]">
                <input id="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" type="checkbox" <?= $req ? 'required' : '' ?> class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#0B57D0]">
                <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?><?= $req ? ' <span class="text-rose-500">*</span>' : '' ?></span>
            </label>
        <?php elseif ($type === 'file'): ?>
            <div>
                <span class="block text-xs font-semibold text-[#334155]"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                <label for="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" class="mt-1.5 flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-4 py-3 text-xs text-[#475569] transition hover:border-[#0B57D0] hover:bg-[#EEF4FF]/40">
                    <span class="inline-flex items-center gap-2 font-medium text-[#111827]">
                        <i class="ri-upload-cloud-2-line text-base text-[#0B57D0]"></i>
                        <span data-file-label="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>">Choose PDF, JPG or PNG</span>
                    </span>
                    <span class="rounded-full bg-white px-2.5 py-1 text-[10.5px] font-semibold text-[#0B57D0] shadow-2xs ring-1 ring-slate-200">Browse</span>
                    <input id="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" type="file" accept=".pdf,.jpg,.jpeg,.png" class="sr-only" data-ob-file>
                </label>
                <?php if ($hint !== ''): ?>
                    <p class="mt-1 text-[11px] text-[#64748B]"><?= htmlspecialchars($hint, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
        <?php elseif ($type === 'select'): ?>
            <div>
                <label for="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" class="block text-xs font-semibold text-[#334155]">
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?><?= $req ? ' <span class="text-rose-500">*</span>' : '' ?>
                </label>
                <select id="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" <?= $req ? 'required' : '' ?> class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none">
                    <?php foreach ((array) ($opts['options'] ?? []) as $optVal => $optLabel): ?>
                        <option value="<?= htmlspecialchars((string) $optVal, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $optLabel, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if ($hint !== ''): ?>
                    <p class="mt-1 text-[11px] text-[#64748B]"><?= htmlspecialchars($hint, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
        <?php elseif ($type === 'textarea'): ?>
            <div>
                <label for="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" class="block text-xs font-semibold text-[#334155]">
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?><?= $req ? ' <span class="text-rose-500">*</span>' : '' ?>
                </label>
                <textarea id="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" rows="2" <?= $req ? 'required' : '' ?> placeholder="<?= htmlspecialchars($ph, ENT_QUOTES, 'UTF-8') ?>" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none"></textarea>
                <?php if ($hint !== ''): ?>
                    <p class="mt-1 text-[11px] text-[#64748B]"><?= htmlspecialchars($hint, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div>
                <label for="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" class="block text-xs font-semibold text-[#334155]">
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?><?= $req ? ' <span class="text-rose-500">*</span>' : '' ?>
                </label>
                <input
                    id="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>"
                    name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                    type="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>"
                    value="<?= htmlspecialchars($val, ENT_QUOTES, 'UTF-8') ?>"
                    <?= $req ? 'required' : '' ?>
                    <?= isset($opts['min']) ? 'min="' . (int) $opts['min'] . '"' : '' ?>
                    <?= isset($opts['max']) ? 'max="' . (int) $opts['max'] . '"' : '' ?>
                    <?= isset($opts['step']) ? 'step="' . (int) $opts['step'] . '"' : '' ?>
                    placeholder="<?= htmlspecialchars($ph, ENT_QUOTES, 'UTF-8') ?>"
                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-normal text-[#111827] shadow-[0_1px_2px_rgba(15,23,42,0.03)] transition placeholder:text-slate-400 focus:border-[#0B57D0] focus:ring-4 focus:ring-[#0B57D0]/10 focus:outline-none"
                >
                <?php if ($hint !== ''): ?>
                    <p class="mt-1 text-[11px] text-[#64748B]"><?= htmlspecialchars($hint, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="flex items-center justify-between gap-3 pt-2">
        <a href="<?= htmlspecialchars($prevUrl, ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-[#111827] transition hover:bg-slate-50">
            <i class="ri-arrow-left-line text-sm leading-none"></i>
            <span>Back</span>
        </a>

        <button type="submit" class="group btn-primary flex-1 justify-center py-2.5 text-sm">
            <span><?= $isLast ? 'Finish' : 'Save & continue' ?></span>
            <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
        </button>
    </div>

    <?php if (!empty($currentStep['skippable'])): ?>
        <p class="text-center">
            <a href="<?= htmlspecialchars($nextUrl, ENT_QUOTES, 'UTF-8') ?>" class="text-xs font-medium text-[#64748B] underline-offset-2 hover:text-[#0B57D0] hover:underline">
                Skip this step for now
            </a>
        </p>
    <?php endif; ?>
</form>

<?php else: ?>
    <?php if ($flowKey === 'customer'): ?>
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
            <a href="dashboard/index" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 text-left transition hover:border-[#0B57D0]/50 hover:bg-[#EEF4FF]/40">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#EEF4FF] text-[#0B57D0]"><i class="ri-dashboard-3-line text-base"></i></span>
                <span><strong class="block text-xs font-semibold text-[#111827]">Customer workspace</strong><span class="text-[11px] text-[#64748B]">Wallet, orders &amp; eSIMs</span></span>
            </a>
            <a href="marketplace" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 text-left transition hover:border-[#0B57D0]/50 hover:bg-[#EEF4FF]/40">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-brand-orange"><i class="ri-store-3-line text-base"></i></span>
                <span><strong class="block text-xs font-semibold text-[#111827]">Explore marketplace</strong><span class="text-[11px] text-[#64748B]">Gift cards, airtime &amp; more</span></span>
            </a>
        </div>
    <?php else: ?>
        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
            <ul class="space-y-2.5 text-xs">
                <li class="flex items-center gap-2.5 font-semibold text-[#111827]">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 text-emerald-700"><i class="ri-check-line text-xs"></i></span>
                    <span>Application received</span>
                </li>
                <li class="flex items-center gap-2.5 font-semibold text-[#0B57D0]">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#EEF4FF] text-[#0B57D0]"><i class="ri-time-line text-xs"></i></span>
                    <span>Compliance &amp; verification review (1–3 business days)</span>
                </li>
                <li class="flex items-center gap-2.5 text-[#64748B]">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-slate-200/80 text-slate-500"><i class="ri-shield-check-line text-xs"></i></span>
                    <span>Approval &amp; live limits activation</span>
                </li>
            </ul>
        </div>
    <?php endif; ?>

    <div class="mt-5 flex items-center justify-between gap-3">
        <a href="<?= htmlspecialchars($prevUrl, ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-[#111827] transition hover:bg-slate-50">
            <i class="ri-arrow-left-line text-sm leading-none"></i>
            <span>Back</span>
        </a>
        <a href="<?= htmlspecialchars((string) $flow['done'], ENT_QUOTES, 'UTF-8') ?>" class="group btn-primary flex-1 justify-center py-2.5 text-sm">
            <span><?= htmlspecialchars((string) $flow['done_label'], ENT_QUOTES, 'UTF-8') ?></span>
            <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
        </a>
    </div>
<?php endif; ?>

<p class="mt-5 text-center text-[11px] text-[#64748B]">
    Progress is saved on this device as you go. Uploaded documents are not stored in browser drafts.
</p>

<script>
(function () {
    const form = document.getElementById('ob-form');
    if (!form) return;
    const flow = form.getAttribute('data-ob-flow') || 'customer';
    const nextUrl = form.getAttribute('data-next-url') || 'dashboard/index';
    const KEY = 'nv_ob_' + flow;

    let saved = {};
    try { saved = JSON.parse(localStorage.getItem(KEY) || '{}') || {}; } catch (e) { saved = {}; }

    form.querySelectorAll('input[name], select[name], textarea[name]').forEach((el) => {
        if (el.type === 'file' || el.type === 'password') return;
        const n = el.name;
        if (Object.prototype.hasOwnProperty.call(saved, n)) {
            if (el.type === 'checkbox') el.checked = !!saved[n];
            else if (saved[n] !== '') el.value = saved[n];
        }
    });

    form.querySelectorAll('[data-ob-file]').forEach((inp) => {
        inp.addEventListener('change', () => {
            const f = inp.files && inp.files[0];
            const lbl = form.querySelector(`[data-file-label="${CSS.escape(inp.id)}"]`);
            if (lbl && f) lbl.textContent = f.name + ' (' + Math.max(1, Math.round(f.size / 1024)) + ' KB)';
        });
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        form.querySelectorAll('input[name], select[name], textarea[name]').forEach((el) => {
            if (el.type === 'file' || el.type === 'password') return;
            saved[el.name] = el.type === 'checkbox' ? el.checked : el.value;
        });
        try { localStorage.setItem(KEY, JSON.stringify(saved)); } catch (err) {}
        window.location.href = nextUrl;
    });
})();
</script>

<?php require __DIR__ . '/partials/auth-layout-end.php'; ?>
