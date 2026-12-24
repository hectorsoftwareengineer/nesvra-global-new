<?php partial('head'); $page = $GLOBALS['NV_PAGE']; ?>
<body data-page-module="<?= e($page['module'] ?? '') ?>"<?= !empty($page['viewed']) ? ' data-viewed="' . e($page['viewed']) . '"' : '' ?> data-rihana-context="<?= e($page['title'] ?? '') ?>">
<?php partial('header'); ?>
<main id="main" tabindex="-1">
<?= live_read_notice() ?>
<?php if (!empty($page['module'])): ?><?= module_unavailable($page['module_name'] ?? 'This service') ?><div data-module-content><?php endif; ?>
<?= $content ?>
<?php if (!empty($page['module'])): ?></div><?php endif; ?>
</main>
<?php partial('footer'); ?>
<?php partial('overlays'); ?>
<?php partial('scripts'); ?>
</body>
</html>
