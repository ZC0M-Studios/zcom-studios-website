<?php
/**
 * Outline — post-processes rendered article HTML: injects slugified id=""
 * anchors into h2–h4 and returns the heading list for a table of contents.
 * Renderer-agnostic on purpose: works with engine/Markdown.php output today
 * and with Parsedown output if that upgrade ever lands (neither emits ids).
 */
class Outline
{
    /** @return array{0: string, 1: array<int, array{level: int, id: string, text: string}>} */
    public static function process(string $html): array
    {
        $headings = [];
        $used = [];
        $html = preg_replace_callback(
            '/<h([2-4])([^>]*)>(.*?)<\/h\1>/is',
            function ($m) use (&$headings, &$used) {
                [, $level, $attrs, $inner] = $m;
                if (preg_match('/\bid\s*=\s*["\']([^"\']+)["\']/', $attrs, $idm)) {
                    $id = $idm[1];
                } else {
                    $id = self::slugify(strip_tags($inner));
                    $n = $used[$id] = ($used[$id] ?? 0) + 1;
                    if ($n > 1) $id .= '-' . $n;
                    $attrs .= ' id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"';
                }
                $headings[] = ['level' => (int) $level, 'id' => $id, 'text' => trim(strip_tags($inner))];
                return "<h{$level}{$attrs}>{$inner}</h{$level}>";
            },
            $html
        );
        return [$html, $headings];
    }

    private static function slugify(string $text): string
    {
        $slug = strtolower(trim(html_entity_decode($text, ENT_QUOTES, 'UTF-8')));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug !== '' ? $slug : 'section';
    }
}
