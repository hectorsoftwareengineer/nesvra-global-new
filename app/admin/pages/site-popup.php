<?php

declare(strict_types=1);
/**
 * Admin Standalone Site Popup Manager (app/admin/pages/site-popup.php)
 * Multi-popup table -> dedicated 1:1 square Studio Editor.
 * Persists directly to app/data/site-popups.json & app/assets/images/banners/ via api/site-popups.php.
 * Completely separate from promo codes and checkout offers (app/data/promotions.php).
 */
$spE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$spProfile = nv_adm_get_profile();
$spCan     = !empty($spProfile['permissions']['can_manage_cms']);
$spItems   = nv_adm_get_site_popups();

$spAction  = strtolower(trim((string) ($_GET['action'] ?? '')));
$spEditId  = strtoupper(trim((string) ($_GET['id'] ?? '')));
$spEditing = null;

if ($spEditId !== '') {
    foreach ($spItems as $it) {
        if (strtoupper((string) ($it['id'] ?? '')) === $spEditId) {
            $spEditing = $it;
            break;
        }
    }
}

$spIsEditor = ($spAction === 'new') || ($spEditing !== null);
$spToday    = gmdate('Y-m-d');

$spActiveCount = 0;
foreach ($spItems as $it) {
    if (!empty($it['enabled'])) {
        $st = (string) ($it['starts'] ?? '');
        $en = (string) ($it['ends'] ?? '');
        $inWindow = ($st === '' || strcmp($spToday, $st) >= 0) && ($en === '' || strcmp($spToday, $en) <= 0);
        if ($inWindow) {
            $spActiveCount++;
        }
    }
}

$spFreqLabels = [
    'once_per_session' => 'Once / session',
    'once_per_day'     => 'Once / 24h',
    'always'           => 'Every visit',
];

$spFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-sp { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-sp button[disabled], .nv-adm-sp input[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }
.nv-adm-sp-tip {
    padding: 11px 14px; border-radius: 12px;
    border: 1px solid rgba(43, 91, 255, 0.25); background: rgba(43, 91, 255, 0.07);
    color: var(--nv-ink-2); font-size: 12.5px; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-sp-tip { background: rgba(96, 165, 250, 0.12); border-color: rgba(96, 165, 250, 0.28); }
.nv-adm-sp-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-sp-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-sp-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-sp-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-sp-kcard__val { display: block; margin-top: 8px; font-size: 22px; font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink); }
.nv-adm-sp-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.nv-adm-sp-tools { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-adm-sp-in, .nv-adm-sp-sel {
    width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-sp-in, html[data-theme="dark"] .nv-adm-sp-sel { background: var(--nv-card-2); }
.nv-adm-sp .nv-table th:first-child, .nv-adm-sp .nv-table td:first-child { padding-left: 20px; }
.nv-adm-sp .nv-table th:last-child, .nv-adm-sp .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-sp-thumb {
    width: 44px; height: 44px; border-radius: 10px; object-fit: cover; display: block;
    background: #061B52; box-shadow: inset 0 0 0 1px var(--nv-line);
}
.nv-adm-sp-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; line-height: 1.3; }
.nv-adm-sp-tgl {
    display: inline-flex; align-items: center; gap: 8px; cursor: pointer;
    font-size: 12px; font-weight: 600; color: var(--nv-ink-2); user-select: none;
}
.nv-adm-sp-tgl input {
    appearance: none; -webkit-appearance: none; width: 38px; height: 22px; border-radius: 999px;
    background: var(--nv-line-2); position: relative; cursor: pointer; transition: background .18s ease;
    border: 0; margin: 0; flex: none;
}
.nv-adm-sp-tgl input::after {
    content: ""; position: absolute; top: 3px; left: 3px; width: 16px; height: 16px;
    border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
    transition: transform .18s ease;
}
.nv-adm-sp-tgl input:checked { background: #0a8f5e; }
.nv-adm-sp-tgl input:checked::after { transform: translateX(16px); }
.nv-adm-sp-empty { text-align: center; padding: 32px 16px !important; color: var(--nv-muted); font-size: 13px; }

/* Studio Editor */
.nv-adm-sp-topbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.nv-adm-sp-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(300px, 1fr); gap: 18px; align-items: start; }
.nv-adm-sp-card { padding: 20px; border-radius: 18px; background: var(--nv-card); box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-sp-card h2 { margin: 0; font-size: 15.5px; font-weight: 700; color: var(--nv-ink); }
.nv-adm-sp-card__sub { margin: 3px 0 0; font-size: 12.5px; color: var(--nv-muted); }
.nv-adm-sp-fgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; margin-top: 15px; }
.nv-adm-sp-fgrid .is-full { grid-column: 1 / -1; }
.nv-adm-sp-fgrid label { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 5px; }
.nv-adm-sp-cpick { width: 38px; height: 36px; padding: 2px; border-radius: 9px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); cursor: pointer; flex: none; }
.nv-adm-sp-drop {
    padding: 13px 14px; border-radius: 12px; border: 1.5px dashed var(--nv-line-2); background: var(--nv-surface);
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
}
html[data-theme="dark"] .nv-adm-sp-drop { background: var(--nv-card-2); }
.nv-adm-sp-switch { display: inline-flex; align-items: center; gap: 9px; font-size: 13px; font-weight: 600; color: var(--nv-ink); cursor: pointer; }
.nv-adm-sp-efoot {
    display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;
    margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--nv-line);
}
.nv-adm-sp-err { margin: 12px 0 0; font-size: 12.5px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-sp-err[hidden] { display: none; }

.nv-adm-sp-stage {
    margin-top: 14px; padding: 24px; border-radius: 16px;
    background: radial-gradient(circle at 20% 20%, rgba(43, 91, 255, 0.25), rgba(6, 27, 82, 0.92));
    display: grid; place-items: center;
}
.nv-adm-sp-mock {
    position: relative; width: 100%; max-width: 340px; aspect-ratio: 1 / 1;
    border-radius: 22px; overflow: hidden; background: #061B52;
    box-shadow: 0 26px 54px rgba(0, 0, 0, 0.42), 0 0 0 1px rgba(255, 255, 255, 0.16);
}
.nv-adm-sp-mock img { width: 100%; height: 100%; object-fit: cover; display: block; }
.nv-adm-sp-mock__x {
    position: absolute; top: 12px; right: 12px; width: 32px; height: 32px; border-radius: 999px;
    background: rgba(15, 23, 42, 0.65); color: #fff; border: 1px solid rgba(255, 255, 255, 0.28);
    display: grid; place-items: center; font-size: 14px; backdrop-filter: blur(6px);
}
.nv-adm-sp-mock__scrim {
    position: absolute; left: 0; right: 0; bottom: 0; height: 34%;
    background: linear-gradient(180deg, rgba(6, 27, 82, 0) 0%, rgba(6, 27, 82, 0.56) 100%);
    pointer-events: none;
}
.nv-adm-sp-mock__cta {
    position: absolute; left: 50%; bottom: 18px; transform: translateX(-50%);
    min-height: 38px; padding: 0 20px; border-radius: 999px;
    display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;
    font-size: 13px; font-weight: 700; box-shadow: 0 10px 24px rgba(0, 0, 0, 0.34);
}
@media (max-width: 980px) { .nv-adm-sp-grid { grid-template-columns: 1fr; } .nv-adm-sp-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) { .nv-adm-sp-kgrid, .nv-adm-sp-fgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-sp">
    <?php if (!$spCan): ?>
        <div class="nv-adm-rbac">Read-only popup manager for <strong><?= $spE($spProfile['role_label'] ?? 'Read only') ?></strong>. Creating, toggling, or editing popups requires Content or Super Admin permissions.</div>
    <?php endif; ?>

<?php if (!$spIsEditor): ?>
    <?php
    $spBehavior = $spActiveCount === 0
        ? 'Hidden'
        : ($spActiveCount === 1 ? 'Single 1:1 modal' : ('Auto-rotating (' . $spActiveCount . ' slides)'));
    $spTablePayload = [
        'canManage' => $spCan,
        'today'     => $spToday,
        'items'     => array_values($spItems),
    ];
    ?>
    <section class="nv-adm-sp-kgrid" aria-label="Site popup summary">
        <article class="nv-adm-sp-kcard">
            <span class="nv-adm-sp-kcard__lbl">Active popups</span>
            <strong class="nv-adm-sp-kcard__val" id="sp-k-active"><?= number_format($spActiveCount) ?></strong>
            <span class="nv-adm-sp-kcard__sub">Live within date window</span>
        </article>
        <article class="nv-adm-sp-kcard">
            <span class="nv-adm-sp-kcard__lbl">Total popups</span>
            <strong class="nv-adm-sp-kcard__val" id="sp-k-total"><?= count($spItems) ?></strong>
            <span class="nv-adm-sp-kcard__sub">Saved in <span class="nv-mono">site-popups.json</span></span>
        </article>
        <article class="nv-adm-sp-kcard">
            <span class="nv-adm-sp-kcard__lbl">Landing behavior</span>
            <strong class="nv-adm-sp-kcard__val" id="sp-k-behavior" style="font-size:18px"><?= $spE($spBehavior) ?></strong>
            <span class="nv-adm-sp-kcard__sub">Single modal on <span class="nv-mono">/</span> and <span class="nv-mono">/app/</span></span>
        </article>
        <article class="nv-adm-sp-kcard">
            <span class="nv-adm-sp-kcard__lbl">Best practice</span>
            <strong class="nv-adm-sp-kcard__val" style="font-size:18px">1-3 active ideal</strong>
            <span class="nv-adm-sp-kcard__sub">Auto-advances every 4.5s</span>
        </article>
    </section>

    <div class="nv-adm-sp-tip" id="sp-active-warn"<?= $spActiveCount <= 3 ? ' hidden' : '' ?>>
        <strong>Heads up:</strong> You currently have <span id="sp-warn-count"><?= $spActiveCount ?></span> active popups. Keeping 1-3 active slides gives visitors the clearest experience without competing announcements.
    </div>

    <section class="nv-card nv-card--flush" aria-label="Site popup campaigns">
        <div class="nv-chead">
            <div>
                <h2>Site popups &amp; adverts</h2>
                <small>Toggle campaigns on or off immediately, or click <b>Open</b> to edit artwork, CTA, and schedule. Completely separate from promo codes.</small>
            </div>
            <div class="nv-adm-sp-tools">
                <input type="search" id="sp-search" class="nv-adm-sp-in" style="height:34px;width:210px" placeholder="Search popup name or ID">
                <a href="../index.php?preview_popup=1" target="_blank" rel="noopener noreferrer" class="nv-pbtn nv-pbtn--ghost" style="height:34px;padding:0 13px;font-size:12.5px;text-decoration:none">Preview live &rarr;</a>
                <a href="./?page=site-popup&amp;action=new" class="nv-pbtn nv-pbtn--add" style="height:34px;padding:0 15px;font-size:12.5px;text-decoration:none">+ New popup</a>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th style="width:76px">Image</th>
                        <th>Popup / Campaign</th>
                        <th>Schedule &amp; frequency</th>
                        <th>Order</th>
                        <th>Active</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="sp-tbody"></tbody>
            </table>
        </div>
    </section>

    <script>
    (() => {
        const data = <?= json_encode($spTablePayload, $spFlags) ?>;
        const canManage = Boolean(data.canManage);
        const today = String(data.today || '');
        const items = Array.isArray(data.items) ? data.items : [];
        const freqLabels = { once_per_session: 'Once / session', once_per_day: 'Once / 24h', always: 'Every visit' };
        const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        const tbody = document.getElementById('sp-tbody');

        function inWindow(it) {
            if (!it.enabled) return false;
            if (it.starts && today && today < it.starts) return false;
            if (it.ends && today && today > it.ends) return false;
            return true;
        }

        function updateKpis() {
            const activeCount = items.filter(inWindow).length;
            document.getElementById('sp-k-active').textContent = activeCount.toLocaleString('en-US');
            document.getElementById('sp-k-total').textContent = items.length.toLocaleString('en-US');
            document.getElementById('sp-k-behavior').textContent = activeCount === 0
                ? 'Hidden'
                : (activeCount === 1 ? 'Single 1:1 modal' : ('Auto-rotating (' + activeCount + ' slides)'));
            const warn = document.getElementById('sp-active-warn');
            if (warn) {
                warn.hidden = activeCount <= 3;
                const wc = document.getElementById('sp-warn-count');
                if (wc) wc.textContent = String(activeCount);
            }
        }

        function render() {
            const q = (document.getElementById('sp-search')?.value || '').trim().toLowerCase();
            const list = items.filter((it) => !q || (String(it.label || '') + ' ' + String(it.id || '') + ' ' + String(it.cta_label || '')).toLowerCase().includes(q));
            if (!list.length) {
                tbody.innerHTML = '<tr><td colspan="6" class="nv-adm-sp-empty">No site popups match this filter. Click <b>+ New popup</b> to create one.</td></tr>';
                return;
            }
            tbody.innerHTML = '';
            list.forEach((it) => {
                const tr = document.createElement('tr');
                const imgSrc = it.admin_image_url || ('../' + String(it.image_url || '').replace(/^\/+/, ''));
                const ctaSummary = it.cta_label ? ('CTA: ' + esc(it.cta_label)) : 'Image only';
                const winText = (it.starts || 'Anytime') + ' to ' + (it.ends || 'Indefinite');
                const freqText = freqLabels[it.frequency] || 'Once / session';
                const activeOn = Boolean(it.enabled);
                const stateLabel = activeOn ? 'Active' : 'Off';

                tr.innerHTML =
                    '<td><img class="nv-adm-sp-thumb" src="' + esc(imgSrc) + '" alt="' + esc(it.image_alt || it.label) + '"></td>' +
                    '<td><b>' + esc(it.label) + '</b><div class="nv-adm-sp-sub"><span class="nv-mono">' + esc(it.id) + '</span> &middot; ' + ctaSummary + '</div></td>' +
                    '<td><div>' + esc(winText) + '</div><div class="nv-adm-sp-sub">' + esc(freqText) + '</div></td>' +
                    '<td class="nv-mono">#' + esc(it.sort_order || 1) + '</td>' +
                    '<td><label class="nv-adm-sp-tgl"><input type="checkbox" data-sp-toggle="' + esc(it.id) + '"' + (activeOn ? ' checked' : '') + (!canManage ? ' disabled' : '') + '><span data-sp-lbl>' + stateLabel + '</span></label></td>' +
                    '<td class="is-right"><a class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px;text-decoration:none" href="./?page=site-popup&amp;id=' + encodeURIComponent(String(it.id)) + '">Open</a></td>';

                const cb = tr.querySelector('input[data-sp-toggle]');
                const lblEl = tr.querySelector('[data-sp-lbl]');
                cb?.addEventListener('change', async () => {
                    if (!canManage) { cb.checked = !cb.checked; return; }
                    const nextVal = cb.checked;
                    cb.disabled = true;
                    try {
                        const res = await fetch('api/site-popups.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ action: 'toggle', id: it.id, enabled: nextVal }),
                        });
                        const json = await res.json();
                        if (!res.ok || !json || !json.ok) {
                            cb.checked = !nextVal;
                            window.nvAdminUi.toast((json && json.error) || 'Failed to update popup status.');
                            return;
                        }
                        it.enabled = nextVal;
                        if (json.item && json.item.updated_at) it.updated_at = json.item.updated_at;
                        lblEl.textContent = nextVal ? 'Active' : 'Off';
                        updateKpis();
                        window.nvAdminUi.toast(it.label + ' is now ' + (nextVal ? 'Active on the landing page.' : 'paused.'));
                    } catch (err) {
                        cb.checked = !nextVal;
                        window.nvAdminUi.toast('Network error while saving popup status.');
                    } finally {
                        cb.disabled = false;
                    }
                });

                tbody.appendChild(tr);
            });
        }

        document.getElementById('sp-search')?.addEventListener('input', render);
        updateKpis();
        render();
    })();
    </script>

<?php else: ?>
    <?php
    $spIsNew = ($spEditing === null);
    $spNextOrder = 1;
    foreach ($spItems as $it) {
        $spNextOrder = max($spNextOrder, ((int) ($it['sort_order'] ?? 0)) + 1);
    }
    $spCfg = $spEditing ?? [
        'id'              => '',
        'enabled'         => true,
        'label'           => '',
        'image_url'       => 'assets/images/banners/site-popup-default.svg',
        'admin_image_url' => '../assets/images/banners/site-popup-default.svg',
        'image_alt'       => '',
        'cta_label'       => 'Shop with us',
        'cta_href'        => 'gift-cards.php',
        'cta_bg'          => '#FF8A00',
        'cta_color'       => '#FFFFFF',
        'delay_ms'        => 900,
        'frequency'       => 'once_per_session',
        'starts'          => gmdate('Y-m-d'),
        'ends'            => gmdate('Y-m-d', time() + 14 * 86400),
        'sort_order'      => $spNextOrder,
    ];
    $spEnabled  = !empty($spCfg['enabled']);
    $spFreq     = (string) ($spCfg['frequency'] ?? 'once_per_session');
    $spCtaLabel = trim((string) ($spCfg['cta_label'] ?? ''));
    $spImgUrl   = (string) ($spCfg['admin_image_url'] ?? ('../' . ltrim((string) ($spCfg['image_url'] ?? ''), '/')));
    $spPreviewHref = $spIsNew
        ? '../index.php?preview_popup=1'
        : ('../index.php?preview_popup=1&popup_id=' . urlencode((string) $spCfg['id']));
    $spEditorPayload = [
        'canManage' => $spCan,
        'isNew'     => $spIsNew,
        'origId'    => $spIsNew ? '' : (string) $spCfg['id'],
        'imgUrl'    => $spImgUrl,
        'imgRel'    => (string) ($spCfg['image_url'] ?? 'assets/images/banners/site-popup-default.svg'),
    ];
    ?>
    <div class="nv-adm-sp-topbar">
        <a href="./?page=site-popup" class="nv-pbtn nv-pbtn--ghost" style="height:34px;padding:0 14px;font-size:12.5px;text-decoration:none">&larr; All site popups</a>
        <div style="display:flex;align-items:center;gap:8px">
            <span class="nv-pill <?= $spEnabled ? 'is-good' : 'is-warn' ?>" id="sp-e-pill"><?= $spEnabled ? 'Active' : 'Paused' ?></span>
            <?php if (!$spIsNew): ?>
                <span class="nv-mono" style="font-size:12px;color:var(--nv-muted)"><?= $spE($spCfg['id']) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="nv-adm-sp-grid">
        <section class="nv-adm-sp-card">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
                <div>
                    <h2><?= $spIsNew ? 'Create new site popup' : ('Edit: ' . $spE($spCfg['label'])) ?></h2>
                    <p class="nv-adm-sp-card__sub">Saves artwork to <span class="nv-mono">app/assets/images/banners/</span> and updates <span class="nv-mono">app/data/site-popups.json</span> immediately.</p>
                </div>
                <label class="nv-adm-sp-switch"><input type="checkbox" id="sp-enabled"<?= $spEnabled ? ' checked' : '' ?> style="accent-color:#0a8f5e"<?= !$spCan ? ' disabled' : '' ?>> Active</label>
            </div>
            <form id="sp-form" novalidate>
                <div class="nv-adm-sp-fgrid">
                    <div>
                        <label for="sp-label">Campaign name</label>
                        <input type="text" id="sp-label" class="nv-adm-sp-in" required placeholder="e.g. Easter Greeting 2027" value="<?= $spE($spCfg['label'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="sp-id">Popup ID (optional on create; bump to re-show)</label>
                        <input type="text" id="sp-id" class="nv-adm-sp-in nv-mono" placeholder="Auto-generated if empty" value="<?= $spE($spCfg['id'] ?? '') ?>">
                    </div>
                    <div class="is-full">
                        <label>Square background image (1:1 recommended, PNG / WebP / JPG / SVG, max 2 MB)</label>
                        <div class="nv-adm-sp-drop">
                            <input type="file" id="sp-file" accept="image/png,image/jpeg,image/webp,.svg,image/svg+xml" style="font-size:12px;max-width:300px"<?= !$spCan ? ' disabled' : '' ?>>
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="sp-reset-img" style="height:31px;padding:0 12px;font-size:12px"<?= !$spCan ? ' disabled' : '' ?>>Reset to default</button>
                        </div>
                        <div id="sp-img-meta" style="font-size:11.5px;color:var(--nv-muted);margin-top:5px">Current: <span class="nv-mono"><?= $spE($spCfg['image_url'] ?? '') ?></span></div>
                    </div>
                    <div class="is-full">
                        <label for="sp-alt">Image alt text (accessibility)</label>
                        <input type="text" id="sp-alt" class="nv-adm-sp-in" placeholder="Describe the artwork for screen readers" value="<?= $spE($spCfg['image_alt'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="sp-cta">Bottom button label (leave empty for image only)</label>
                        <input type="text" id="sp-cta" class="nv-adm-sp-in" placeholder="e.g. Shop with us" value="<?= $spE($spCtaLabel) ?>">
                    </div>
                    <div>
                        <label for="sp-href">Button destination URL</label>
                        <input type="text" id="sp-href" class="nv-adm-sp-in nv-mono" placeholder="gift-cards.php" value="<?= $spE($spCfg['cta_href'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="sp-ctabg">Button background</label>
                        <div style="display:flex;gap:6px"><input type="color" id="sp-ctabgp" class="nv-adm-sp-cpick" value="<?= $spE($spCfg['cta_bg'] ?? '#FF8A00') ?>"><input type="text" id="sp-ctabg" class="nv-adm-sp-in nv-mono" value="<?= $spE($spCfg['cta_bg'] ?? '#FF8A00') ?>" maxlength="7"></div>
                    </div>
                    <div>
                        <label for="sp-ctacol">Button text color</label>
                        <div style="display:flex;gap:6px"><input type="color" id="sp-ctacolp" class="nv-adm-sp-cpick" value="<?= $spE($spCfg['cta_color'] ?? '#FFFFFF') ?>"><input type="text" id="sp-ctacol" class="nv-adm-sp-in nv-mono" value="<?= $spE($spCfg['cta_color'] ?? '#FFFFFF') ?>" maxlength="7"></div>
                    </div>
                    <div>
                        <label for="sp-freq">Frequency</label>
                        <select id="sp-freq" class="nv-adm-sp-sel">
                            <option value="once_per_session"<?= $spFreq === 'once_per_session' ? ' selected' : '' ?>>Once per session</option>
                            <option value="once_per_day"<?= $spFreq === 'once_per_day' ? ' selected' : '' ?>>Once every 24 hours</option>
                            <option value="always"<?= $spFreq === 'always' ? ' selected' : '' ?>>Every visit (urgent/test)</option>
                        </select>
                    </div>
                    <div>
                        <label for="sp-delay">Open delay (milliseconds)</label>
                        <input type="number" id="sp-delay" class="nv-adm-sp-in nv-mono" min="0" max="15000" step="100" value="<?= (int) ($spCfg['delay_ms'] ?? 900) ?>">
                    </div>
                    <div>
                        <label for="sp-order">Display order (slide #)</label>
                        <input type="number" id="sp-order" class="nv-adm-sp-in nv-mono" min="1" max="99" step="1" value="<?= (int) ($spCfg['sort_order'] ?? 1) ?>">
                    </div>
                    <div>
                        <label for="sp-starts">Start date</label>
                        <input type="date" id="sp-starts" class="nv-adm-sp-in" value="<?= $spE($spCfg['starts'] ?? '') ?>">
                    </div>
                    <div class="is-full">
                        <label for="sp-ends">End date</label>
                        <input type="date" id="sp-ends" class="nv-adm-sp-in" value="<?= $spE($spCfg['ends'] ?? '') ?>">
                    </div>
                </div>
                <p id="sp-err" class="nv-adm-sp-err" role="alert" hidden></p>
                <div class="nv-adm-sp-efoot">
                    <div>
                        <?php if (!$spIsNew): ?>
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="sp-delete-btn" style="height:36px;padding:0 14px;color:var(--nv-bad,#d92d20)"<?= !$spCan ? ' disabled' : '' ?>>Delete popup</button>
                        <?php endif; ?>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <a href="<?= $spE($spPreviewHref) ?>" target="_blank" rel="noopener noreferrer" class="nv-pbtn nv-pbtn--ghost" style="height:36px;padding:0 15px;text-decoration:none">Preview live &rarr;</a>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" id="sp-save-btn" style="height:36px;padding:0 18px"<?= !$spCan ? ' disabled' : '' ?>>Save popup</button>
                    </div>
                </div>
            </form>
        </section>

        <aside class="nv-adm-sp-card" style="position:sticky;top:82px">
            <h2>Live 1:1 square preview</h2>
            <p class="nv-adm-sp-card__sub">Matches <span class="nv-mono">app/partials/site-popup.php</span> with floating X and optional button.</p>
            <div class="nv-adm-sp-stage">
                <div class="nv-adm-sp-mock">
                    <span class="nv-adm-sp-mock__x" aria-hidden="true">&times;</span>
                    <img id="sp-prev-img" src="<?= $spE($spImgUrl) ?>" alt="Site popup preview">
                    <div class="nv-adm-sp-mock__scrim" id="sp-prev-scrim"<?= $spCtaLabel === '' ? ' hidden' : '' ?>></div>
                    <span class="nv-adm-sp-mock__cta" id="sp-prev-cta" style="background:<?= $spE($spCfg['cta_bg'] ?? '#FF8A00') ?>;color:<?= $spE($spCfg['cta_color'] ?? '#FFFFFF') ?>"<?= $spCtaLabel === '' ? ' hidden' : '' ?>><?= $spE($spCtaLabel) ?> &rarr;</span>
                </div>
            </div>
        </aside>
    </div>

    <script>
    (() => {
        const meta = <?= json_encode($spEditorPayload, $spFlags) ?>;
        const canManage = Boolean(meta.canManage);
        const $ = (id) => document.getElementById(id);
        const normHex = (v, fb) => /^#[0-9a-f]{6}$/i.test(String(v || '').trim()) ? String(v).trim().toUpperCase() : fb;

        let previewSrc = String(meta.imgUrl || '../assets/images/banners/site-popup-default.svg');
        let uploadedDataUrl = '';
        let resetImage = false;

        function syncPreview() {
            const en = $('sp-enabled').checked;
            const lbl = $('sp-cta').value.trim();
            const bg = normHex($('sp-ctabg').value, '#FF8A00');
            const col = normHex($('sp-ctacol').value, '#FFFFFF');
            const pill = $('sp-e-pill');
            if (pill) {
                pill.textContent = en ? 'Active' : 'Paused';
                pill.className = 'nv-pill ' + (en ? 'is-good' : 'is-warn');
            }
            $('sp-prev-img').src = previewSrc;
            $('sp-prev-scrim').hidden = !lbl;
            const cta = $('sp-prev-cta');
            cta.hidden = !lbl;
            cta.textContent = lbl + ' \u2192';
            cta.style.background = bg;
            cta.style.color = col;
        }

        [['sp-ctabg', 'sp-ctabgp'], ['sp-ctacol', 'sp-ctacolp']].forEach(([t, p]) => {
            $(p).addEventListener('input', () => { $(t).value = $(p).value.toUpperCase(); syncPreview(); });
            $(t).addEventListener('input', () => { if (/^#[0-9a-f]{6}$/i.test($(t).value)) $(p).value = $(t).value; syncPreview(); });
        });
        ['sp-enabled', 'sp-cta'].forEach((id) => $(id).addEventListener(id === 'sp-cta' ? 'input' : 'change', syncPreview));

        $('sp-reset-img').addEventListener('click', () => {
            previewSrc = '../assets/images/banners/site-popup-default.svg';
            uploadedDataUrl = '';
            resetImage = true;
            $('sp-file').value = '';
            $('sp-img-meta').textContent = 'Will reset to default artwork on save.';
            syncPreview();
        });

        $('sp-file').addEventListener('change', (e) => {
            const f = e.target.files && e.target.files[0];
            if (!f) return;
            if (f.size > 2097152) {
                window.nvAdminUi.toast('Image exceeds 2 MB limit.');
                e.target.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = () => {
                uploadedDataUrl = String(reader.result || '');
                previewSrc = uploadedDataUrl;
                resetImage = false;
                $('sp-img-meta').textContent = 'Ready to upload: ' + f.name + ' (' + Math.round(f.size / 1024) + ' KB)';
                syncPreview();
            };
            reader.readAsDataURL(f);
        });

        $('sp-delete-btn')?.addEventListener('click', () => {
            if (!canManage || meta.isNew) return;
            window.nvAdminUi.openAuditReasonModal({
                title: 'Delete popup ' + meta.origId,
                desc: 'Removes this popup from app/data/site-popups.json immediately.',
                confirmLabel: 'Delete popup',
                onConfirm: async () => {
                    try {
                        const res = await fetch('api/site-popups.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ action: 'delete', id: meta.origId }),
                        });
                        const json = await res.json();
                        if (!res.ok || !json || !json.ok) {
                            window.nvAdminUi.toast((json && json.error) || 'Failed to delete popup.');
                            return false;
                        }
                        window.nvAdminUi.toast('Popup deleted.');
                        window.location.href = './?page=site-popup';
                        return true;
                    } catch (err) {
                        window.nvAdminUi.toast('Network error while deleting popup.');
                        return false;
                    }
                },
            });
        });

        $('sp-form').addEventListener('submit', (e) => {
            e.preventDefault();
            if (!canManage) return;
            const errEl = $('sp-err');
            const label = $('sp-label').value.trim();
            if (!label) {
                errEl.textContent = 'Campaign name is required.';
                errEl.hidden = false;
                $('sp-label').focus();
                return;
            }
            errEl.hidden = true;

            const payload = {
                action: 'save',
                orig_id: meta.origId,
                id: $('sp-id').value.trim(),
                enabled: $('sp-enabled').checked,
                label,
                image_alt: $('sp-alt').value.trim() || label,
                image_url: meta.imgRel,
                image_data_url: uploadedDataUrl,
                reset_image: resetImage,
                cta_label: $('sp-cta').value.trim(),
                cta_href: $('sp-href').value.trim(),
                cta_bg: normHex($('sp-ctabg').value, '#FF8A00'),
                cta_color: normHex($('sp-ctacol').value, '#FFFFFF'),
                frequency: $('sp-freq').value,
                delay_ms: parseInt($('sp-delay').value || '900', 10),
                sort_order: Math.max(1, parseInt($('sp-order').value || '1', 10)),
                starts: $('sp-starts').value,
                ends: $('sp-ends').value,
            };

            window.nvAdminUi.openAuditReasonModal({
                title: (meta.isNew ? 'Create site popup: ' : 'Save site popup: ') + label,
                desc: 'Writes artwork and config to disk immediately (' + (payload.enabled ? 'Active' : 'Paused') + ').',
                confirmLabel: meta.isNew ? 'Create popup' : 'Save popup',
                onConfirm: async () => {
                    try {
                        const res = await fetch('api/site-popups.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(payload),
                        });
                        const json = await res.json();
                        if (!res.ok || !json || !json.ok) {
                            errEl.textContent = (json && json.error) || 'Failed to save popup.';
                            errEl.hidden = false;
                            window.nvAdminUi.toast(errEl.textContent);
                            return false;
                        }
                        window.nvAdminUi.toast('Site popup saved live.');
                        const savedId = (json.item && json.item.id) ? String(json.item.id) : payload.id;
                        window.location.href = './?page=site-popup&id=' + encodeURIComponent(savedId);
                        return true;
                    } catch (err) {
                        window.nvAdminUi.toast('Network error while saving popup.');
                        return false;
                    }
                },
            });
        });

        syncPreview();
    })();
    </script>
<?php endif; ?>
</div>
