<?php
/* ZCMS header — layout/SEO ported from htdocs_latest includes/header.php.
   Pages set $pageTitle / $metaDescription before including. Optional:
   $pageImage, $pageType ('website'|'article'), $publishDate, $modifiedDate. */
$site_name   = $CONFIG['site_name'];
$site_url    = rtrim($CONFIG['site_url'] ?: 'https://zcomstudios.com', '/');
$defaultImg  = $site_url . '/img/logo/logo_zcom-studios_1.png';
$pageTitle   = $pageTitle ?? $site_name;
$metaDescription = $metaDescription ?? 'Software development, 3D design, and creative technology portfolio by ZCOM Studios.';
$pageImage   = $pageImage ?? $defaultImg;
if ($pageImage !== '' && $pageImage[0] === '/') $pageImage = $site_url . $pageImage;
$pageType    = $pageType ?? 'website';
$robots      = $robots ?? 'index, follow';
$canonical   = $site_url . strtok($_SERVER['REQUEST_URI'] ?? '/', '#');
$fullTitle   = $pageTitle !== $site_name ? $pageTitle . ' | ' . $site_name : $site_name;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary Meta Tags -->
    <title><?= e($fullTitle) ?></title>
    <meta name="title" content="<?= e($fullTitle) ?>">
    <meta name="description" content="<?= e($metaDescription) ?>">
    <meta name="author" content="<?= e($site_name) ?>">
    <meta name="robots" content="<?= e($robots) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?= e($pageType) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:title" content="<?= e($fullTitle) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <meta property="og:image" content="<?= e($pageImage) ?>">
    <meta property="og:site_name" content="<?= e($site_name) ?>">
    <?php if (!empty($publishDate)): ?><meta property="article:published_time" content="<?= e($publishDate) ?>"><?php endif; ?>
    <?php if (!empty($modifiedDate)): ?><meta property="article:modified_time" content="<?= e($modifiedDate) ?>"><?php endif; ?>

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($fullTitle) ?>">
    <meta name="twitter:description" content="<?= e($metaDescription) ?>">
    <meta name="twitter:image" content="<?= e($pageImage) ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    <!-- Feed -->
    <link rel="alternate" type="application/rss+xml" title="<?= e($site_name) ?> — Writing" href="/feed.php">

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": <?= json_encode($site_name) ?>,
        "url": <?= json_encode($site_url) ?>,
        "description": <?= json_encode($metaDescription) ?>,
        "publisher": { "@type": "Organization", "name": <?= json_encode($site_name) ?>,
            "logo": { "@type": "ImageObject", "url": <?= json_encode($defaultImg) ?> } }
    }
    </script>
    <?php foreach ((array)($structuredData ?? []) as $ld): ?>
    <script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php endforeach; ?>

    <!-- Stylesheets (same stack as htdocs_latest) -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style-cyberterm.css">
    <link rel="stylesheet" href="/css/zcms-bridge.css">
    <link rel="stylesheet" href="/css/zcms-layout.css?v=6">
    <link rel="stylesheet" href="/css/syntax.css?v=1">

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body class="cyber-theme">

<nav class="navbar navbar-expand-lg text-centerbg-body-tertiary pt-3 pb-3">
  <div class="container-fluid">
    <a class="navbar-brand" href="/index.php"><img class="navbar-brand-logo" src="/img/logo/logo_zcom-studios_1-nav-brand.png" height="32px" alt="<?= e($site_name) ?>"></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <?php
        /* Channels collapse into dropdowns by their config 'group'. A type
           with no group renders as its own top-level link, so adding one to
           config.php still needs no template change. */
        $navGroups = [];
        $navSolo   = [];
        foreach ($CONFIG['types'] as $t => $cfg) {
            if (!empty($cfg['group'])) $navGroups[$cfg['group']][$t] = $cfg['label'];
            else $navSolo[$t] = $cfg['label'];
        }
        foreach ($navGroups as $groupLabel => $members):
            $groupId = 'nav-' . strtolower(preg_replace('/[^A-Za-z0-9]+/', '-', $groupLabel)); ?>
          <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="<?= e($groupId) ?>" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?= e($groupLabel) ?></a>
            <div class="dropdown-menu" aria-labelledby="<?= e($groupId) ?>">
              <?php foreach ($members as $t => $label): ?>
                <a class="dropdown-item" href="/<?= e(url_list($t)) ?>"><?= e($label) ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
        <?php foreach ($navSolo as $t => $label): ?>
          <a class="nav-link" href="/<?= e(url_list($t)) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
        <a class="nav-link" href="/tag.php">Tags</a>
        <a class="nav-link" href="/testimonials.php">Testimonials</a>
        <a class="nav-link" href="/search.php">Search</a>
        <a class="nav-link" href="/about.php">About</a>
      </div>
    </div>
  </div>
</nav>

<canvas id="headerCanvas"></canvas>

<main class="container my-5" style="z-index: 3; pointer-events: auto;">
