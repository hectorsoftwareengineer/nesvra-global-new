            </main>
        </div>
    </div>

    <!-- Quick Jump Command Palette (âŒ˜K / Ctrl+K) -->
    <div id="nv-finder" class="nv-finder" role="dialog" aria-modal="true" aria-label="Quick navigation">
        <div class="nv-finder__box">
            <div class="nv-finder__head">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--nv-muted)">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input id="nv-finder-input" class="nv-finder__input" type="text" placeholder="Jump to any page...">
                <span class="nv-side__kbd" style="background:var(--nv-card-2);color:var(--nv-muted)">ESC</span>
            </div>
            <div class="nv-finder__list">
                <?php foreach ($flatNavItems ?? [] as $fi): ?>
                    <a
                        href="./?page=<?= urlencode($fi['slug']) ?>"
                        data-nv-finder-item
                        class="nv-finder__item"
                    >
                        <span><?= htmlspecialchars($fi['label'], ENT_QUOTES, 'UTF-8') ?></span>
                        <small><?= htmlspecialchars($fi['parent'], ENT_QUOTES, 'UTF-8') ?></small>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/receipt-modal.php'; ?>

    <?php
    $rihanaAppPrefix = '../';
    require_once dirname(__DIR__, 2) . '/partials/rihana-toggle.php';
    require_once dirname(__DIR__, 2) . '/partials/rihana-chatbot.php';
    ?>

    <script src="<?= htmlspecialchars($nvAssetBase ?? 'assets/', ENT_QUOTES, 'UTF-8') ?>dashboard.js?v=<?= @filemtime(__DIR__ . '/../assets/dashboard.js') ?: 1 ?>" defer></script>
</body>
</html>
