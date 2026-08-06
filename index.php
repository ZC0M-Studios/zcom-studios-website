<?php
require __DIR__ . '/inc/bootstrap.php';
$pageTitle = $CONFIG['site_name'];
$metaDescription = 'Software development, 3D design, and creative technology portfolio. Explore projects, articles, AI prompts, and developer tools.';
include __DIR__ . '/inc/header.php';

/* Split content by shape: writing feeds the transmission log, visual work
   feeds the mosaic, utilities feed the toolbelt. */
$writing = [];
foreach (['blog', 'tutorials', 'prompts'] as $t) {
    $writing = array_merge($writing, $cms->getItems($t));
}
usort($writing, fn($a, $b) => strcmp($b['date'], $a['date']));
$writing = array_slice($writing, 0, 7);

/* 9 items fill the 4-col mosaic exactly: hero (2x2 = 4 cells) + 8 tiles = 3 rows */
$visual = array_merge($cms->getItems('themes'), $cms->getItems('portfolio'), $cms->getItems('clients'));
usort($visual, fn($a, $b) => strcmp($b['date'], $a['date']));
$visual = array_slice($visual, 0, 9);

$tools = $cms->getItems('utilities');

$counts = [];
foreach ($CONFIG['types'] as $t => $_) $counts[$t] = count($cms->getItems($t));
?>
<section class="hero text-center">
    <img id="logo_header" src="/img/logo/logo_zcom-studios_1.png" width="200" alt="Zcom Studios Logo">
    <h1 id="title-1" class="text-glow">ZCOM</h1>
    <h1 id="title-2">STUDIOS</h1>
    <div style="margin-top: 16px;">
        <span id="tag-1" class="cyber-badge" style="margin: 4px;">Software/Web Developer</span>
        <span id="tag-2" class="cyber-badge" style="margin: 4px;">3D Model/Graphic Designer</span>
        <span id="tag-3" class="cyber-badge cyan" style="margin: 4px;">Video Game Enthusiast</span>
        <span id="tag-4" class="cyber-badge" style="margin: 4px;">Lifelong Nerd/ Learner</span>
    </div>
    <nav class="zl-index" aria-label="Content channels">
        <?php foreach ($CONFIG['types'] as $t => $cfg): ?>
            <a class="zl-index-link" href="/<?= e(url_list($t)) ?>"><?= e(strtoupper($t)) ?><span class="zl-index-count"><?= sprintf('%02d', $counts[$t]) ?></span></a>
        <?php endforeach; ?>
    </nav>
</section>

<section class="zl-section">
    <header class="zl-mark">
        <h2 class="zl-mark-title">Transmission.Log</h2>
        <span class="zl-mark-rule" aria-hidden="true"></span>
        <a class="zl-mark-link" href="/<?= e(url_list('blog')) ?>">ALL ENTRIES &rarr;</a>
    </header>
    <ol class="zl-log">
        <?php foreach ($writing as $i => $item):
            $featured = ($i === 0);
            include __DIR__ . '/inc/log-entry.php';
        endforeach; $featured = false; ?>
    </ol>
</section>

<?php if ($visual): ?>
<section class="zl-section">
    <header class="zl-mark">
        <h2 class="zl-mark-title">Visual.Systems</h2>
        <span class="zl-mark-rule" aria-hidden="true"></span>
        <a class="zl-mark-link" href="/<?= e(url_list('themes')) ?>">ALL THEMES &rarr;</a>
    </header>
    <div class="zl-mosaic">
        <?php foreach ($visual as $i => $item):
            $hero = ($i === 0);
            include __DIR__ . '/inc/tile.php';
        endforeach; $hero = false; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($tools): ?>
<section class="zl-section">
    <header class="zl-mark">
        <h2 class="zl-mark-title">Toolbelt</h2>
        <span class="zl-mark-rule" aria-hidden="true"></span>
        <a class="zl-mark-link" href="/<?= e(url_list('utilities')) ?>">ALL UTILITIES &rarr;</a>
    </header>
    <div class="zl-tools">
        <?php foreach ($tools as $item) include __DIR__ . '/inc/tool-row.php'; ?>
    </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
