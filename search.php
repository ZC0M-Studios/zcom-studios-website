<?php
/* ZCMS search — dual-mode, plus tag browsing (merged in from the retired
   tag.php).
   ?format=json : curated public search index (type, label, slug, title, date,
                  tags, excerpt, url) built from getItems(), which excludes
                  drafts. NEVER expose cache/index.json — it contains drafts
                  and server filesystem paths.
   ?tag=X       : server-rendered, like the old tag hub pages — real curated
                  content, so it stays crawlable (index,follow).
   otherwise    : the search page; js/search.js fetches the JSON and scores
                  matches client-side. A server-rendered tag cloud sits below
                  it so tag browsing works without JavaScript. */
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

$tag = trim($_GET['tag'] ?? '');

if ($tag !== '') {
    $tagItems = $cms->getByTag($tag);
    $pageTitle = "Tagged: {$tag}";
    $metaDescription = $pageTitle . ' — ' . $CONFIG['site_name'];
    // real curated content, same as the old per-tag hub pages — stays indexable
} else {
    $allTags = $cms->getAllTags();
    $pageTitle = 'Search';
    $metaDescription = 'Search every channel — blog posts, tutorials, prompts, themes, utilities, and portfolio projects — or browse everything by tag.';
    if (($_GET['q'] ?? '') !== '') $robots = 'noindex, follow'; // ad-hoc query view, not curated content
}

$footerScripts = ['/js/search.js?v=1'];
include __DIR__ . '/inc/header.php';
?>
<header class="zl-page-head">
    <?php if ($tag !== ''): ?>
        <p class="zl-eyebrow">Tag.Registry — <em><?= sprintf('%02d', count($tagItems)) ?> ENTRIES</em></p>
        <h1 class="zl-page-title">#<?= e(strtoupper($tag)) ?></h1>
    <?php else: ?>
        <p class="zl-eyebrow">Query.Interface — <em>ALL CHANNELS</em></p>
        <h1 class="zl-page-title">SEARCH</h1>
    <?php endif; ?>
</header>

<?php if ($tag !== ''): ?>
    <a class="zl-chip" href="/search.php">&larr; ALL TAGS</a>
<?php endif; ?>

<label for="zl-search-input" class="sr-only">Search the site</label>
<input id="zl-search-input" class="zl-search-box" type="search"
       placeholder="&gt; enter query…" autocomplete="off"<?= $tag === '' ? ' autofocus' : '' ?>>
<p class="zl-search-hint">TIP: PRESS "/" ANYWHERE ON THE SITE TO SEARCH. MATCHES TITLES, TAGS, AND EXCERPTS.</p>

<noscript><p class="lede">Type-ahead search requires JavaScript.</p></noscript>

<p class="zl-search-hint" id="zl-search-status" role="status" aria-live="polite"></p>
<ol class="zl-sr" id="zl-search-results"></ol>

<?php if ($tag !== ''): ?>
    <?php
    /* Mixed result set: writing renders as log entries, visual/tool items as tiles. */
    $writing = array_filter($tagItems, fn($i) => $i['kind'] === 'markdown');
    $folders = array_filter($tagItems, fn($i) => $i['kind'] === 'folder');
    ?>
    <?php if ($writing): ?>
        <ol class="zl-log">
            <?php foreach ($writing as $item) include __DIR__ . '/inc/log-entry.php'; ?>
        </ol>
    <?php endif; ?>
    <?php if ($folders): ?>
        <div class="zl-mosaic" style="margin-top: <?= $writing ? '2.5rem' : '0' ?>;">
            <?php foreach (array_values($folders) as $item) include __DIR__ . '/inc/tile.php'; ?>
        </div>
    <?php endif; ?>
    <?php if (!$tagItems): ?><p class="zl-eyebrow">Nothing carries this tag.</p><?php endif; ?>
<?php else: ?>
    <section class="zl-section">
        <header class="zl-mark">
            <h2 class="zl-mark-title">Browse.By.Tag</h2>
            <span class="zl-mark-rule" aria-hidden="true"></span>
            <span class="zl-mark-link"><?= sprintf('%02d', count($allTags)) ?> TAGS</span>
        </header>
        <div class="zl-cloud">
            <?php foreach ($allTags as $t => $count): ?>
                <a class="zl-tag" href="/<?= e(url_tag($t)) ?>"><?= e($t) ?><span class="count"><?= $count ?></span></a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/inc/footer.php'; ?>
