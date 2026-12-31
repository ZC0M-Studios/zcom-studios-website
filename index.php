<?php
require __DIR__ . '/inc/bootstrap.php';
$pageTitle = $CONFIG['site_name'] . ': free web tools, sci-fi UI themes and game dev tutorials';
$metaDescription = $CONFIG['description'];
$canonicalPath = '/';
$bodyClass = 'home';
$structuredData = [[
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => $CONFIG['site_name'],
    'url' => rtrim($CONFIG['site_url'], '/') . '/',
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => rtrim($CONFIG['site_url'], '/') . '/search.php?q={search_term_string}',
        'query-input' => 'required name=search_term_string',
    ],
]];

/* Projects flagged "featured": <order> in their metadata fill the opening strip
   (up to five); newer projects fill any remaining places. */
$projects = group_items('projects');
$strip = array_filter($projects, fn($i) => item_file($i, 'thumbnail'));
usort($strip, fn($a, $b) => ($a['meta']['featured'] ?? 99) <=> ($b['meta']['featured'] ?? 99));
$strip = array_slice($strip, 0, 5);
$stripSlugs = array_column($strip, 'slug');
$moreProjects = array_slice(array_filter($projects, fn($i) => !in_array($i['slug'], $stripSlugs, true)), 0, 6);

$tools     = $cms->getItems('utilities');
$downloads = $cms->getItems('downloads');
$content   = array_slice(group_items('content'), 0, 5);
include __DIR__ . '/inc/header.php';
?>
<section class="hero">
  <div class="wrap hero-top">
    <h1>Everything ZCOM Studios makes, in one place.</h1>
    <div class="hero-find">
      <p>Free web tools, sci-fi interface themes and game development tutorials.</p>
      <?php $finderLimit = 6; include __DIR__ . '/inc/finder.php'; ?>
    </div>
  </div>
  <?php if ($strip): ?>
  <ul class="strip" aria-label="Featured projects">
    <?php foreach ($strip as $item): ?>
    <li><a href="/<?= e(url_item($item)) ?>">
      <img src="<?= e(item_file($item, 'thumbnail')) ?>" alt="" width="1120" height="700">
      <span><?= e($item['title']) ?></span>
    </a></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
</section>

<?php if ($tools): ?>
<section class="band">
  <div class="wrap">
    <header class="band-head">
      <h2><?= count($tools) ?> web tools that keep your data in your browser</h2>
      <a href="/<?= e(url_group('apps')) ?>">See all apps</a>
    </header>
    <?php render_items($tools, 'tools'); ?>
  </div>
</section>
<?php endif; ?>

<?php if ($downloads): ?>
<section class="band band-dark">
  <div class="wrap">
    <header class="band-head"><h2>Desktop apps</h2><a href="/<?= e(url_list('downloads')) ?>">See downloads</a></header>
    <?php render_items($downloads, 'downloads'); ?>
  </div>
</section>
<?php endif; ?>

<?php if ($moreProjects): ?>
<section class="band">
  <div class="wrap">
    <header class="band-head">
      <h2>Interface themes with live demos</h2>
      <a href="/<?= e(url_group('projects')) ?>">See all <?= count($projects) ?> projects</a>
    </header>
    <?php render_items($moreProjects, 'screens'); ?>
  </div>
</section>
<?php endif; ?>

<?php if ($content): ?>
<section class="band band-rule">
  <div class="wrap">
    <header class="band-head"><h2>Notes from building it</h2><a href="/<?= e(url_group('content')) ?>">Read everything</a></header>
    <?php render_items($content, 'posts'); ?>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
