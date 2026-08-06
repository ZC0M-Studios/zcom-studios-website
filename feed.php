<?php
/* ZCMS feed — RSS 2.0, one combined writing feed (blog + tutorials + prompts),
   newest first, top 20. Mirrors the Transmission.Log merge on the homepage. */
require __DIR__ . '/inc/bootstrap.php';
header('Content-Type: application/rss+xml; charset=utf-8');

$base = rtrim($CONFIG['site_url'] ?: 'https://zcomstudios.com', '/');

$items = [];
foreach (['blog', 'tutorials', 'prompts'] as $t) {
    $items = array_merge($items, $cms->getItems($t));
}
usort($items, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
$items = array_slice($items, 0, 20);

$x = fn(?string $s) => htmlspecialchars($s ?? '', ENT_QUOTES | ENT_XML1, 'UTF-8');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
  <title><?= $x($CONFIG['site_name']) ?> — Writing</title>
  <link><?= $x($base . '/') ?></link>
  <description>Blog posts, tutorials, and AI prompts from ZCOM Studios.</description>
  <language>en</language>
  <lastBuildDate><?= $x(date('r', $items ? strtotime($items[0]['date']) : time())) ?></lastBuildDate>
  <atom:link href="<?= $x($base . '/feed.php') ?>" rel="self" type="application/rss+xml"/>
<?php foreach ($items as $item): $link = $base . '/' . url_item($item); ?>
  <item>
    <title><?= $x($item['title']) ?></title>
    <link><?= $x($link) ?></link>
    <guid isPermaLink="true"><?= $x($link) ?></guid>
    <pubDate><?= $x(date('r', strtotime($item['date']))) ?></pubDate>
    <description><?= $x($item['excerpt']) ?></description>
<?php foreach ($item['tags'] as $t): ?>
    <category><?= $x($t) ?></category>
<?php endforeach; ?>
  </item>
<?php endforeach; ?>
</channel>
</rss>
