<?php
require __DIR__ . '/inc/bootstrap.php';

$type = is_string($_GET['type'] ?? null) ? $_GET['type'] : '';
$slug = is_string($_GET['slug'] ?? null) ? $_GET['slug'] : '';
$item = isset($CONFIG['types'][$type]) ? $cms->getItem($type, $slug) : null;
if (!$item) { include __DIR__ . '/404.php'; exit; }

$cfg       = $CONFIG['types'][$type];
$isPost    = $item['kind'] === 'markdown';
$m         = $item['meta'];
$navGroup  = $cfg['group'] ?? '';
$pageTitle = $item['title'];
$metaDescription = $item['excerpt'];
$canonicalPath   = '/' . url_item($item);
if (!empty($item['draft'])) $robots = 'noindex, nofollow'; // unlisted preview link

/* Real pictures only: SVG placeholders are not shown or shared. */
$image = $isPost ? item_image($item) : item_file($item, 'thumbnail');
if ($image && strtolower(pathinfo($image, PATHINFO_EXTENSION)) === 'svg') $image = null;
if ($image) $pageImage = $image;

$base = rtrim($CONFIG['site_url'], '/');
$structuredData = [];
if ($isPost) {
    require_once __DIR__ . '/engine/Outline.php';
    [$html, $headings] = Outline::process($cms->renderBody($item));
    $toc  = array_values(array_filter($headings, fn($h) => $h['level'] === 2));
    $mins = max(1, (int) ceil(str_word_count(strip_tags($html)) / 220));
    $pageType     = 'article';
    $publishDate  = $item['date'];
    $modifiedDate = date('c', filemtime($item['path']));
    $structuredData[] = [
        '@context' => 'https://schema.org',
        '@type' => $type === 'blog' ? 'BlogPosting' : 'Article',
        'headline' => $item['title'],
        'description' => $item['excerpt'],
        'datePublished' => $publishDate,
        'dateModified' => $modifiedDate,
        'mainEntityOfPage' => $base . $canonicalPath,
        'image' => $base . ($image ?? '/img/og-default.jpg'),
        'author' => ['@type' => 'Organization', 'name' => $CONFIG['site_name']],
        'publisher' => ['@type' => 'Organization', 'name' => $CONFIG['site_name']],
    ];
}
$structuredData[] = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $base . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $cfg['label'], 'item' => $base . '/' . url_list($type)],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $item['title']],
    ],
];
include __DIR__ . '/inc/header.php';
?>
<article class="wrap page">
  <?php $crumbs = [['Home', '/'], [$cfg['label'], '/' . url_list($type)], [$item['title'], null]];
  include __DIR__ . '/inc/breadcrumbs.php'; ?>

  <?php if ($isPost): ?>
  <header class="page-head">
    <h1 class="long"><?= e($item['title']) ?></h1>
    <p class="note"><time datetime="<?= e($item['date']) ?>"><?= e(nice_date($item['date'])) ?></time>, <?= $mins ?> minute read</p>
  </header>
  <?php if ($image): ?><img class="banner" src="<?= e($image) ?>" alt=""><?php endif; ?>
  <div class="reading">
    <?php if (count($toc) >= 3): ?>
    <nav class="toc" aria-label="On this page">
      <p>On this page</p>
      <ol><?php foreach ($toc as $h): ?><li><a href="#<?= e($h['id']) ?>"><?= e(html_entity_decode($h['text'], ENT_QUOTES, 'UTF-8')) ?></a></li><?php endforeach; ?></ol>
    </nav>
    <?php endif; ?>
    <div class="prose"><?= $html ?></div>
  </div>

  <?php else:
    /* The main button links to a file inside the item folder and only renders
       when that file exists, so an unreleased app shows its status instead. */
    $entry      = item_file($item, 'entry');
    $isDownload = $cfg['layout'] === 'downloads';
    $isTool     = $cfg['layout'] === 'tools';
    $label      = $isDownload ? 'Download' : ($isTool ? 'Open the tool' : ($type === 'clients' ? 'Open the site' : 'Open the live demo'));
    $specs = array_filter([
        'Price'        => $m['price']        ?? '',
        'Category'     => ucfirst(strtolower($m['category'] ?? '')),
        'Version'      => $m['version']      ?? '',
        'Platform'     => $m['platform']     ?? '',
        'Requirements' => $m['requirements'] ?? '',
        'Size'         => $m['size']         ?? '',
        'License'      => $m['license']      ?? '',
        'Published'    => nice_date($item['date']),
    ], fn($v) => is_scalar($v) && (string) $v !== '');
  ?>
  <header class="page-head">
    <h1><?= e($item['title']) ?></h1>
    <p class="lede"><?= e($item['excerpt']) ?></p>
    <div class="actions">
      <?php if ($entry): ?><a class="btn" href="<?= e($entry) ?>"<?= $isDownload ? ' download' : '' ?>><?= $label ?></a>
      <?php elseif ($isDownload): ?><span class="status"><?= e(ucfirst(strtolower($m['status'] ?? 'Not yet available'))) ?></span><?php endif; ?>
      <?php if (!empty($m['price'])): ?><a class="btn btn-line" href="mailto:<?= e($CONFIG['email']) ?>?subject=<?= e(rawurlencode('License: ' . $item['title'])) ?>">Email to license, <?= e($m['price']) ?></a><?php endif; ?>
      <?php foreach ((array) ($m['links'] ?? []) as $name => $href): ?><a class="btn btn-line" href="<?= e($href) ?>" rel="noopener"><?= e(ucfirst($name)) ?></a><?php endforeach; ?>
    </div>
  </header>
  <?php if ($image): ?>
  <?php if ($entry): ?><a class="banner-link" href="<?= e($entry) ?>"><img class="banner" src="<?= e($image) ?>" alt="Screenshot of <?= e($item['title']) ?>, opens the live demo"></a>
  <?php else: ?><img class="banner" src="<?= e($image) ?>" alt="Screenshot of <?= e($item['title']) ?>"><?php endif; ?>
  <?php endif; ?>
  <div class="about">
    <dl class="specs"><?php foreach ($specs as $k => $v): ?><div><dt><?= $k ?></dt><dd><?= e((string) $v) ?></dd></div><?php endforeach; ?></dl>
    <?php if (!empty($m['body'])): ?><div class="prose"><?php foreach (preg_split('/\R{2,}/', $m['body']) as $p): ?><p><?= nl2br(e($p)) ?></p><?php endforeach; ?></div><?php endif; ?>
  </div>
  <?php endif; ?>

  <?php if ($item['tags']): ?>
  <ul class="tags tags-foot" aria-label="Tags">
    <?php foreach ($item['tags'] as $t): ?><li><a href="/<?= e(url_tag($t)) ?>"><?= e($t) ?></a></li><?php endforeach; ?>
  </ul>
  <?php endif; ?>
</article>
<?php $related = $cms->getRelated($item); if ($related): ?>
<section class="wrap block related"><h2>Related</h2><?php render_items($related, 'mixed'); ?></section>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
