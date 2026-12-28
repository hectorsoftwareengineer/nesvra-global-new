<?php

declare(strict_types=1);

/**
 * API-Ready Blog JSON Endpoint (app/blog-api.php)
 *
 * - GET /blog-api?slug=<slug>           -> Single article + related posts
 * - GET /blog-api?cat=<cat>&q=<query>  -> Filtered article list + categories
 */

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

require_once __DIR__ . '/data/blog.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
if ($slug !== '') {
    $post = nv_blog_post($slug);
    if (!$post) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Article not found'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    $related = array_map(static function (array $r): array {
        unset($r['body'], $r['faqs']);
        return $r;
    }, nv_blog_related($post, 3));

    echo json_encode([
        'ok'      => true,
        'post'    => $post,
        'related' => $related,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$cat = isset($_GET['cat']) ? (string) $_GET['cat'] : null;
$q   = isset($_GET['q']) ? (string) $_GET['q'] : null;
$list = array_map(static function (array $p): array {
    unset($p['body'], $p['faqs']);
    return $p;
}, nv_blog_posts($cat, $q));

echo json_encode([
    'ok'         => true,
    'count'      => count($list),
    'categories' => nv_blog_categories(),
    'posts'      => $list,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
