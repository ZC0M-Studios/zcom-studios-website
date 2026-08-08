<?php
require __DIR__ . '/inc/bootstrap.php';

$type = $_GET['type'] ?? '';
$slug = $_GET['slug'] ?? '';
$item = isset($CONFIG['types'][$type]) ? $cms->getItem($type, $slug) : null;
if (!$item) { include __DIR__ . '/404.php'; exit; }

$isWriting = in_array($type, ['blog', 'tutorials', 'prompts'], true);

$pageTitle = $item['title'];
$metaDescription = $item['excerpt'];
$pageType = $isWriting ? 'article' : 'website';
$publishDate = $item['date'];
$modifiedDate = date('c', filemtime($item['path']));

/* Folder items with a real thumbnail get it as their social share image. */
if ($item['kind'] === 'folder' && !empty($item['meta']['thumbnail'])) {
    $rel = ltrim($item['meta']['thumbnail'], '/');
    if (is_file($item['path'] . '/' . $rel)) $pageImage = '/' . $item['webdir'] . '/' . $rel;
}

/* Markdown items: the front-matter image (see item_image in bootstrap)
   becomes the article banner and the social share image. */
$banner = item_image($item);
if ($banner) $pageImage = $banner;

/* Pre-render markdown so the outline, TOC, and reading time are available
   before the page header prints. */
$html = null; $tocHeadings = []; $mins = null;
if ($item['kind'] === 'markdown') {
    require_once __DIR__ . '/engine/Outline.php';
    [$html, $headings] = Outline::process($cms->renderBody($item));
    $tocHeadings = array_values(array_filter($headings, fn($h) => $h['level'] <= 3));
    $mins = max(1, (int) ceil(str_word_count(strip_tags($html)) / 220));
}

/* Structured data: Article/BlogPosting for writing, BreadcrumbList for all. */
$base = rtrim($CONFIG['site_url'] ?: 'https://zcomstudios.com', '/');
$itemUrl = $base . '/' . url_item($item);
$structuredData = [];
if ($isWriting) {
    $structuredData[] = [
        '@context' => 'https://schema.org',
        '@type' => $type === 'blog' ? 'BlogPosting' : 'Article',
        'headline' => $item['title'],
        'description' => $item['excerpt'],
        'datePublished' => $item['date'],
        'dateModified' => $modifiedDate,
        'mainEntityOfPage' => $itemUrl,
        'image' => isset($pageImage) ? $base . $pageImage : $base . '/img/logo/logo_zcom-studios_1.png',
        'author' => ['@type' => 'Organization', 'name' => $CONFIG['site_name']],
        'publisher' => ['@type' => 'Organization', 'name' => $CONFIG['site_name']],
    ];
}
$structuredData[] = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $base . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $CONFIG['types'][$type]['label'], 'item' => $base . '/' . url_list($type)],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $item['title']],
    ],
];

include __DIR__ . '/inc/header.php';
?>
<article class="zl-article">
    <header>
        <?php $crumbs = [
            ['Home', '/index.php'],
            [$CONFIG['types'][$type]['label'], '/' . url_list($type)],
            [$item['title'], null],
        ];
        include __DIR__ . '/inc/breadcrumbs.php'; ?>
        <p class="zl-eyebrow"><?= e(strtoupper($type)) ?>.ENTRY — <em><?= e(strtoupper($item['slug'])) ?></em></p>
        <h1 class="zl-article-title"><?= e($item['title']) ?></h1>
        <div class="zl-article-meta">
            <time datetime="<?= e($item['date']) ?>"><?= e($item['date']) ?></time>
            <a class="zl-chip" href="/<?= e(url_list($type)) ?>"><?= e($CONFIG['types'][$type]['label']) ?></a>
            <?php if ($mins): ?><span class="zl-chip">&asymp; <?= (int) $mins ?> MIN READ</span><?php endif; ?>
            <?php if (!empty($item['meta']['category'])): ?><span class="zl-chip"><?= e(strtoupper($item['meta']['category'])) ?></span><?php endif; ?>
            <?php if (!empty($item['meta']['status'])): ?><span class="zl-chip zl-chip-status"><?= e(strtoupper($item['meta']['status'])) ?></span><?php endif; ?>
            <?php if (!empty($item['meta']['price'])): ?><span class="zl-price">LICENSE &mdash; <?= e($item['meta']['price']) ?></span><?php endif; ?>
        </div>
    </header>

    <?php if ($item['kind'] === 'markdown'): ?>
        <?php if ($banner): ?>
            <img class="zl-article-banner" src="<?= e($banner) ?>" alt="<?= e($item['title']) ?>">
        <?php endif; ?>
        <?php if (count($tocHeadings) >= 3): ?>
        <nav class="zl-toc" aria-label="Table of contents">
            <p class="zl-eyebrow">INDEX.</p>
            <ol>
                <?php foreach ($tocHeadings as $h): ?>
                <li class="zl-toc-l<?= (int) $h['level'] ?>"><a href="#<?= e($h['id']) ?>"><?= e($h['text']) ?></a></li>
                <?php endforeach; ?>
            </ol>
        </nav>
        <?php endif; ?>
        <div class="prose"><?= $html ?></div>

    <?php else: /* folder item: portfolio project / utility / theme */ ?>
        <?php $m = $item['meta']; ?>
        <?php if (!empty($m['thumbnail']) && is_file($item['path'] . '/' . ltrim($m['thumbnail'], '/'))): ?>
            <img class="zl-article-banner" src="/<?= e($item['webdir'] . '/' . ltrim($m['thumbnail'], '/')) ?>" alt="<?= e($item['title']) ?>">
        <?php endif; ?>
        <?php if (!empty($m['description'])): ?><p class="lede"><?= e($m['description']) ?></p><?php endif; ?>
        <?php if (!empty($m['body'])): ?><div class="prose"><p><?= nl2br(e($m['body'])) ?></p></div><?php endif; ?>

        <?php /* Release spec table — renders only the fields an item actually declares. */
        $specs = array_filter([
            'VERSION'      => $m['version']      ?? '',
            'PLATFORM'     => $m['platform']     ?? '',
            'REQUIREMENTS' => $m['requirements'] ?? '',
            'SIZE'         => $m['size']         ?? '',
            'LICENSE'      => $m['license']      ?? '',
        ], fn($v) => is_scalar($v) && (string) $v !== '');
        if ($specs): ?>
            <dl class="zl-specs">
                <?php foreach ($specs as $k => $v): ?>
                    <dt><?= e($k) ?></dt><dd><?= e((string) $v) ?></dd>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>

        <?php
        /* The entry button links to a file inside the item folder; it only
           renders when that file exists, so a not-yet-uploaded release shows
           its status instead of a dead link. */
        $entryRel  = !empty($m['entry']) ? ltrim($m['entry'], '/') : null;
        $entryHref = $entryRel && is_file($item['path'] . '/' . $entryRel)
            ? '/' . $item['webdir'] . '/' . $entryRel : null;
        $isDownload = $type === 'downloads';
        ?>
        <div class="actions">
            <?php if ($entryHref): ?>
                <a class="btn-scifi btn-scifi-primary" href="/<?= e(ltrim($entryHref, '/')) ?>"<?= $isDownload ? ' download' : '' ?>><?= e(strtoupper($m['entry_label'] ?? ($isDownload ? 'DOWNLOAD' : 'OPEN / LIVE DEMO'))) ?></a>
            <?php elseif ($isDownload): ?>
                <span class="btn-scifi btn-scifi-pending"><?= e(strtoupper($m['status'] ?? 'NOT YET AVAILABLE')) ?></span>
            <?php endif; ?>
            <?php foreach (($m['links'] ?? []) as $label => $href): ?>
                <a class="btn-scifi" href="<?= e($href) ?>" rel="noopener"><?= e(strtoupper($label)) ?></a>
            <?php endforeach; ?>
            <?php if (!empty($m['price'])): ?>
                <a class="btn-scifi" href="/contact.php">INQUIRE &mdash; LICENSE <?= e($m['price']) ?></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($item['tags']): ?>
        <footer class="zl-article-foot">
            <div class="zl-tagrow">
                <?php foreach ($item['tags'] as $t): ?>
                    <a class="zl-tag" href="/<?= e(url_tag($t)) ?>"><?= e($t) ?></a>
                <?php endforeach; ?>
            </div>
        </footer>
    <?php endif; ?>
</article>

<?php
/* Prev/next within the same channel (getItems is newest-first). */
$sib = $cms->getItems($type);
$idx = null;
foreach ($sib as $i => $s) { if ($s['slug'] === $item['slug']) { $idx = $i; break; } }
$newer = ($idx !== null && $idx > 0) ? $sib[$idx - 1] : null;
$older = ($idx !== null) ? ($sib[$idx + 1] ?? null) : null;
?>
<?php if ($newer || $older): ?>
<nav class="zl-pn" aria-label="Adjacent entries">
    <?php if ($newer): ?>
        <a class="zl-pn-link" href="/<?= e(url_item($newer)) ?>">
            <span class="zl-pn-dir">&larr; NEWER.ENTRY</span>
            <span class="zl-pn-title"><?= e($newer['title']) ?></span>
        </a>
    <?php else: ?><span class="zl-pn-gap" aria-hidden="true"></span><?php endif; ?>
    <?php if ($older): ?>
        <a class="zl-pn-link zl-pn-right" href="/<?= e(url_item($older)) ?>">
            <span class="zl-pn-dir">OLDER.ENTRY &rarr;</span>
            <span class="zl-pn-title"><?= e($older['title']) ?></span>
        </a>
    <?php endif; ?>
</nav>
<?php endif; ?>

<?php $related = $cms->getRelated($item); if ($related): ?>
    <section class="zl-section">
        <header class="zl-mark">
            <h2 class="zl-mark-title">Related.Content</h2>
            <span class="zl-mark-rule" aria-hidden="true"></span>
            <span class="zl-mark-link">TAG MATCH</span>
        </header>
        <div class="zl-minis">
            <?php foreach ($related as $item) include __DIR__ . '/inc/mini-card.php'; ?>
        </div>
    </section>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
