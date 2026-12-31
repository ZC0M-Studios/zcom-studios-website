<?php
$CONFIG = require __DIR__ . '/../config.php';
require_once __DIR__ . '/../engine/ContentEngine.php';
$cms = new ContentEngine($CONFIG);

if (!function_exists('e')) {
    function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

    /** URL helpers (root-relative, no leading slash). */
    function url_group(string $group): string { return 'listing.php?group=' . urlencode($group); }
    function url_list(string $type): string   { return 'listing.php?type=' . urlencode($type); }
    function url_item(array $item): string    { return 'item.php?type=' . urlencode($item['type']) . '&slug=' . urlencode($item['slug']); }
    function url_tag(string $tag): string     { return 'search.php?tag=' . urlencode($tag); }

    /** Site asset URL with a version stamp, so uploads bypass browser caches. */
    function asset(string $path): string {
        return $path . '?v=' . (@filemtime(dirname(__DIR__) . $path) ?: 1);
    }

    /** "Aug 4, 2026" from an ISO date; unparseable input is returned as is. */
    function nice_date(?string $iso): string {
        $t = strtotime((string) $iso);
        return $t ? date('M j, Y', $t) : (string) $iso;
    }

    /** Web path of a file inside a folder item, or null unless it exists. */
    function item_file(array $item, string $metaKey): ?string {
        $rel = $item['meta'][$metaKey] ?? '';
        if (($item['kind'] ?? '') !== 'folder' || !is_string($rel) || $rel === '' || strpos($rel, '..') !== false) return null;
        $rel = ltrim($rel, '/');
        return is_file($item['path'] . '/' . $rel) ? '/' . $item['webdir'] . '/' . $rel : null;
    }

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

    /** Types of a group that have something published. */
    function live_types(string $group): array {
        global $CONFIG, $cms;
        return array_filter($CONFIG['types'],
            fn($cfg, $t) => ($cfg['group'] ?? '') === $group && $cms->getItems($t),
            ARRAY_FILTER_USE_BOTH);
    }

    /** All published items of a group, newest first. */
    function group_items(string $group): array {
        global $cms;
        $all = [];
        foreach (live_types($group) as $t => $_) $all = array_merge($all, $cms->getItems($t));
        usort($all, fn($a, $b) => strcmp($b['date'], $a['date']));
        return $all;
    }

    /** Server-side search: every word must match; title x3, tags x2, excerpt x1. */
    function search_items(string $q): array {
        global $CONFIG, $cms;
        $words = preg_split('/\s+/', strtolower(trim($q)), -1, PREG_SPLIT_NO_EMPTY);
        if (!$words) return [];
        $hits = [];
        foreach ($CONFIG['types'] as $type => $_) {
            foreach ($cms->getItems($type) as $item) {
                $score = 0;
                foreach ($words as $w) {
                    $s = (str_contains(strtolower($item['title']), $w) ? 3 : 0)
                       + (str_contains(implode(' ', $item['tags']), $w) ? 2 : 0)
                       + (str_contains(strtolower($item['excerpt']), $w) ? 1 : 0);
                    if ($s === 0) continue 2;
                    $score += $s;
                }
                $hits[] = [$score, $item];
            }
        }
        usort($hits, fn($a, $b) => $b[0] <=> $a[0] ?: strcmp($b[1]['date'], $a[1]['date']));
        return array_column($hits, 1);
    }

    /** Render a list of items in one of the config layouts. */
    function render_items(array $items, string $layout): void {
        global $CONFIG;
        include __DIR__ . '/list-' . basename($layout) . '.php';
    }
}
