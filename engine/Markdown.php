<?php
/**
 * Minimal Markdown renderer — covers headings, code fences, inline code,
 * bold/italic, links, images, blockquotes, hr, ul/ol lists, paragraphs.
 * For full CommonMark support, drop Parsedown.php into engine/ —
 * ContentEngine auto-detects it and uses it instead of this class.
 */
class Markdown
{
    public static function render(string $md): string
    {
        $md = str_replace(["\r\n", "\r"], "\n", $md);

        // 1) Extract fenced code blocks so nothing inside them is parsed.
        $blocks = [];
        $md = preg_replace_callback('/^```([\w-]*)\n(.*?)\n```$/ms', function ($m) use (&$blocks) {
            $i = count($blocks);
            $lang = $m[1] !== '' ? ' class="language-' . htmlspecialchars($m[1]) . '"' : '';
            $blocks[$i] = "<pre><code{$lang}>" . htmlspecialchars($m[2]) . "</code></pre>";
            return "\x1A{$i}\x1A";
        }, $md);

        $out = [];
        $para = [];
        $list = null; // 'ul' | 'ol' | null
        $flushPara = function () use (&$para, &$out) {
            if ($para) { $out[] = '<p>' . self::inline(implode(' ', $para)) . '</p>'; $para = []; }
        };
        $closeList = function () use (&$list, &$out) {
            if ($list) { $out[] = "</{$list}>"; $list = null; }
        };

        foreach (explode("\n", $md) as $line) {
            $trim = trim($line);

            if ($trim === '') { $flushPara(); $closeList(); continue; }

            if (preg_match('/^\x1A(\d+)\x1A$/', $trim, $m)) { // code block placeholder
                $flushPara(); $closeList(); $out[] = $blocks[(int)$m[1]]; continue;
            }
            if (preg_match('/^(#{1,6})\s+(.+)$/', $trim, $m)) {
                $flushPara(); $closeList();
                $h = strlen($m[1]);
                $out[] = "<h{$h}>" . self::inline($m[2]) . "</h{$h}>";
                continue;
            }
            if (preg_match('/^(-{3,}|\*{3,})$/', $trim)) {
                $flushPara(); $closeList(); $out[] = '<hr>'; continue;
            }
            if (preg_match('/^>\s?(.*)$/', $trim, $m)) {
                $flushPara(); $closeList();
                $out[] = '<blockquote><p>' . self::inline($m[1]) . '</p></blockquote>';
                continue;
            }
            if (preg_match('/^[-*+]\s+(.+)$/', $trim, $m)) {
                $flushPara();
                if ($list !== 'ul') { $closeList(); $out[] = '<ul>'; $list = 'ul'; }
                $out[] = '<li>' . self::inline($m[1]) . '</li>'; continue;
            }
            if (preg_match('/^\d+[.)]\s+(.+)$/', $trim, $m)) {
                $flushPara();
                if ($list !== 'ol') { $closeList(); $out[] = '<ol>'; $list = 'ol'; }
                $out[] = '<li>' . self::inline($m[1]) . '</li>'; continue;
            }
            $closeList();
            $para[] = $trim;
        }
        $flushPara(); $closeList();
        return implode("\n", $out);
    }

    private static function inline(string $s): string
    {
        $s = htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        // protect inline code first
        $codes = [];
        $s = preg_replace_callback('/`([^`]+)`/', function ($m) use (&$codes) {
            $i = count($codes);
            $codes[$i] = '<code>' . $m[1] . '</code>';
            return "\x1A{$i}\x1A";
        }, $s);
        $s = preg_replace('/!\[([^\]]*)\]\(([^)\s]+)\)/', '<img src="$2" alt="$1" loading="lazy">', $s);
        $s = preg_replace('/\[([^\]]+)\]\(([^)\s]+)\)/', '<a href="$2">$1</a>', $s);
        $s = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $s);
        $s = preg_replace('/(?<!\*)\*([^*\n]+)\*(?!\*)/', '<em>$1</em>', $s);
        return preg_replace_callback('/\x1A(\d+)\x1A/', fn($m) => $codes[(int)$m[1]], $s);
    }
}
