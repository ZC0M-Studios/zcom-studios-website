<?php
/* ZCMS 404 — works standalone (Apache ErrorDocument 404 /404.php) and as an
   include from item.php / listing.php when a slug or type doesn't resolve. */
if (!isset($cms)) require __DIR__ . '/inc/bootstrap.php';

http_response_code(404);
$pageTitle = 'Signal Lost — 404';
$metaDescription = 'The requested transmission could not be found.';
$robots = 'noindex, follow';
include __DIR__ . '/inc/header.php';

$recent = $cms->getItems('blog');
$recent = array_slice($recent, 0, 4);
?>
<header class="zl-page-head">
    <p class="zl-eyebrow">Error.Channel — <em>CODE 404</em></p>
    <h1 class="zl-page-title">SIGNAL.LOST</h1>
</header>

<p class="lede">The transmission you requested does not exist on this frequency.
It may have been moved, decommissioned, or never broadcast at all.</p>

<div class="actions">
    <a class="btn-scifi btn-scifi-primary" href="/index.php">RETURN TO BASE</a>
    <a class="btn-scifi" href="/search.php">RUN QUERY</a>
</div>

<?php if ($recent): ?>
<section class="zl-section">
    <header class="zl-mark">
        <h2 class="zl-mark-title">Recent.Transmissions</h2>
        <span class="zl-mark-rule" aria-hidden="true"></span>
        <a class="zl-mark-link" href="/<?= e(url_list('blog')) ?>">ALL ENTRIES &rarr;</a>
    </header>
    <div class="zl-minis">
        <?php foreach ($recent as $item) include __DIR__ . '/inc/mini-card.php'; ?>
    </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
