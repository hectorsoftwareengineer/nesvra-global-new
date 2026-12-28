<?php

declare(strict_types=1);
require_once __DIR__ . '/data/blog.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$post = nv_blog_post($slug);

if (!$post) {
    http_response_code(404);
    $all = nv_blog_posts();
    $post = $all[0] ?? null;
    $notFound = ($slug !== '');
} else {
    $notFound = false;
}

$pageTitle       = ($post['seo_title'] ?? $post['title'] ?? 'Blog Post') . ' | NESVRA Global';
$pageDescription = (string) ($post['meta'] ?? $post['excerpt'] ?? '');
$pageOgImage     = (string) ($post['image'] ?? 'assets/img/og/og-knowledge.png');
require __DIR__ . '/partials/head.php';

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$relatedPosts = $post ? nv_blog_related($post, 3) : [];
?>

<style>
.nv-article-body {
    color: #334155;
    font-size: 16px;
    line-height: 1.75;
}
.nv-article-body h2 {
    margin-top: 2rem;
    margin-bottom: 0.75rem;
    font-family: var(--font-heading, "Figtree", sans-serif);
    font-size: 1.375rem;
    font-weight: 600;
    letter-spacing: -0.02em;
    color: #121111;
}
.nv-article-body p {
    margin-bottom: 1.15rem;
}
.nv-article-body ul,
.nv-article-body ol {
    margin: 0 0 1.25rem 1.25rem;
    display: grid;
    gap: 0.45rem;
}
.nv-article-body ul { list-style-type: disc; }
.nv-article-body ol { list-style-type: decimal; }
.nv-article-body strong { color: #081F5C; font-weight: 600; }
.nv-article-body .callout {
    margin: 1.5rem 0;
    border-radius: 16px;
    border: 1px solid rgba(37, 99, 255, 0.22);
    background: #EEF4FF;
    padding: 14px 18px;
    font-size: 0.9375rem;
    color: #081F5C;
}
</style>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <?php if ($notFound): ?>
            <section class="mx-auto max-w-[760px] px-6 pt-36 pb-20 text-center">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-600">
                    Article not found
                </span>
                <h1 class="mt-4 font-heading text-3xl font-semibold text-dark sm:text-4xl">
                    We couldn't find that article
                </h1>
                <p class="mt-3 text-sm text-soft sm:text-base">
                    It may have moved or been renamed. Browse all NESVRA guides and stories on the blog.
                </p>
                <div class="mt-7">
                    <a href="blog" class="btn-primary px-6 py-2.5 text-sm">Back to Blog</a>
                </div>
            </section>
        <?php elseif ($post): ?>
            <!-- Editorial Header -->
            <section class="relative w-full bg-white pt-32 pb-8 sm:pt-36">
                <div class="mx-auto max-w-[860px] px-6 sm:px-10">
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-soft">
                        <a href="./" class="transition hover:text-dark">Home</a>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <a href="blog" class="transition hover:text-dark">Blog</a>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <a href="blog?cat=<?= urlencode((string) $post['category']) ?>" class="text-royal transition hover:text-electric">
                            <?= $e((string) $post['category']) ?>
                        </a>
                    </nav>

                    <div class="mt-5 flex flex-wrap items-center gap-2.5 text-xs font-semibold">
                        <span class="rounded-full bg-[#EEF4FF] px-3 py-1 text-royal">
                            <?= $e((string) $post['category']) ?>
                        </span>
                        <span class="text-soft"><?= $e((string) $post['date']) ?></span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-soft"><?= $e((string) $post['read']) ?></span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-soft"><?= $e((string) $post['author']) ?></span>
                    </div>

                    <h1 class="mt-4 font-heading text-3xl font-semibold leading-[1.1] tracking-[-0.03em] text-dark sm:text-5xl">
                        <?= $e((string) $post['title']) ?>
                    </h1>

                    <p class="mt-4 text-base leading-relaxed text-soft sm:text-lg">
                        <?= $e((string) $post['excerpt']) ?>
                    </p>
                </div>
            </section>

            <!-- Hero Cover Image -->
            <section class="mx-auto max-w-[960px] px-6 sm:px-10">
                <div class="overflow-hidden rounded-[28px] bg-[#F5F6F9] shadow-[0_24px_60px_-24px_rgba(8,31,92,0.18)]">
                    <img
                        src="<?= $e((string) $post['image']) ?>"
                        alt="<?= $e((string) $post['alt']) ?>"
                        class="h-[260px] w-full object-cover object-center sm:h-[420px]"
                    >
                </div>
            </section>

            <!-- Article Content + Sidebar Actions -->
            <section class="mx-auto max-w-[860px] px-6 py-12 sm:px-10 sm:py-16">
                <article class="nv-article-body">
                    <?= $post['body'] ?>
                </article>

                <?php if (!empty($post['faqs'])): ?>
                    <div class="mt-12 rounded-[24px] border border-slate-200/80 bg-[#F8FAFC] p-6 sm:p-8">
                        <h2 class="font-heading text-xl font-semibold tracking-[-0.02em] text-dark">
                            Frequently asked questions
                        </h2>
                        <div class="mt-4 divide-y divide-slate-200/80">
                            <?php foreach ($post['faqs'] as $faq): ?>
                                <details class="group py-3.5" open>
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-semibold text-dark">
                                        <span><?= $e((string) ($faq[0] ?? '')) ?></span>
                                        <i class="ri-arrow-down-s-line text-base text-soft transition-transform group-open:rotate-180"></i>
                                    </summary>
                                    <p class="mt-2 text-sm leading-relaxed text-soft">
                                        <?= $e((string) ($faq[1] ?? '')) ?>
                                    </p>
                                </details>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($post['products'])): ?>
                    <div class="mt-10 flex flex-wrap items-center justify-between gap-4 rounded-[24px] border border-slate-200/80 bg-white p-6 shadow-[0_10px_28px_-16px_rgba(8,31,92,0.12)]">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-soft">Ready to get started?</p>
                            <p class="mt-0.5 font-heading text-base font-semibold text-dark">Explore related NESVRA services</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($post['products'] as $pHref => $pLabel): ?>
                                <a href="<?= $e((string) $pHref) ?>" class="rounded-full bg-[#EEF4FF] px-4 py-2 text-xs font-semibold text-royal transition hover:bg-royal hover:text-white">
                                    <?= $e((string) $pLabel) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Related Articles -->
            <?php if (!empty($relatedPosts)): ?>
                <section class="border-t border-slate-200/80 bg-[#F9FAFC] py-16 sm:py-20">
                    <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="font-heading text-2xl font-semibold tracking-[-0.02em] text-dark sm:text-3xl">
                                Keep reading
                            </h2>
                            <a href="blog" class="text-sm font-semibold text-royal transition hover:text-brand-orange">
                                All articles &rarr;
                            </a>
                        </div>

                        <div class="mt-8 grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">
                            <?php foreach ($relatedPosts as $index => $article): ?>
                                <?php require __DIR__ . '/partials/blog-card.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <script type="application/ld+json">
            <?= json_encode([
                '@context'      => 'https://schema.org',
                '@type'         => 'Article',
                'headline'      => $post['title'],
                'description'   => $post['meta'],
                'datePublished' => $post['date_iso'],
                'author'        => ['@type' => 'Organization', 'name' => $post['author']],
                'publisher'     => ['@type' => 'Organization', 'name' => 'NESVRA Global'],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
            </script>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
