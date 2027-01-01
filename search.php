<?php
/* ?format=json : public search index built from getItems(), which excludes
                  drafts. Never expose cache/index.json: it holds drafts and
                  server paths.
   ?tag=X       : everything carrying a tag (crawlable).
   ?q=X         : results, rendered on the server; js/site.js makes them live. */
require __DIR__ . '/inc/bootstrap.php';

if (($_GET['format'] ?? '') === 'json') {
    $out = [];
    foreach ($CONFIG['types'] as $type => $cfg) {
        foreach ($cms->getItems($type) as $item) {
            $out[] = [
                'type'    => $type,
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
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) { http_response_code(304); exit; }
    echo $payload;
    exit;
}

$tag = is_string($_GET['tag'] ?? null) ? trim($_GET['tag']) : '';
$q   = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$navGroup = 'search';
if ($tag !== '') {
    $results = $cms->getByTag($tag);
    $pageTitle = 'Tagged ' . $tag;
    $metaDescription = 'Tools, projects and articles tagged ' . $tag . ' from ' . $CONFIG['legal_name'] . '.';
    $canonicalPath = '/' . url_tag($tag);
    if (!$results) $robots = 'noindex, follow';
} else {
    $results = array_slice(search_items($q), 0, 30);
    $pageTitle = 'Search';
    $metaDescription = 'Search every tool, theme, download, article and prompt from ' . $CONFIG['legal_name'] . '.';
    if ($q !== '') $robots = 'noindex, follow';
}
include __DIR__ . '/inc/header.php';
?>
<div class="wrap page">
  <header class="page-head">
    <h1><?= e($pageTitle) ?></h1>
    <?php if ($tag !== ''): ?><p><a href="/search.php">Browse all tags</a></p>
    <?php else: $finderLimit = 30; $finderValue = $q; include __DIR__ . '/inc/finder.php'; endif; ?>
  </header>
  <div<?= $tag === '' ? ' data-finder-results' : '' ?>>
    <?php if ($results): render_items($results, 'mixed');
    elseif ($tag !== ''): ?><p>Nothing carries this tag.</p>
    <?php elseif ($q !== ''): ?><p>No matches for "<?= e($q) ?>". Try a shorter word, or browse the tags below.</p><?php endif; ?>
  </div>
  <?php if ($tag === ''): ?>
  <section class="block">
    <h2>Browse by tag</h2>
    <ul class="tags">
      <?php foreach ($cms->getAllTags() as $t => $n): ?>
      <li><a href="/<?= e(url_tag((string) $t)) ?>"><?= e((string) $t) ?> <span class="note"><?= (int) $n ?></span></a></li>
      <?php endforeach; ?>
    </ul>
  </section>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
