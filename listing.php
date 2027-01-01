<?php
/* ?group=X : hub page for a section, one block per content type.
   ?type=X  : everything of one type. */
require __DIR__ . '/inc/bootstrap.php';

$type  = is_string($_GET['type'] ?? null) ? $_GET['type'] : '';
$group = is_string($_GET['group'] ?? null) ? $_GET['group'] : '';
if (isset($CONFIG['types'][$type])) {
    $group = $CONFIG['types'][$type]['group'] ?? '';
    $show  = [$type => $CONFIG['types'][$type]];
    $pageTitle = $CONFIG['types'][$type]['label'];
    $canonicalPath = '/' . url_list($type);
} elseif (isset($CONFIG['groups'][$group])) {
    $type  = '';
    $show  = live_types($group);
    $pageTitle = $CONFIG['groups'][$group]['label'];
    $canonicalPath = '/' . url_group($group);
} else {
    include __DIR__ . '/404.php';
    exit;
}

$blurb = $CONFIG['groups'][$group]['blurb'] ?? '';
$metaDescription = trim($pageTitle . ' from ' . $CONFIG['legal_name'] . '. ' . $blurb);
$navGroup = $group;
$tabs = live_types($group);
if ($type && !$cms->getItems($type)) $robots = 'noindex, follow';
include __DIR__ . '/inc/header.php';
?>
<div class="wrap page">
  <header class="page-head">
    <h1><?= e($pageTitle) ?></h1>
    <?php if (!$type && $blurb): ?><p class="lede"><?= e($blurb) ?></p><?php endif; ?>
    <?php if (count($tabs) > 1): ?>
    <nav class="tabs" aria-label="<?= e($CONFIG['groups'][$group]['label']) ?>">
      <a href="/<?= e(url_group($group)) ?>"<?= $type ? '' : ' aria-current="page"' ?>>All</a>
      <?php foreach ($tabs as $t => $cfg): ?>
      <a href="/<?= e(url_list($t)) ?>"<?= $type === $t ? ' aria-current="page"' : '' ?>><?= e($cfg['label']) ?></a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>
  </header>
  <?php foreach ($show as $t => $cfg): $list = $cms->getItems($t); ?>
  <section class="block">
    <?php if (!$type && count($show) > 1): ?><h2><?= e($cfg['label']) ?></h2><?php elseif ($cfg['layout'] !== 'mixed'): ?><h2 class="sr-only">All <?= e(strtolower($cfg['label'])) ?></h2><?php endif; ?>
    <?php if ($list): render_items($list, $cfg['layout']); else: ?><p>Nothing published here yet.</p><?php endif; ?>
  </section>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
