<?php
/* Works standalone (Apache ErrorDocument) and as an include from item.php and
   listing.php when a slug or type doesn't resolve. */
if (!isset($cms)) require __DIR__ . '/inc/bootstrap.php';
http_response_code(404);
$pageTitle = 'Page not found';
$metaDescription = 'This page does not exist.';
$robots = 'noindex, follow';
$canonicalPath = '/404.php';
$navGroup = '';
include __DIR__ . '/inc/header.php';
?>
<div class="wrap page">
  <header class="page-head">
    <h1>That page isn't here</h1>
    <p class="lede">It may have moved or been renamed. Search for it, or start from <a href="/">the homepage</a>.</p>
    <?php $finderLimit = 8; include __DIR__ . '/inc/finder.php'; ?>
  </header>
  <div data-finder-results></div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
