<?php
/**
 * ZCMS ContentEngine — drop-it-and-forget-it flat-file CMS core.
 *
 * No daemon, no database. Each request compares directory mtimes/file lists
 * against a cached JSON index; the index rebuilds only when content changed.
 * Drop a .md into content/blog/ (or a folder with *.metadata.json into
 * content/portfolio/) and it appears on the site immediately.
 */
class ContentEngine
{
    private array $config;
    private ?array $index = null;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /* ---------- public API ---------- */

    /** All items of a type, newest first. */
    public function getItems(string $type): array
    {
        $items = $this->index()['items'][$type] ?? [];
        usort($items, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
        return array_values(array_filter($items, fn($i) => empty($i['draft'])));
    }

    /** Single item by type + slug, or null. */
    public function getItem(string $type, string $slug): ?array
    {
        $slug = $this->cleanSlug($slug);
        foreach ($this->index()['items'][$type] ?? [] as $item) {
            if ($item['slug'] === $slug) return $item;
        }
        return null;
    }

    /** Rendered HTML body of a markdown item (parsed on demand, not cached). */
    public function renderBody(array $item): string
    {
        if (($item['kind'] ?? '') !== 'markdown' || !is_file($item['path'])) return '';
        [, $body] = $this->splitFrontMatter(file_get_contents($item['path']));
        require_once __DIR__ . '/Markdown.php';
        // Drop Parsedown.php into engine/ at any point to upgrade the renderer.
        if (is_file(__DIR__ . '/Parsedown.php')) {
            require_once __DIR__ . '/Parsedown.php';
            return (new Parsedown())->setSafeMode(false)->text($body);
        }
        return Markdown::render($body);
    }

    /** Every item (any type) carrying a tag, newest first. */
    public function getByTag(string $tag): array
    {
        $tag = strtolower(trim($tag));
        $out = [];
        foreach ($this->config['types'] as $type => $_) {
            foreach ($this->getItems($type) as $item) {
                if (in_array($tag, $item['tags'], true)) $out[] = $item;
            }
        }
        usort($out, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
        return $out;
    }

    /** ['tag' => count] across all content, by count desc. The SEO interlink map. */
    public function getAllTags(): array
    {
        $tags = [];
        foreach ($this->config['types'] as $type => $_) {
            foreach ($this->getItems($type) as $item) {
                foreach ($item['tags'] as $t) $tags[$t] = ($tags[$t] ?? 0) + 1;
            }
        }
        arsort($tags);
        return $tags;
    }

    /** Items sharing the most tags with $item — powers "Related content" links. */
    public function getRelated(array $item, int $limit = 4): array
    {
        $scored = [];
        foreach ($this->config['types'] as $type => $_) {
            foreach ($this->getItems($type) as $other) {
                if ($other['type'] === $item['type'] && $other['slug'] === $item['slug']) continue;
                $shared = count(array_intersect($item['tags'], $other['tags']));
                if ($shared > 0) $scored[] = ['score' => $shared, 'item' => $other];
            }
        }
        usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);
        return array_column(array_slice($scored, 0, $limit), 'item');
    }

    /* ---------- index build / cache ---------- */

    private function index(): array
    {
        if ($this->index !== null) return $this->index;

        $stamp = $this->contentStamp();
        $cacheFile = $this->config['cache_file'];

        if (is_file($cacheFile)) {
            $cached = json_decode(file_get_contents($cacheFile), true);
            if (($cached['stamp'] ?? null) === $stamp) return $this->index = $cached;
        }

        $index = ['stamp' => $stamp, 'items' => []];
        foreach ($this->config['types'] as $type => $cfg) {
            $dir = $this->config['content_dir'] . '/' . $type;
            $index['items'][$type] = $cfg['kind'] === 'markdown'
                ? $this->scanMarkdown($dir, $type)
                : $this->scanFolders($dir, $type);
        }

        @mkdir(dirname($cacheFile), 0775, true);
        @file_put_contents($cacheFile, json_encode($index, JSON_UNESCAPED_SLASHES), LOCK_EX);
        return $this->index = $index;
    }

    /** Fingerprint of all content paths + mtimes. Changes => cache rebuild. */
    private function contentStamp(): string
    {
        $parts = [];
        foreach ($this->config['types'] as $type => $_) {
            $dir = $this->config['content_dir'] . '/' . $type;
            if (!is_dir($dir)) continue;
            $it = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) $parts[] = $f->getPathname() . ':' . $f->getMTime();
        }
        sort($parts);
        return md5(implode('|', $parts));
    }

    private function scanMarkdown(string $dir, string $type): array
    {
        $items = [];
        foreach (glob($dir . '/*.md') ?: [] as $path) {
            [$meta, $body] = $this->splitFrontMatter(file_get_contents($path));
            $slug = $this->cleanSlug(basename($path, '.md'));
            $items[] = $this->normalize($meta, [
                'type'    => $type,
                'kind'    => 'markdown',
                'slug'    => $slug,
                'path'    => $path,
                'date'    => $meta['date'] ?? date('Y-m-d', filemtime($path)),
                'excerpt' => $meta['excerpt'] ?? $this->makeExcerpt($body),
            ]);
        }
        return $items;
    }

    private function scanFolders(string $dir, string $type): array
    {
        $items = [];
        foreach (glob($dir . '/*', GLOB_ONLYDIR) ?: [] as $folder) {
            $metaFile = glob($folder . '/*.metadata.json')[0] ?? null;
            if (!$metaFile) continue; // folder without metadata = not published yet
            $meta = json_decode(file_get_contents($metaFile), true);
            if (!is_array($meta)) continue;
            $slug = $this->cleanSlug(basename($folder));
            $items[] = $this->normalize($meta, [
                'type'    => $type,
                'kind'    => 'folder',
                'slug'    => $slug,
                'path'    => $folder,
                'date'    => $meta['date'] ?? date('Y-m-d', filemtime($metaFile)),
                'excerpt' => $meta['description'] ?? '',
                // public web path to the folder's assets (thumbnail, demo entrypoint)
                'webdir'  => 'content/' . $type . '/' . $slug,
            ]);
        }
        return $items;
    }

    private function normalize(array $meta, array $base): array
    {
        $tags = $meta['tags'] ?? [];
        if (is_string($tags)) $tags = array_filter(array_map('trim', explode(',', $tags)));
        return $base + [
            'title' => $meta['title'] ?? ucwords(str_replace('-', ' ', $base['slug'])),
            'tags'  => array_values(array_unique(array_map(fn($t) => strtolower(trim($t)), $tags))),
            'draft' => !empty($meta['draft']),
            'meta'  => $meta, // full raw metadata for templates that need extras
        ];
    }

    /* ---------- parsing helpers ---------- */

    /** Splits "--- yaml --- body". Front-matter is simple "key: value" lines;
     *  values may be quoted, comma-separated, or [a, b] lists. */
    private function splitFrontMatter(string $raw): array
    {
        if (!preg_match('/^---\s*\R(.*?)\R---\s*\R?(.*)$/s', $raw, $m)) return [[], $raw];
        $meta = [];
        foreach (preg_split('/\R/', $m[1]) as $line) {
            if (!preg_match('/^([A-Za-z0-9_-]+)\s*:\s*(.*)$/', trim($line), $kv)) continue;
            $key = strtolower($kv[1]);
            $val = trim($kv[2]);
            if ($val !== '' && $val[0] === '[' && substr($val, -1) === ']') {
                $val = array_filter(array_map(
                    fn($v) => trim($v, " \t\"'"), explode(',', trim($val, '[]'))));
            } else {
                $val = trim($val, "\"'");
                if ($val === 'true') $val = true;
                elseif ($val === 'false') $val = false;
            }
            $meta[$key] = $val;
        }
        return [$meta, $m[2]];
    }

    private function makeExcerpt(string $body, int $len = 180): string
    {
        $text = trim(preg_replace('/\s+/', ' ',
            strip_tags(preg_replace('/[#>*`\[\]()!_-]/', ' ', $body))));
        if (function_exists('mb_strlen')) {
            return mb_strlen($text) > $len ? mb_substr($text, 0, $len) . '…' : $text;
        }
        return strlen($text) > $len ? substr($text, 0, $len) . '…' : $text;
    }

    private function cleanSlug(string $slug): string
    {
        return preg_replace('/[^a-zA-Z0-9_-]/', '', basename($slug));
    }
}
