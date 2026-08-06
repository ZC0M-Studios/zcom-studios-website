<?php
$CONFIG = require __DIR__ . '/../config.php';
require_once __DIR__ . '/../engine/ContentEngine.php';
$cms = new ContentEngine($CONFIG);

if (!function_exists('e')) {
    function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

    /** URL helpers — swap these out if you later add .htaccess pretty URLs. */
    function url_list(string $type): string  { return 'listing.php?type=' . urlencode($type); }
    function url_item(array $item): string   { return 'item.php?type=' . urlencode($item['type']) . '&slug=' . urlencode($item['slug']); }
    function url_tag(string $tag): string    { return 'tag.php?tag=' . urlencode($tag); }
}
