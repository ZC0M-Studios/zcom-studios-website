<?php
/* ZCMS sitemap — generated per request from the content index (drafts are
   excluded automatically by getItems). Referenced from /robots.txt. */
require __DIR__ . '/inc/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');

$base = rtrim($CONFIG['site_url'] ?: 'https://zcomstudios.com', '/');

$urls = [];
$add = function (string $loc, ?string $lastmod = null) use (&$urls) {
    $urls[] = ['loc' => $loc, 'lastmod' => $lastmod];
};

$add($base . '/');
$add($base . '/about.php');
$add($base . '/testimonials.php');
foreach ($CONFIG['types'] as $type => $cfg) {
    $add($base . '/' . url_list($type));
    foreach ($cms->getItems($type) as $item) {
        $add($base . '/' . url_item($item), date('c', filemtime($item['path'])));
    }
}
$add($base . '/tag.php');
foreach (array_keys($cms->getAllTags()) as $tag) {
    $add($base . '/' . url_tag($tag));
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $u): ?>
  <url>
    <loc><?= e($u['loc']) ?></loc>
<?php if ($u['lastmod']): ?>
    <lastmod><?= e($u['lastmod']) ?></lastmod>
<?php endif; ?>
  </url>
<?php endforeach; ?>
</urlset>
