<?php
/* ZCMS testimonials — reads content/testimonials/testimonials.json (an array
   of review objects; see the file for the shape).
   Placeholder discipline: entries with "placeholder": true render with a
   visible SAMPLE badge; while EVERY entry is a placeholder the page is
   noindex'd and no review structured data is emitted. Real entries (flag
   removed) automatically flip the page to indexable + Review/AggregateRating
   JSON-LD. Never presents sample content as genuine feedback. */
require __DIR__ . '/inc/bootstrap.php';

/* TEMPORARILY DISABLED — flip to true to bring the page back. Everything
   below is left intact so re-enabling is a one-line change. */
$ENABLED = false;
if (!$ENABLED) { include __DIR__ . '/404.php'; exit; }

$raw = @file_get_contents($CONFIG['content_dir'] . '/testimonials/testimonials.json');
$reviews = is_string($raw) ? json_decode($raw, true) : null;
if (!is_array($reviews)) $reviews = [];

usort($reviews, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));

$real = array_values(array_filter($reviews, fn($r) => empty($r['placeholder'])));
$allSample = $reviews && !$real;

$ratings = array_map(fn($r) => max(1, min(5, (int) ($r['rating'] ?? 5))), $reviews);
$avg = $ratings ? round(array_sum($ratings) / count($ratings), 1) : 0;

$pageTitle = 'Testimonials';
$metaDescription = 'Client feedback on ZCOM Studios projects — websites, themes, and tools.';
if ($allSample || !$reviews) $robots = 'noindex, follow';

$base = rtrim($CONFIG['site_url'] ?: 'https://zcomstudios.com', '/');
if ($real) {
    $realRatings = array_map(fn($r) => max(1, min(5, (int) ($r['rating'] ?? 5))), $real);
    $structuredData = [[
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $CONFIG['site_name'],
        'url' => $base,
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => round(array_sum($realRatings) / count($realRatings), 1),
            'bestRating' => 5,
            'reviewCount' => count($real),
        ],
        'review' => array_map(fn($r) => [
            '@type' => 'Review',
            'author' => ['@type' => 'Person', 'name' => $r['author'] ?? 'Anonymous'],
            'reviewRating' => ['@type' => 'Rating', 'ratingValue' => max(1, min(5, (int) ($r['rating'] ?? 5))), 'bestRating' => 5],
            'reviewBody' => $r['quote'] ?? '',
            'datePublished' => $r['date'] ?? '',
        ], $real),
    ]];
}
include __DIR__ . '/inc/header.php';

function zl_stars(int $n): string {
    $n = max(1, min(5, $n));
    return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
}
?>
<?php $crumbs = [['Home', '/index.php'], ['Testimonials', null]];
include __DIR__ . '/inc/breadcrumbs.php'; ?>
<header class="zl-page-head">
    <p class="zl-eyebrow">Client.Feedback — <em><?= sprintf('%02d', count($reviews)) ?> ENTRIES</em></p>
    <h1 class="zl-page-title">TESTIMONIALS</h1>
</header>

<?php if ($allSample): ?>
    <p class="zl-sample-notice">/// SAMPLE CONTENT — these are placeholder entries showing the page layout.
    Real client feedback will replace them.</p>
<?php endif; ?>

<?php if (!$reviews): ?>
    <p class="zl-eyebrow">No feedback on this channel yet.</p>
<?php else: ?>

<div class="zl-agg" role="group" aria-label="Overall rating">
    <span class="zl-agg-score"><?= e(number_format($avg, 1)) ?></span>
    <span class="zl-agg-detail">
        <span class="zl-stars" aria-hidden="true"><?= zl_stars((int) round($avg)) ?></span>
        <span class="zl-agg-count">AVERAGE ACROSS <?= count($reviews) ?> PROJECT<?= count($reviews) === 1 ? '' : 'S' ?></span>
    </span>
</div>

<div class="zl-reviews">
    <?php foreach ($reviews as $r): ?>
    <article class="zl-review">
        <div class="zl-review-top">
            <span class="zl-stars" aria-label="<?= (int) ($r['rating'] ?? 5) ?> out of 5"><?= zl_stars((int) ($r['rating'] ?? 5)) ?></span>
            <?php if (!empty($r['placeholder'])): ?><span class="zl-sample-badge">SAMPLE</span><?php endif; ?>
        </div>
        <blockquote class="zl-review-quote"><?= e($r['quote'] ?? '') ?></blockquote>
        <footer class="zl-review-who">
            <span class="zl-review-author"><?= e($r['author'] ?? 'Anonymous') ?></span>
            <?php if (!empty($r['role'])): ?><span class="zl-review-role"><?= e($r['role']) ?></span><?php endif; ?>
            <span class="zl-review-meta">
                <?php if (!empty($r['project'])): ?><?= e(strtoupper($r['project'])) ?> — <?php endif; ?>
                <?= e($r['date'] ?? '') ?>
            </span>
        </footer>
    </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<section class="zl-section">
    <header class="zl-mark">
        <h2 class="zl-mark-title">Add.Your.Voice</h2>
        <span class="zl-mark-rule" aria-hidden="true"></span>
        <span class="zl-mark-link">FEEDBACK CHANNEL</span>
    </header>
    <p class="lede">Worked with me on a project? I'd love to feature your experience here.</p>
    <div class="actions">
        <a class="btn-scifi btn-scifi-primary" href="mailto:dev@zcom-studios.com?subject=Testimonial%20for%20ZCOM%20Studios">SEND FEEDBACK</a>
        <a class="btn-scifi" href="/<?= e(url_list('clients')) ?>">VIEW CLIENT SITES</a>
    </div>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
