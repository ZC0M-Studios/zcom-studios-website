<?php
require __DIR__ . '/inc/bootstrap.php';

$type = $_GET['type'] ?? '';
if (!isset($CONFIG['types'][$type])) { include __DIR__ . '/404.php'; exit; }

$pageTitle = $CONFIG['types'][$type]['label'];
$metaDescription = $pageTitle . ' — ' . $CONFIG['site_name'];
include __DIR__ . '/inc/header.php';

$items = $cms->getItems($type);
$kind  = $CONFIG['types'][$type]['kind'];
?>
<?php $crumbs = [['Home', '/index.php'], [$pageTitle, null]];
include __DIR__ . '/inc/breadcrumbs.php'; ?>
<header class="zl-page-head">
    <p class="zl-eyebrow">Channel.Index — <em><?= sprintf('%02d', count($items)) ?> ENTRIES</em></p>
    <h1 class="zl-page-title"><?= e(strtoupper($pageTitle)) ?></h1>
</header>

<?php if (!$items): ?>
    <p class="zl-eyebrow">No entries on this channel yet.</p>

<?php elseif ($kind === 'markdown'): /* writing → transmission log */ ?>
    <ol class="zl-log">
        <?php $showChip = false;
        foreach ($items as $item) include __DIR__ . '/inc/log-entry.php';
        $showChip = true; ?>
    </ol>

<?php elseif (($CONFIG['types'][$type]['layout'] ?? '') === 'rows'): /* tools / downloads → rows */ ?>
    <div class="zl-tools">
        <?php $rowPartial = $type === 'downloads' ? '/inc/download-row.php' : '/inc/tool-row.php';
        foreach ($items as $item) include __DIR__ . $rowPartial; ?>
    </div>

<?php else: /* themes / portfolio → visual mosaic */ ?>
    <div class="zl-mosaic">
        <?php $showKind = false;
        foreach ($items as $i => $item):
            $hero = ($i === 0);
            include __DIR__ . '/inc/tile.php';
        endforeach; $hero = false; $showKind = true; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
