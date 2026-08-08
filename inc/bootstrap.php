<?php
$CONFIG = require __DIR__ . '/../config.php';
require_once __DIR__ . '/../engine/ContentEngine.php';
$cms = new ContentEngine($CONFIG);

if (!function_exists('e')) {
    function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

    /** URL helpers — swap these out if you later add .htaccess pretty URLs. */
    function url_list(string $type): string  { return 'listing.php?type=' . urlencode($type); }
    function url_item(array $item): string   { return 'item.php?type=' . urlencode($item['type']) . '&slug=' . urlencode($item['slug']); }
    function url_tag(string $tag): string    { return 'search.php?tag=' . urlencode($tag); }

    /** Root-relative web path of a markdown item's front-matter image
     *  ("image:" or alias "header:"), or null if unset/missing on disk.
     *  Bare filenames resolve to content/<type>/img/<slug>/. */
    function item_image(array $item): ?string {
        if (($item['kind'] ?? '') !== 'markdown') return null;
        $img = $item['meta']['image'] ?? $item['meta']['header'] ?? null;
        if (!is_string($img) || $img === '' || strpos($img, '..') !== false) return null;
        $rel = $img[0] === '/'
            ? ltrim($img, '/')
            : 'content/' . $item['type'] . '/img/' . $item['slug'] . '/' . $img;
        return is_file(dirname(__DIR__) . '/' . $rel) ? '/' . $rel : null;
    }
}
