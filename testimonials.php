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


$pageTitle = 'Testimonials';
$metaDescription = 'Client feedback on ZCOM Studios projects — websites, themes, and tools.';
if ($allSample || !$reviews) $robots = 'noindex, follow';

$base = rtrim($CONFIG['site_url'], '/');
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

?>
<div class="wrap page">
  <header class="page-head">
    <h1>Testimonials</h1>
    <?php if ($allSample): ?><p class="lede">Sample content showing the page layout. Real client feedback will replace it.</p><?php endif; ?>
  </header>
  <?php if (!$reviews): ?><p>No feedback yet.</p><?php endif; ?>
  <ul class="posts">
    <?php foreach ($reviews as $r): ?>
    <li class="post"><div>
      <blockquote><?= e($r['quote'] ?? '') ?></blockquote>
      <p class="note"><?= !empty($r['placeholder']) ? 'Sample: ' : '' ?><?= e(implode(', ', array_filter([$r['author'] ?? 'Anonymous', $r['role'] ?? '', $r['project'] ?? '']))) ?>. <?= max(1, min(5, (int) ($r['rating'] ?? 5))) ?> out of 5</p>
    </div></li>
    <?php endforeach; ?>
  </ul>
  <a class="btn" href="mailto:<?= e($CONFIG['email']) ?>?subject=Testimonial">Send feedback</a>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
