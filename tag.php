<?php
require __DIR__ . '/inc/bootstrap.php';

$tag = trim($_GET['tag'] ?? '');
$pageTitle = $tag !== '' ? "Tagged: {$tag}" : 'All tags';
$metaDescription = $pageTitle . ' — ' . $CONFIG['site_name'];
include __DIR__ . '/inc/header.php';
?>
<?php if ($tag === ''): ?>
    <?php $tags = $cms->getAllTags(); ?>
    <header class="zl-page-head">
        <p class="zl-eyebrow">Tag.Registry — <em><?= sprintf('%02d', count($tags)) ?> TAGS</em></p>
        <h1 class="zl-page-title">ALL TAGS</h1>
    </header>
    <div class="zl-cloud">
        <?php foreach ($tags as $t => $count): ?>
            <a class="zl-tag" href="/<?= e(url_tag($t)) ?>"><?= e($t) ?><span class="count"><?= $count ?></span></a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <?php $items = $cms->getByTag($tag); ?>
    <header class="zl-page-head">
        <p class="zl-eyebrow">Tag.Registry — <em><?= sprintf('%02d', count($items)) ?> ENTRIES</em></p>
        <h1 class="zl-page-title">#<?= e(strtoupper($tag)) ?></h1>
    </header>
    <?php
    /* Mixed result set: writing renders as log entries, visual/tool items as tiles. */
    $writing = array_filter($items, fn($i) => $i['kind'] === 'markdown');
    $folders = array_filter($items, fn($i) => $i['kind'] === 'folder');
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
    <?php if (!$items): ?><p class="zl-eyebrow">Nothing carries this tag.</p><?php endif; ?>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
