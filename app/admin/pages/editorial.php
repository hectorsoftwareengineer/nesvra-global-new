<?php

declare(strict_types=1);
/**
 * Admin Editorial Blog Posts CMS (app/admin/pages/editorial.php)
 * Strictly single-function page for Blog articles (type === 'Blog').
 * Hydrated via nv_adm_get_profile(), nv_adm_get_editorial(), and the live
 * app/data/blog.php repository (which merges blog-content.php + blog-posts.json).
 * Persists directly to app/data/blog-posts.json & app/assets/img/media/ via api/blog-posts.php.
 */
require_once dirname(__DIR__, 2) . '/data/blog.php';

$edE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$edProfile = nv_adm_get_profile();
$edCan     = !empty($edProfile['permissions']['can_manage_cms']);

// Pull editorial directory strictly via nv_adm_get_editorial() to map legacy ART-xxx IDs -> slugs.
$edCoreRows = array_values(array_filter(
    nv_adm_get_editorial(),
    static fn(array $r): bool => (string) ($r['type'] ?? '') === 'Blog'
));
$edSlugByLegacyId = [];
foreach ($edCoreRows as $cr) {
    $cid = strtoupper(trim((string) ($cr['id'] ?? '')));
    $cslug = trim((string) ($cr['slug'] ?? ''));
    if ($cid !== '' && $cslug !== '') {
        $edSlugByLegacyId[$cid] = $cslug;
    }
}

// Live blog repository including drafts, archived articles, edits, and deletions.
$edAllPosts = array_values(nv_blog_all(true));
$edCategories = ['Gift Cards', 'Airtime', 'eSIM', 'Gaming', 'Travel', 'Bills', 'Security', 'Guides'];
foreach ($edAllPosts as $p) {
    $pc = trim((string) ($p['category'] ?? ''));
    if ($pc !== '' && !in_array($pc, $edCategories, true)) {
        $edCategories[] = $pc;
    }
}

$edAction = strtolower(trim((string) ($_GET['action'] ?? '')));
$edReqId  = trim((string) ($_GET['id'] ?? ''));

// Resolve ?id=<slug> or ?id=ART-001 cleanly.
$edIsNew = ($edAction === 'new');
$edEditPost = null;
if (!$edIsNew && $edReqId !== '') {
    $resolvedSlug = $edReqId;
    if (isset($edSlugByLegacyId[strtoupper($edReqId)])) {
        $resolvedSlug = $edSlugByLegacyId[strtoupper($edReqId)];
    }
    $edEditPost = nv_blog_post($resolvedSlug, true);
    if (!$edEditPost) {
        // Case-insensitive fallback scan
        foreach ($edAllPosts as $p) {
            if (strcasecmp((string) $p['slug'], $resolvedSlug) === 0) {
                $edEditPost = $p;
                break;
            }
        }
    }
}
$edIsEditor = ($edIsNew || $edEditPost !== null);
$edNotFoundSlug = (!$edIsNew && $edReqId !== '' && $edEditPost === null) ? $edReqId : '';

$edStatusPill = static function (string $st): string {
    $s = strtolower(trim($st));
    if (in_array($s, ['published', 'verified', 'active'], true)) {
        return 'is-good';
    }
    if (in_array($s, ['draft', 'in review'], true)) {
        return 'is-warn';
    }
    return 'is-bad';
};

// Summary KPIs
$edTotal   = count($edAllPosts);
$edPub     = 0;
$edDraftAr = 0;
$edLatest  = '-';
foreach ($edAllPosts as $p) {
    $st = strtolower(trim((string) ($p['status'] ?? 'Published')));
    if ($st === 'published') {
        $edPub++;
    } else {
        $edDraftAr++;
    }
    $dt = (string) ($p['date_iso'] ?? '');
    if ($dt !== '' && ($edLatest === '-' || strcmp($dt, $edLatest) > 0)) {
        $edLatest = $dt;
    }
}

$edFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-ed { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-ed button[disabled], .nv-adm-ed a[aria-disabled="true"] { opacity: 0.48; cursor: not-allowed; pointer-events: none; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }
.nv-adm-ed-note {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(217, 45, 32, 0.28); background: rgba(217, 45, 32, 0.08);
    color: var(--nv-bad, #b42318); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-ed-note { color: #fca5a5; background: rgba(239, 68, 68, 0.15); }

/* KPI Grid */
.nv-adm-ed-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-ed-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-ed-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-ed-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-ed-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-ed-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--ed-bg); color: var(--ed-fg);
}
.nv-adm-ed-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-ed-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-ed-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.ed-tone-blue    { --ed-bg: rgba(43, 91, 255, 0.12);  --ed-fg: #2b5bff; }
.ed-tone-emerald { --ed-bg: rgba(10, 143, 94, 0.12);  --ed-fg: #0a8f5e; }
.ed-tone-amber   { --ed-bg: rgba(245, 158, 11, 0.14); --ed-fg: #b45309; }
.ed-tone-violet  { --ed-bg: rgba(123, 92, 250, 0.13); --ed-fg: #6d4aff; }
html[data-theme="dark"] .ed-tone-blue    { --ed-bg: rgba(96, 165, 250, 0.18); --ed-fg: #93c5fd; }
html[data-theme="dark"] .ed-tone-emerald { --ed-bg: rgba(52, 211, 153, 0.18); --ed-fg: #6ee7b7; }
html[data-theme="dark"] .ed-tone-amber   { --ed-bg: rgba(251, 191, 36, 0.18); --ed-fg: #fcd34d; }
html[data-theme="dark"] .ed-tone-violet  { --ed-bg: rgba(167, 139, 250, 0.18); --ed-fg: #c4b5fd; }

/* Table Controls & Cells */
.nv-adm-ed-tools { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-adm-ed-in, .nv-adm-ed-sel, .nv-adm-ed-ta {
    height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
    transition: border-color .15s ease, box-shadow .15s ease;
}
.nv-adm-ed-in:focus, .nv-adm-ed-sel:focus, .nv-adm-ed-ta:focus {
    outline: none; border-color: #2b5bff; box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-adm-ed-ta { height: auto; padding: 11px 13px; line-height: 1.55; resize: vertical; }
html[data-theme="dark"] .nv-adm-ed-in,
html[data-theme="dark"] .nv-adm-ed-sel,
html[data-theme="dark"] .nv-adm-ed-ta { background: var(--nv-card-2); }

.nv-adm-ed .nv-table th:first-child, .nv-adm-ed .nv-table td:first-child { padding-left: 20px; }
.nv-adm-ed .nv-table th:last-child, .nv-adm-ed .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-ed-thumb {
    width: 52px; height: 36px; border-radius: 8px; object-fit: cover; display: block;
    background: var(--nv-card-2); border: 1px solid var(--nv-line);
}
.nv-adm-ed-type {
    display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px;
    font-size: 11.5px; font-weight: 600; white-space: nowrap;
    background: rgba(43, 91, 255, 0.12); color: #2b5bff;
}
html[data-theme="dark"] .nv-adm-ed-type { background: rgba(96, 165, 250, 0.2); color: #93c5fd; }
.nv-adm-ed-meta { margin-top: 3px; font-size: 11.5px; color: var(--nv-muted); line-height: 1.35; }
.nv-adm-ed-exc {
    margin-top: 3px; font-size: 12px; color: var(--nv-muted); line-height: 1.35;
    display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;
    max-width: 440px;
}
.nv-adm-ed-empty { text-align: center; padding: 28px 16px !important; color: var(--nv-muted); font-size: 13px; }
.nv-adm-ed-newlink { display: inline-flex; align-items: center; gap: 5px; text-decoration: none; height: 34px; padding: 0 15px; font-size: 12.5px; }
.nv-adm-ed-openbtn { display: inline-flex; align-items: center; text-decoration: none; height: 30px; padding: 0 13px; font-size: 12px; }

/* Dedicated Article Editor */
.nv-ed-topbar {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
}
.nv-ed-topbar__left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.nv-ed-topbar__right { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ed-back {
    display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 13px;
    border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-card);
    color: var(--nv-ink); font-size: 12.5px; font-weight: 600; text-decoration: none;
}
.nv-ed-back:hover { border-color: #2b5bff; color: #2b5bff; }
html[data-theme="dark"] .nv-ed-back:hover { color: #93c5fd; border-color: #60a5fa; }

.nv-ed-grid {
    display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 16px; align-items: start;
}
.nv-ed-card {
    padding: 20px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 8px 24px -20px rgba(15, 23, 42, 0.22);
    display: flex; flex-direction: column; gap: 16px; min-width: 0;
}
html[data-theme="dark"] .nv-ed-card { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-ed-side { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-ed-card__h {
    margin: 0; font-size: 14px; font-weight: 700; color: var(--nv-ink);
    display: flex; align-items: center; justify-content: space-between; gap: 8px;
}
.nv-ed-field { display: flex; flex-direction: column; gap: 5px; min-width: 0; }
.nv-ed-field label { font-size: 12px; font-weight: 600; color: var(--nv-ink-2); display: flex; justify-content: space-between; align-items: center; gap: 8px; }
.nv-ed-field small { font-size: 11.5px; color: var(--nv-muted); }
.nv-ed-field .nv-adm-ed-in,
.nv-ed-field .nv-adm-ed-sel,
.nv-ed-field .nv-adm-ed-ta { width: 100%; height: 38px; box-sizing: border-box; }
.nv-ed-field .nv-adm-ed-ta { height: auto; }
.nv-ed-title-in { font-size: 16px !important; font-weight: 600 !important; height: 44px !important; }

.nv-ed-row2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }

/* Editor Toolbar (aria-pressed buttons, zero role="tablist") */
.nv-ed-toolbar {
    display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;
    padding: 7px 9px; border-radius: 12px 12px 0 0;
    border: 1px solid var(--nv-line-2); border-bottom: 0;
    background: var(--nv-surface);
}
html[data-theme="dark"] .nv-ed-toolbar { background: var(--nv-card-2); }
.nv-ed-tgrp { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; }
.nv-ed-tbtn {
    height: 30px; padding: 0 10px; border-radius: 8px; border: 1px solid transparent;
    background: transparent; color: var(--nv-ink-2); font-size: 12px; font-weight: 600;
    font-family: inherit; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;
}
.nv-ed-tbtn:hover { background: var(--nv-card); border-color: var(--nv-line-2); color: var(--nv-ink); }
.nv-ed-tbtn[aria-pressed="true"] {
    background: #2b5bff; color: #fff; border-color: #2b5bff;
}
.nv-ed-tsep { width: 1px; height: 18px; background: var(--nv-line-2); margin: 0 2px; }
.nv-ed-body-ta {
    width: 100%; min-height: 360px; box-sizing: border-box;
    border-radius: 0 0 12px 12px !important;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace !important;
    font-size: 13px !important; line-height: 1.6 !important;
}
.nv-ed-preview {
    min-height: 360px; padding: 20px 22px; border-radius: 0 0 12px 12px;
    border: 1px solid var(--nv-line-2); background: var(--nv-card); overflow: auto;
}
.nv-ed-preview[hidden] { display: none; }

/* Article body preview matching app/blog-post.php .nv-article-body */
.nv-article-body {
    color: #334155; font-size: 15.5px; line-height: 1.75;
}
.nv-article-body h2 {
    margin: 1.6rem 0 0.65rem; font-size: 1.3rem; font-weight: 700;
    letter-spacing: -0.02em; color: #121111;
}
.nv-article-body h2:first-child { margin-top: 0; }
.nv-article-body h3 { margin: 1.25rem 0 0.5rem; font-size: 1.08rem; font-weight: 600; color: #121111; }
.nv-article-body p { margin: 0 0 1rem; }
.nv-article-body ul, .nv-article-body ol { margin: 0 0 1.15rem 1.3rem; display: grid; gap: 0.35rem; }
.nv-article-body ul { list-style-type: disc; }
.nv-article-body ol { list-style-type: decimal; }
.nv-article-body strong { color: #081F5C; font-weight: 600; }
.nv-article-body a { color: #2b5bff; text-decoration: underline; }
.nv-article-body blockquote {
    margin: 1rem 0; padding: 8px 14px; border-left: 3px solid #2b5bff;
    color: #475569; background: rgba(43, 91, 255, 0.04); border-radius: 0 8px 8px 0;
}
.nv-article-body .callout {
    margin: 1.25rem 0; border-radius: 14px; border: 1px solid rgba(37, 99, 255, 0.22);
    background: #EEF4FF; padding: 13px 16px; font-size: 0.92rem; color: #081F5C;
}
html[data-theme="dark"] .nv-article-body { color: #cbd5e1; }
html[data-theme="dark"] .nv-article-body h2,
html[data-theme="dark"] .nv-article-body h3 { color: #f8fafc; }
html[data-theme="dark"] .nv-article-body strong { color: #93c5fd; }
html[data-theme="dark"] .nv-article-body a { color: #60a5fa; }
html[data-theme="dark"] .nv-article-body blockquote { color: #cbd5e1; background: rgba(96, 165, 250, 0.08); border-left-color: #60a5fa; }
html[data-theme="dark"] .nv-article-body .callout {
    background: rgba(43, 91, 255, 0.16); border-color: rgba(96, 165, 250, 0.34); color: #dbeafe;
}

/* Cover upload */
.nv-ed-cover {
    width: 100%; aspect-ratio: 16 / 10; border-radius: 12px; overflow: hidden;
    background: var(--nv-card-2); border: 1px solid var(--nv-line); position: relative;
}
.nv-ed-cover img { width: 100%; height: 100%; object-fit: cover; display: block; }
.nv-ed-cover-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ed-file-lbl {
    display: inline-flex; align-items: center; justify-content: center; height: 33px; padding: 0 12px;
    border-radius: 9px; border: 1px solid var(--nv-line-2); background: var(--nv-surface);
    color: var(--nv-ink); font-size: 12px; font-weight: 600; cursor: pointer;
}
.nv-ed-file-lbl:hover { border-color: #2b5bff; color: #2b5bff; }
html[data-theme="dark"] .nv-ed-file-lbl { background: var(--nv-card-2); }
.nv-ed-file-lbl input { display: none; }

.nv-ed-err {
    margin: 0; padding: 10px 12px; border-radius: 10px; font-size: 12.5px; font-weight: 600;
    color: var(--nv-bad, #b42318); background: rgba(217, 45, 32, 0.08); border: 1px solid rgba(217, 45, 32, 0.25);
}
.nv-ed-err[hidden] { display: none; }

.nv-ed-foot {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding: 14px 20px; border-radius: 16px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line);
}
.nv-ed-foot__r { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ed-btn-danger {
    height: 36px; padding: 0 14px; border-radius: 10px; border: 1px solid rgba(217, 45, 32, 0.35);
    background: rgba(217, 45, 32, 0.08); color: #b42318; font-size: 12.5px; font-weight: 600;
    font-family: inherit; cursor: pointer;
}
.nv-ed-btn-danger:hover { background: rgba(217, 45, 32, 0.14); }
html[data-theme="dark"] .nv-ed-btn-danger { color: #fca5a5; border-color: rgba(248, 113, 113, 0.38); background: rgba(239, 68, 68, 0.15); }

@media (max-width: 1080px) {
    .nv-ed-grid { grid-template-columns: 1fr; }
    .nv-adm-ed-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
    .nv-adm-ed-kgrid { grid-template-columns: 1fr; }
    .nv-ed-row2 { grid-template-columns: 1fr; }
}
</style>

<div class="nv-adm-ed">
    <?php if (!$edCan): ?>
        <div class="nv-adm-rbac">Read-only editorial view for <strong><?= $edE($edProfile['role_label'] ?? 'Read only') ?></strong>. Creating, editing, or deleting blog articles requires Content Editor or Super Admin CMS permissions.</div>
    <?php endif; ?>

    <?php if ($edIsEditor): ?>
        <?php
        $evIsNew    = $edIsNew;
        $evOrigSlug = $evIsNew ? '' : (string) ($edEditPost['slug'] ?? '');
        $evTitle    = $evIsNew ? '' : (string) ($edEditPost['title'] ?? '');
        $evCat      = $evIsNew ? 'Guides' : (string) ($edEditPost['category'] ?? 'Guides');
        $evAuthor   = $evIsNew ? (string) ($edProfile['name'] ?? 'NESVRA Editorial Team') : (string) ($edEditPost['author'] ?? 'NESVRA Editorial Team');
        $evDate     = $evIsNew ? date('Y-m-d') : (string) ($edEditPost['date_iso'] ?? date('Y-m-d'));
        $evRead     = $evIsNew ? 5 : max(1, (int) ($edEditPost['read_mins'] ?? 5));
        $evStatus   = $evIsNew ? 'Draft' : (string) ($edEditPost['status'] ?? 'Published');
        $evExcerpt  = $evIsNew ? '' : (string) ($edEditPost['excerpt'] ?? '');
        $evSeoTitle = $evIsNew ? '' : (string) ($edEditPost['seo_title'] ?? '');
        $evMeta     = $evIsNew ? '' : (string) ($edEditPost['meta'] ?? '');
        $evBody     = $evIsNew ? '' : (string) ($edEditPost['body'] ?? '');
        $evImgRel   = $evIsNew ? nv_blog_default_image_for_category($evCat) : (string) ($edEditPost['image'] ?? nv_blog_default_image_for_category($evCat));
        $evImgSrc   = '../' . ltrim($evImgRel, '/');
        $evEditorPayload = [
            'canManage' => $edCan,
            'isNew'     => $evIsNew,
            'origSlug'  => $evOrigSlug,
            'imgRel'    => $evImgRel,
            'catImages' => nv_blog_default_image_map(),
        ];
        ?>
        <div class="nv-ed-topbar">
            <div class="nv-ed-topbar__left">
                <a href="./?page=editorial" class="nv-ed-back">&larr; All blog articles</a>
                <span class="nv-pill <?= $edStatusPill($evStatus) ?>" id="ed-top-status"><?= $edE($evStatus) ?></span>
                <?php if (!$evIsNew): ?>
                    <span class="nv-mono" style="font-size:12px;color:var(--nv-muted)">/<?= $edE($evOrigSlug) ?></span>
                <?php endif; ?>
            </div>
            <div class="nv-ed-topbar__right">
                <?php if (!$evIsNew): ?>
                    <a href="../blog-post.php?slug=<?= rawurlencode($evOrigSlug) ?>" target="_blank" rel="noopener noreferrer" class="nv-pbtn nv-pbtn--ghost nv-adm-ed-newlink">View live article &rarr;</a>
                <?php endif; ?>
            </div>
        </div>

        <form id="ed-editor-form" novalidate style="display:flex;flex-direction:column;gap:16px">
            <div class="nv-ed-grid">
                <!-- Main Editor Column -->
                <div class="nv-ed-card">
                    <div class="nv-ed-field">
                        <label for="ed-e-title">
                            <span>Article title</span>
                            <small id="ed-e-title-count">0 / 180</small>
                        </label>
                        <input id="ed-e-title" class="nv-adm-ed-in nv-ed-title-in" required maxlength="180" value="<?= $edE($evTitle) ?>" placeholder="Enter a clear, compelling headline"<?= !$edCan ? ' disabled' : '' ?>>
                    </div>

                    <div class="nv-ed-field">
                        <label for="ed-e-slug">
                            <span>URL slug</span>
                            <small class="nv-mono" id="ed-e-slug-prev">/blog-post?slug=<?= $edE($evOrigSlug !== '' ? $evOrigSlug : 'your-article-slug') ?></small>
                        </label>
                        <input id="ed-e-slug" class="nv-adm-ed-in nv-mono" maxlength="120" value="<?= $edE($evOrigSlug) ?>" placeholder="auto-generated-from-title"<?= !$edCan ? ' disabled' : '' ?>>
                    </div>

                    <div class="nv-ed-field">
                        <label for="ed-e-excerpt">
                            <span>Summary / Excerpt</span>
                            <small>Shown on homepage &amp; blog cards</small>
                        </label>
                        <textarea id="ed-e-excerpt" class="nv-adm-ed-ta" rows="3" maxlength="400" placeholder="Write a short 1-2 sentence summary that hooks readers..."<?= !$edCan ? ' disabled' : '' ?>><?= $edE($evExcerpt) ?></textarea>
                    </div>

                    <div class="nv-ed-field">
                        <label for="ed-e-body">
                            <span>Full article content</span>
                            <small>Supports HTML headings, lists, links &amp; callouts, or plain paragraphs</small>
                        </label>
                        <div>
                            <div class="nv-ed-toolbar">
                                <div class="nv-ed-tgrp">
                                    <button type="button" class="nv-ed-tbtn" id="ed-mode-write" aria-pressed="true">Write</button>
                                    <button type="button" class="nv-ed-tbtn" id="ed-mode-preview" aria-pressed="false">Preview</button>
                                    <span class="nv-ed-tsep" aria-hidden="true"></span>
                                    <button type="button" class="nv-ed-tbtn" data-ed-ins="h2"<?= !$edCan ? ' disabled' : '' ?>>H2 heading</button>
                                    <button type="button" class="nv-ed-tbtn" data-ed-ins="bold"<?= !$edCan ? ' disabled' : '' ?>>Bold</button>
                                    <button type="button" class="nv-ed-tbtn" data-ed-ins="list"<?= !$edCan ? ' disabled' : '' ?>>Bullet list</button>
                                    <button type="button" class="nv-ed-tbtn" data-ed-ins="callout"<?= !$edCan ? ' disabled' : '' ?>>Callout box</button>
                                </div>
                                <small id="ed-e-words" style="font-size:11.5px;color:var(--nv-muted)">0 words</small>
                            </div>
                            <textarea id="ed-e-body" class="nv-adm-ed-ta nv-ed-body-ta" required placeholder="Start writing your article content here..."<?= !$edCan ? ' disabled' : '' ?>><?= $edE($evBody) ?></textarea>
                            <div id="ed-e-preview" class="nv-ed-preview nv-article-body" hidden aria-live="polite"></div>
                        </div>
                    </div>
                </div>

                <!-- Publishing Sidebar -->
                <aside class="nv-ed-side">
                    <section class="nv-ed-card" aria-label="Cover image">
                        <h3 class="nv-ed-card__h">Cover image</h3>
                        <div class="nv-ed-cover">
                            <img id="ed-cover-img" src="<?= $edE($evImgSrc) ?>" alt="Article cover preview">
                        </div>
                        <div class="nv-ed-cover-actions">
                            <label class="nv-ed-file-lbl"<?= !$edCan ? ' aria-disabled="true"' : '' ?>>
                                <span>Upload cover</span>
                                <input type="file" id="ed-cover-file" accept="image/png,image/jpeg,image/webp,image/svg+xml"<?= !$edCan ? ' disabled' : '' ?>>
                            </label>
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="ed-cover-reset" style="height:33px;padding:0 12px;font-size:12px"<?= !$edCan ? ' disabled' : '' ?>>Reset image</button>
                        </div>
                        <small style="font-size:11.5px;color:var(--nv-muted);margin-top:-8px">PNG, JPG, WebP, or SVG. Max 2 MB. Recommended 16:10 ratio.</small>
                    </section>

                    <section class="nv-ed-card" aria-label="Publishing details">
                        <h3 class="nv-ed-card__h">Publishing details</h3>

                        <div class="nv-ed-field">
                            <label for="ed-e-status">Status</label>
                            <select id="ed-e-status" class="nv-adm-ed-sel"<?= !$edCan ? ' disabled' : '' ?>>
                                <?php foreach (['Published', 'Draft', 'Archived'] as $opt): ?>
                                    <option value="<?= $edE($opt) ?>"<?= strcasecmp($evStatus, $opt) === 0 ? ' selected' : '' ?>><?= $edE($opt) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="nv-ed-field">
                            <label for="ed-e-cat">Category</label>
                            <input id="ed-e-cat" class="nv-adm-ed-in" list="ed-cat-list" maxlength="60" value="<?= $edE($evCat) ?>" placeholder="Select or type category"<?= !$edCan ? ' disabled' : '' ?>>
                            <datalist id="ed-cat-list">
                                <?php foreach ($edCategories as $catOpt): ?>
                                    <option value="<?= $edE($catOpt) ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>

                        <div class="nv-ed-field">
                            <label for="ed-e-author">Author</label>
                            <input id="ed-e-author" class="nv-adm-ed-in" required maxlength="100" value="<?= $edE($evAuthor) ?>" placeholder="NESVRA Editorial Team"<?= !$edCan ? ' disabled' : '' ?>>
                        </div>

                        <div class="nv-ed-row2">
                            <div class="nv-ed-field">
                                <label for="ed-e-date">Publish date</label>
                                <input id="ed-e-date" type="date" class="nv-adm-ed-in nv-mono" required value="<?= $edE($evDate) ?>"<?= !$edCan ? ' disabled' : '' ?>>
                            </div>
                            <div class="nv-ed-field">
                                <label for="ed-e-read">Read time (min)</label>
                                <input id="ed-e-read" type="number" min="1" max="60" step="1" class="nv-adm-ed-in nv-mono" value="<?= (int) $evRead ?>"<?= !$edCan ? ' disabled' : '' ?>>
                            </div>
                        </div>
                    </section>

                    <section class="nv-ed-card" aria-label="Search engine optimization">
                        <h3 class="nv-ed-card__h">SEO metadata</h3>

                        <div class="nv-ed-field">
                            <label for="ed-e-seo-title">
                                <span>SEO Title</span>
                                <small id="ed-e-seo-tc">0 / 70</small>
                            </label>
                            <input id="ed-e-seo-title" class="nv-adm-ed-in" maxlength="160" value="<?= $edE($evSeoTitle) ?>" placeholder="Defaults to article title"<?= !$edCan ? ' disabled' : '' ?>>
                        </div>

                        <div class="nv-ed-field">
                            <label for="ed-e-meta">
                                <span>SEO Meta Description</span>
                                <small id="ed-e-meta-c">0 / 160</small>
                            </label>
                            <textarea id="ed-e-meta" class="nv-adm-ed-ta" rows="3" maxlength="320" placeholder="Defaults to summary excerpt"<?= !$edCan ? ' disabled' : '' ?>><?= $edE($evMeta) ?></textarea>
                        </div>
                    </section>
                </aside>
            </div>

            <p id="ed-editor-err" class="nv-ed-err" role="alert" hidden></p>

            <div class="nv-ed-foot">
                <div>
                    <?php if (!$evIsNew): ?>
                        <button type="button" class="nv-ed-btn-danger" id="ed-delete-btn"<?= !$edCan ? ' disabled' : '' ?>>Delete article</button>
                    <?php endif; ?>
                </div>
                <div class="nv-ed-foot__r">
                    <a href="./?page=editorial" class="nv-pbtn nv-pbtn--ghost nv-adm-ed-newlink" style="height:36px">Cancel</a>
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="ed-save-draft-btn" style="height:36px;padding:0 15px;font-size:12.5px"<?= !$edCan ? ' disabled' : '' ?>>Save draft</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="ed-save-pub-btn" style="height:36px;padding:0 18px;font-size:12.5px"<?= !$edCan ? ' disabled' : '' ?>>Save &amp; publish</button>
                </div>
            </div>
        </form>

        <script>
        (() => {
            const meta = <?= json_encode($evEditorPayload, $edFlags) ?>;
            const canManage = !!meta.canManage;
            const $ = (id) => document.getElementById(id);

            const titleIn    = $('ed-e-title');
            const slugIn     = $('ed-e-slug');
            const excerptIn  = $('ed-e-excerpt');
            const bodyIn     = $('ed-e-body');
            const previewEl  = $('ed-e-preview');
            const catIn      = $('ed-e-cat');
            const authorIn   = $('ed-e-author');
            const dateIn     = $('ed-e-date');
            const readIn     = $('ed-e-read');
            const statusIn   = $('ed-e-status');
            const seoTitleIn = $('ed-e-seo-title');
            const metaIn     = $('ed-e-meta');
            const coverImg   = $('ed-cover-img');
            const coverFile  = $('ed-cover-file');
            const coverReset = $('ed-cover-reset');
            const errEl      = $('ed-editor-err');
            const topStatus  = $('ed-top-status');
            const savePubBtn = $('ed-save-pub-btn');
            const saveDrfBtn = $('ed-save-draft-btn');
            const modeWrite  = $('ed-mode-write');
            const modePrev   = $('ed-mode-preview');

            let slugTouched = !meta.isNew && slugIn.value.trim() !== '';
            let uploadedDataUrl = '';
            let resetImage = false;

            function slugify(s) {
                return String(s || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 120);
            }

            function defaultCoverForCat(cat) {
                const map = meta.catImages || {};
                const clean = String(cat || '').trim().toLowerCase();
                for (const k of Object.keys(map)) {
                    if (k.toLowerCase() === clean) return map[k];
                }
                return 'assets/img/media/happy-customer.webp';
            }

            function updateCounts() {
                $('ed-e-title-count').textContent = titleIn.value.length + ' / 180';
                $('ed-e-seo-tc').textContent = seoTitleIn.value.length + ' / 70';
                $('ed-e-meta-c').textContent = metaIn.value.length + ' / 160';
                const slugText = slugify(slugIn.value || titleIn.value) || 'your-article-slug';
                $('ed-e-slug-prev').textContent = '/blog-post?slug=' + slugText;
                const plain = bodyIn.value.replace(/<[^>]+>/g, ' ').trim();
                const words = plain ? plain.split(/\s+/).length : 0;
                $('ed-e-words').textContent = words.toLocaleString('en-US') + ' word' + (words === 1 ? '' : 's');
            }

            function syncStatusBadge() {
                const st = statusIn.value;
                topStatus.textContent = st;
                topStatus.className = 'nv-pill ' + (st === 'Published' ? 'is-good' : (st === 'Draft' ? 'is-warn' : 'is-bad'));
                savePubBtn.textContent = st === 'Published' ? 'Save & publish' : 'Save article';
            }

            function sanitizePreviewHtml(raw) {
                const text = String(raw || '').replace(/\r\n?/g, '\n').trim();
                if (!text) return '<p style="color:var(--nv-muted)">Start writing to see your live article preview...</p>';
                if (!/<(p|h2|h3|ul|ol|div)\b/i.test(text)) {
                    return text.split(/\n{2,}/).map((blk) => {
                        const esc = blk.trim()
                            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                        return '<p>' + esc.replace(/\n/g, '<br>') + '</p>';
                    }).join('');
                }
                const doc = new DOMParser().parseFromString(text, 'text/html');
                doc.querySelectorAll('script,style,iframe,object,embed').forEach((n) => n.remove());
                doc.querySelectorAll('*').forEach((el) => {
                    Array.from(el.attributes).forEach((attr) => {
                        const nm = attr.name.toLowerCase();
                        const val = attr.value.trim().toLowerCase().replace(/\s+/g, '');
                        if (nm.startsWith('on') || ((nm === 'href' || nm === 'src') && /^(javascript|vbscript|data):/.test(val))) {
                            el.removeAttribute(attr.name);
                        }
                    });
                });
                return doc.body.innerHTML;
            }

            function setMode(mode) {
                const isPrev = mode === 'preview';
                modeWrite.setAttribute('aria-pressed', isPrev ? 'false' : 'true');
                modePrev.setAttribute('aria-pressed', isPrev ? 'true' : 'false');
                bodyIn.hidden = isPrev;
                previewEl.hidden = !isPrev;
                if (isPrev) {
                    previewEl.innerHTML = sanitizePreviewHtml(bodyIn.value);
                }
            }

            function insertSnippet(kind) {
                if (!canManage) return;
                if (!bodyIn.hidden) {
                    // already in write mode
                } else {
                    setMode('write');
                }
                const start = bodyIn.selectionStart || 0;
                const end = bodyIn.selectionEnd || 0;
                const sel = bodyIn.value.slice(start, end);
                let snippet = '';
                if (kind === 'h2') {
                    snippet = '\n<h2>' + (sel || 'Section heading') + '</h2>\n';
                } else if (kind === 'bold') {
                    snippet = '<strong>' + (sel || 'important text') + '</strong>';
                } else if (kind === 'list') {
                    snippet = '\n<ul>\n  <li>' + (sel || 'First point') + '</li>\n  <li>Second point</li>\n  <li>Third point</li>\n</ul>\n';
                } else if (kind === 'callout') {
                    snippet = '\n<div class="callout"><strong>Tip:</strong> ' + (sel || 'Add a helpful note or takeaway for readers.') + '</div>\n';
                }
                bodyIn.value = bodyIn.value.slice(0, start) + snippet + bodyIn.value.slice(end);
                bodyIn.focus();
                const pos = start + snippet.length;
                bodyIn.setSelectionRange(pos, pos);
                updateCounts();
            }

            titleIn.addEventListener('input', () => {
                if (meta.isNew && !slugTouched) {
                    slugIn.value = slugify(titleIn.value);
                }
                updateCounts();
            });
            slugIn.addEventListener('input', () => {
                slugTouched = slugIn.value.trim() !== '';
                updateCounts();
            });
            bodyIn.addEventListener('input', updateCounts);
            seoTitleIn.addEventListener('input', updateCounts);
            metaIn.addEventListener('input', updateCounts);
            statusIn.addEventListener('change', syncStatusBadge);

            modeWrite.addEventListener('click', () => setMode('write'));
            modePrev.addEventListener('click', () => setMode('preview'));
            document.querySelectorAll('[data-ed-ins]').forEach((btn) => {
                btn.addEventListener('click', () => insertSnippet(btn.getAttribute('data-ed-ins')));
            });

            coverFile.addEventListener('change', () => {
                const file = coverFile.files && coverFile.files[0];
                if (!file) return;
                if (file.size > 2 * 1024 * 1024) {
                    window.nvAdminUi.toast('Cover image exceeds the 2 MB limit.');
                    coverFile.value = '';
                    return;
                }
                const allowed = ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'];
                if (!allowed.includes(file.type)) {
                    window.nvAdminUi.toast('Unsupported image format. Use PNG, JPG, WebP, or SVG.');
                    coverFile.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = () => {
                    uploadedDataUrl = String(reader.result || '');
                    resetImage = false;
                    coverImg.src = uploadedDataUrl;
                };
                reader.readAsDataURL(file);
            });

            coverReset.addEventListener('click', () => {
                uploadedDataUrl = '';
                resetImage = true;
                coverFile.value = '';
                coverImg.src = '../' + defaultCoverForCat(catIn.value);
                window.nvAdminUi.toast('Cover image reset to category default (save to apply).');
            });

            function showError(msg) {
                errEl.textContent = msg;
                errEl.hidden = false;
            }

            function submitArticle(overrideStatus) {
                if (!canManage) return;
                errEl.hidden = true;

                const title = titleIn.value.trim();
                const author = authorIn.value.trim();
                const body = bodyIn.value.trim();
                const slug = slugify(slugIn.value.trim() || title);
                const status = overrideStatus || statusIn.value;

                if (!title || !author || !body) {
                    showError('Article title, author, and full article content are required.');
                    if (!title) titleIn.focus();
                    else if (!author) authorIn.focus();
                    else { setMode('write'); bodyIn.focus(); }
                    return;
                }
                if (!slug) {
                    showError('Please enter a valid URL slug.');
                    slugIn.focus();
                    return;
                }

                const payload = {
                    action: 'save',
                    orig_slug: meta.origSlug,
                    slug,
                    title,
                    category: catIn.value.trim() || 'Guides',
                    author,
                    date_iso: dateIn.value.trim(),
                    read_mins: Math.max(1, Math.min(60, parseInt(readIn.value || '5', 10) || 5)),
                    status,
                    excerpt: excerptIn.value.trim(),
                    seo_title: seoTitleIn.value.trim(),
                    meta: metaIn.value.trim(),
                    body,
                    image: meta.imgRel,
                    image_data_url: uploadedDataUrl,
                    reset_image: resetImage,
                };

                window.nvAdminUi.openAuditReasonModal({
                    title: (meta.isNew ? 'Create blog article: ' : 'Save blog article: ') + title,
                    desc: 'Saves to app/data/blog-posts.json as "' + status + '" and updates the live blog immediately.',
                    confirmLabel: status === 'Published' ? 'Save & publish' : 'Save article',
                    onConfirm: async (reason) => {
                        try {
                            const res = await fetch('api/blog-posts.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify(Object.assign({}, payload, { reason })),
                            });
                            const json = await res.json();
                            if (!res.ok || !json || !json.ok) {
                                const msg = (json && json.error) || 'Failed to save article.';
                                showError(msg);
                                window.nvAdminUi.toast(msg);
                                return false;
                            }
                            const savedSlug = (json.post && json.post.slug) ? String(json.post.slug) : slug;
                            window.nvAdminUi.toast('Article saved as ' + status + '.');
                            window.location.href = './?page=editorial&id=' + encodeURIComponent(savedSlug);
                            return true;
                        } catch (err) {
                            showError('Network error while saving article.');
                            window.nvAdminUi.toast('Network error while saving article.');
                            return false;
                        }
                    },
                });
            }

            $('ed-editor-form').addEventListener('submit', (e) => {
                e.preventDefault();
                submitArticle(null);
            });
            saveDrfBtn.addEventListener('click', () => submitArticle('Draft'));

            const delBtn = $('ed-delete-btn');
            if (delBtn) {
                delBtn.addEventListener('click', () => {
                    if (!canManage || meta.isNew) return;
                    window.nvAdminUi.openAuditReasonModal({
                        title: 'Delete article "' + (titleIn.value.trim() || meta.origSlug) + '"',
                        desc: 'Removes this article from the live blog and admin directory immediately.',
                        confirmLabel: 'Delete article',
                        onConfirm: async (reason) => {
                            try {
                                const res = await fetch('api/blog-posts.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({ action: 'delete', slug: meta.origSlug, reason }),
                                });
                                const json = await res.json();
                                if (!res.ok || !json || !json.ok) {
                                    window.nvAdminUi.toast((json && json.error) || 'Failed to delete article.');
                                    return false;
                                }
                                window.nvAdminUi.toast('Article deleted.');
                                window.location.href = './?page=editorial';
                                return true;
                            } catch (err) {
                                window.nvAdminUi.toast('Network error while deleting article.');
                                return false;
                            }
                        },
                    });
                });
            }

            updateCounts();
            syncStatusBadge();
        })();
        </script>
    <?php else: ?>
        <?php if ($edNotFoundSlug !== ''): ?>
            <div class="nv-adm-ed-note">Blog article <strong><?= $edE($edNotFoundSlug) ?></strong> was not found. Showing all articles instead.</div>
        <?php endif; ?>

        <section class="nv-adm-ed-kgrid" aria-label="Blog articles summary metrics">
            <article class="nv-adm-ed-kcard">
                <div class="nv-adm-ed-kcard__top">
                    <span class="nv-adm-ed-kcard__lbl">Total articles</span>
                    <span class="nv-adm-ed-kcard__ico ed-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg></span>
                </div>
                <strong class="nv-adm-ed-kcard__val" id="ed-kpi-total"><?= number_format($edTotal) ?></strong>
                <span class="nv-adm-ed-kcard__sub">Guides &amp; thought leadership</span>
            </article>
            <article class="nv-adm-ed-kcard">
                <div class="nv-adm-ed-kcard__top">
                    <span class="nv-adm-ed-kcard__lbl">Published</span>
                    <span class="nv-adm-ed-kcard__ico ed-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
                </div>
                <strong class="nv-adm-ed-kcard__val" id="ed-kpi-pub"><?= number_format($edPub) ?></strong>
                <span class="nv-adm-ed-kcard__sub">Live on blog</span>
            </article>
            <article class="nv-adm-ed-kcard">
                <div class="nv-adm-ed-kcard__top">
                    <span class="nv-adm-ed-kcard__lbl">Draft &amp; archived</span>
                    <span class="nv-adm-ed-kcard__ico ed-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
                </div>
                <strong class="nv-adm-ed-kcard__val" id="ed-kpi-draft"><?= number_format($edDraftAr) ?></strong>
                <span class="nv-adm-ed-kcard__sub">Hidden from public blog</span>
            </article>
            <article class="nv-adm-ed-kcard">
                <div class="nv-adm-ed-kcard__top">
                    <span class="nv-adm-ed-kcard__lbl">Latest date</span>
                    <span class="nv-adm-ed-kcard__ico ed-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                </div>
                <strong class="nv-adm-ed-kcard__val nv-mono" id="ed-kpi-latest" style="font-size:20px"><?= $edE($edLatest) ?></strong>
                <span class="nv-adm-ed-kcard__sub">Most recent article</span>
            </article>
        </section>

        <section class="nv-card nv-card--flush" aria-label="Blog articles">
            <div class="nv-chead">
                <div>
                    <h2>Blog articles</h2>
                    <small>Product guides, fintech insights, and SEO articles persisted to blog-posts.json</small>
                </div>
                <div class="nv-adm-ed-tools">
                    <input type="search" id="ed-search" class="nv-adm-ed-in" style="height:34px;min-width:210px" placeholder="Search title, slug, excerpt, or author">
                    <select id="ed-cat-filter" class="nv-adm-ed-sel" style="height:34px" aria-label="Filter by category">
                        <option value="">All categories</option>
                        <?php foreach ($edCategories as $catOpt): ?>
                            <option value="<?= $edE($catOpt) ?>"><?= $edE($catOpt) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <a href="./?page=editorial&amp;action=new" class="nv-pbtn nv-pbtn--add nv-adm-ed-newlink"<?= !$edCan ? ' aria-disabled="true"' : '' ?>>+ New article</a>
                </div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table">
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Category</th>
                            <th>Article title</th>
                            <th>Author</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="is-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="ed-body">
                        <?php if (empty($edAllPosts)): ?>
                            <tr><td colspan="7" class="nv-adm-ed-empty">No blog articles yet. Click "+ New article" to publish your first post.</td></tr>
                        <?php else: ?>
                            <?php foreach ($edAllPosts as $p): ?>
                                <?php
                                $pSlug = (string) ($p['slug'] ?? '');
                                $pCat  = (string) ($p['category'] ?? 'Guides');
                                $pTitle = (string) ($p['title'] ?? '');
                                $pAuthor = (string) ($p['author'] ?? 'NESVRA Editorial Team');
                                $pDate = (string) ($p['date_iso'] ?? '');
                                $pRead = (int) ($p['read_mins'] ?? 5);
                                $pStatus = (string) ($p['status'] ?? 'Published');
                                $pExc = (string) ($p['excerpt'] ?? '');
                                $pImg = '../' . ltrim((string) ($p['image'] ?? 'assets/img/media/happy-customer.webp'), '/');
                                $pSearch = strtolower(implode(' ', [$pSlug, $pTitle, $pCat, $pAuthor, $pStatus, $pExc]));
                                ?>
                                <tr data-ed-cat="<?= $edE($pCat) ?>" data-ed-search="<?= $edE($pSearch) ?>">
                                    <td data-label="Cover">
                                        <img src="<?= $edE($pImg) ?>" alt="<?= $edE($pTitle) ?>" class="nv-adm-ed-thumb" loading="lazy">
                                    </td>
                                    <td data-label="Category"><span class="nv-adm-ed-type"><?= $edE($pCat) ?></span></td>
                                    <td data-label="Article title">
                                        <b><?= $edE($pTitle) ?></b>
                                        <div class="nv-adm-ed-meta"><span class="nv-mono">/<?= $edE($pSlug) ?></span> &middot; <?= $pRead ?> min read</div>
                                        <?php if ($pExc !== ''): ?>
                                            <div class="nv-adm-ed-exc"><?= $edE($pExc) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Author"><?= $edE($pAuthor) ?></td>
                                    <td class="nv-mono" data-label="Date"><?= $edE($pDate) ?></td>
                                    <td data-label="Status"><span class="nv-pill <?= $edStatusPill($pStatus) ?>"><?= $edE($pStatus) ?></span></td>
                                    <td class="is-right" data-label="Action">
                                        <a class="nv-pbtn nv-pbtn--ghost nv-adm-ed-openbtn" href="./?page=editorial&amp;id=<?= rawurlencode($pSlug) ?>">Open</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <script>
        (() => {
            const searchIn = document.getElementById('ed-search');
            const catSel   = document.getElementById('ed-cat-filter');
            const tbody    = document.getElementById('ed-body');
            if (!searchIn || !catSel || !tbody) return;

            const dataRows = Array.from(tbody.querySelectorAll('tr[data-ed-search]'));
            let emptyRow = null;

            function applyFilter() {
                const q = (searchIn.value || '').trim().toLowerCase();
                const cat = (catSel.value || '').trim().toLowerCase();
                let visible = 0;
                dataRows.forEach((tr) => {
                    const rowCat = (tr.getAttribute('data-ed-cat') || '').toLowerCase();
                    const rowHay = tr.getAttribute('data-ed-search') || '';
                    const match = (!cat || rowCat === cat) && (!q || rowHay.includes(q));
                    tr.hidden = !match;
                    if (match) visible++;
                });
                if (dataRows.length > 0 && visible === 0) {
                    if (!emptyRow) {
                        emptyRow = document.createElement('tr');
                        emptyRow.innerHTML = '<td colspan="7" class="nv-adm-ed-empty">No blog articles match this filter.</td>';
                        tbody.appendChild(emptyRow);
                    }
                    emptyRow.hidden = false;
                } else if (emptyRow) {
                    emptyRow.hidden = true;
                }
            }

            searchIn.addEventListener('input', applyFilter);
            catSel.addEventListener('change', applyFilter);
        })();
        </script>
    <?php endif; ?>
</div>
