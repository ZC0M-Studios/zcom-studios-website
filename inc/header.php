<?php
/* Page head and site header. Pages set $pageTitle and $metaDescription first.
   Optional: $canonicalPath, $pageImage, $pageType ('website'|'article'),
   $publishDate, $modifiedDate, $robots, $structuredData, $navGroup, $bodyClass. */
$site_name  = $CONFIG['site_name'];
$site_url   = rtrim($CONFIG['site_url'], '/');
$pageTitle  = $pageTitle ?? $site_name;
$metaDescription = $metaDescription ?? $CONFIG['description'];
$pageImage  = $pageImage ?? '/img/og-default.jpg';
if ($pageImage[0] === '/') $pageImage = $site_url . $pageImage;
$canonical  = $site_url . ($canonicalPath ?? strtok($_SERVER['REQUEST_URI'] ?? '/', '?'));
$fullTitle  = $pageTitle !== $site_name ? $pageTitle . ' | ' . $site_name : $site_name;
$navGroup   = $navGroup ?? '';
$jsonFlags  = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG;
$structuredData = array_merge([[
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $site_name,
    'legalName' => $CONFIG['legal_name'],
    'url' => $site_url . '/',
    'email' => $CONFIG['email'],
    'logo' => $site_url . '/img/logo/logo_zcom-studios_1.png',
]], $structuredData ?? []);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($metaDescription) ?>">
<meta name="robots" content="<?= e($robots ?? 'index, follow') ?>">
<meta name="theme-color" content="#e8603c">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="<?= e($pageType ?? 'website') ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($metaDescription) ?>">
<meta property="og:image" content="<?= e($pageImage) ?>">
<meta property="og:site_name" content="<?= e($site_name) ?>">
<?php if (!empty($publishDate)): ?><meta property="article:published_time" content="<?= e($publishDate) ?>">
<?php endif; if (!empty($modifiedDate)): ?><meta property="article:modified_time" content="<?= e($modifiedDate) ?>">
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/x-icon" href="/favicon.ico">
<link rel="alternate" type="application/rss+xml" title="<?= e($site_name) ?>" href="/feed.php">
<link rel="preload" href="/fonts/tektur-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/onest-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('/css/syntax.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('/css/site.css')) ?>">
<?php foreach ($structuredData as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, $jsonFlags) ?></script>
<?php endforeach; ?>
</head>
<body<?= !empty($bodyClass) ? ' class="' . e($bodyClass) . '"' : '' ?>>
<a class="skip" href="#main">Skip to content</a>
<header class="site-head">
  <div class="wrap">
    <a class="wordmark" href="/"><span class="mark" aria-hidden="true"></span><?= e($site_name) ?></a>
    <nav aria-label="Main">
      <?php foreach ($CONFIG['groups'] as $g => $navCfg): if (!live_types($g)) continue; ?>
      <a href="/<?= e(url_group($g)) ?>"<?= $navGroup === $g ? ' aria-current="true"' : '' ?>><?= e($navCfg['label']) ?></a>
      <?php endforeach; ?>
      <a href="/search.php"<?= $navGroup === 'search' ? ' aria-current="true"' : '' ?>>Search</a>
      <a href="/contact.php"<?= $navGroup === 'contact' ? ' aria-current="true"' : '' ?>>Contact</a>
    </nav>
  </div>
</header>
<main id="main">
