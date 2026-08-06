<?php
/* ZCMS search — dual-mode.
   ?format=json : curated public search index (type, label, slug, title, date,
                  tags, excerpt, url) built from getItems(), which excludes
                  drafts. NEVER expose cache/index.json — it contains drafts
                  and server filesystem paths.
   otherwise    : the search page; js/search.js fetches the JSON and scores
                  matches client-side. */
require __DIR__ . '/inc/bootstrap.php';

if (($_GET['format'] ?? '') === 'json') {
    $out = [];
    foreach ($CONFIG['types'] as $type => $cfg) {
        foreach ($cms->getItems($type) as $item) {
            $out[] = [
                'type'    => $item['type'],
                'label'   => $cfg['label'],
                'slug'    => $item['slug'],
                'title'   => $item['title'],
                'date'    => $item['date'],
                'tags'    => $item['tags'],
                'excerpt' => $item['excerpt'],
                'url'     => '/' . url_item($item),
            ];
        }
    }
    $payload = json_encode($out, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $etag = '"' . md5($payload) . '"';
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: max-age=300');
    header('ETag: ' . $etag);
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
        http_response_code(304);
        exit;
    }
    echo $payload;
    exit;
}

$pageTitle = 'Search';
$metaDescription = 'Search every channel — blog posts, tutorials, prompts, themes, utilities, and portfolio projects.';
$robots = 'noindex, follow';
$footerScripts = ['/js/search.js?v=1'];
include __DIR__ . '/inc/header.php';
?>
<header class="zl-page-head">
    <p class="zl-eyebrow">Query.Interface — <em>ALL CHANNELS</em></p>
    <h1 class="zl-page-title">SEARCH</h1>
</header>

<label for="zl-search-input" class="sr-only">Search the site</label>
<input id="zl-search-input" class="zl-search-box" type="search"
       placeholder="&gt; enter query…" autocomplete="off" autofocus>
<p class="zl-search-hint">TIP: PRESS "/" ANYWHERE ON THE SITE TO SEARCH. MATCHES TITLES, TAGS, AND EXCERPTS.</p>

<noscript><p class="lede">Search requires JavaScript. Try browsing by
    <a href="/tag.php">tags</a> instead.</p></noscript>

<p class="zl-search-hint" id="zl-search-status" role="status" aria-live="polite"></p>
<ol class="zl-sr" id="zl-search-results"></ol>

<?php include __DIR__ . '/inc/footer.php'; ?>
