<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Color Converter & WCAG Contrast Checker";
$page_description = "Free online color converter. Convert between HEX, RGB, HSL, HSV, CMYK and OKLCH, check WCAG AA and AAA contrast ratios, and generate tint and shade palettes.";
$page_keywords = "color converter, hex to rgb, rgb to hsl, oklch converter, wcag contrast checker, color contrast ratio, color palette generator";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/color-converter.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.contrast-demo {
    padding: 1.5rem;
    border: 1px solid #2a4050;
    text-align: center;
}
.contrast-demo .big { font-size: 24px; font-weight: bold; }
.contrast-demo .small { font-size: 14px; margin-top: 8px; }
.ratio-value {
    font-family: "Share Tech Mono", monospace;
    font-size: 42px;
    text-align: center;
    color: #4a9ead;
}
.color-picker-row {
    display: flex;
    gap: 8px;
    align-items: stretch;
}
.color-picker-row input[type="color"] {
    width: 56px;
    height: 40px;
    padding: 2px;
    background: #0a1018;
    border: 1px solid #2a4050;
    cursor: pointer;
}
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [COLOR_CONVERTER_TOOL]
    FUNCTION: Color Converter & Contrast Checker Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Multi-format color conversion, WCAG contrast grading and tint/shade palette generation
    UniqueID: 900220
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Color Converter'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">COLOR CONVERTER</h1>
        <p class="lead text-muted">Every format, plus WCAG contrast grading</p>
    </section>

    <section class="tool-section">
        <label class="tool-label" for="colorInput">Color &mdash; HEX, rgb(), hsl(), or a CSS name</label>
        <div class="color-picker-row">
            <input type="color" id="colorPicker" value="#4a9ead">
            <input type="text" id="colorInput" class="tool-input" value="#4a9ead" spellcheck="false">
        </div>

        <div id="message" class="tool-msg"></div>

        <div class="tool-swatch mt-3" id="swatch" style="background:#4a9ead;"></div>

        <div class="tool-table-wrap mt-3">
            <table class="tool-kv">
                <thead><tr><th>Format</th><th>Value</th><th></th></tr></thead>
                <tbody id="formatsBody"></tbody>
            </table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">WCAG CONTRAST CHECKER</h2>
        <div class="tool-grid-2">
            <div>
                <label class="tool-label" for="fgInput">Foreground (text)</label>
                <div class="color-picker-row">
                    <input type="color" id="fgPicker" value="#c8d8e8">
                    <input type="text" id="fgInput" class="tool-input" value="#c8d8e8" spellcheck="false">
                </div>
            </div>
            <div>
                <label class="tool-label" for="bgInput">Background</label>
                <div class="color-picker-row">
                    <input type="color" id="bgPicker" value="#0a1018">
                    <input type="text" id="bgInput" class="tool-input" value="#0a1018" spellcheck="false">
                </div>
            </div>
        </div>

        <div class="tool-actions">
            <button type="button" class="btn-scifi" id="btnSwapContrast">SWAP</button>
            <button type="button" class="btn-scifi" id="btnUseCurrent">USE COLOR ABOVE AS FOREGROUND</button>
        </div>

        <div class="ratio-value mt-3" id="ratioValue">1.00:1</div>

        <div class="tool-stats">
            <div class="tool-stat"><div class="tool-stat-value" id="aaNormal">-</div><div class="tool-stat-label">AA Normal (4.5:1)</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="aaLarge">-</div><div class="tool-stat-label">AA Large (3:1)</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="aaaNormal">-</div><div class="tool-stat-label">AAA Normal (7:1)</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="aaaLarge">-</div><div class="tool-stat-label">AAA Large (4.5:1)</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="uiContrast">-</div><div class="tool-stat-label">UI Components (3:1)</div></div>
        </div>

        <div class="contrast-demo mt-3" id="contrastDemo">
            <div class="big">Large heading text at 24px</div>
            <div class="small">Body copy at 14px &mdash; this is what most of your interface will actually look like.</div>
        </div>
        <p class="tool-hint">"Large" means 18pt (24px) regular or 14pt (18.66px) bold and above. The 3:1 UI threshold applies to icons, form borders and focus indicators.</p>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">TINTS &amp; SHADES</h2>
        <label class="tool-label">Click any swatch to copy its HEX value</label>
        <div class="tool-swatch-row" id="shadeRow"></div>
        <label class="tool-label mt-3">Harmonies</label>
        <div class="tool-table-wrap">
            <table class="tool-kv"><tbody id="harmonyBody"></tbody></table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">HOW TO USE</h2>
        <ul class="feature-list">
            <li>Type any CSS color &mdash; <code>#4a9ead</code>, <code>rgb(74 158 173)</code>, <code>hsl(190 40% 48%)</code> or <code>rebeccapurple</code></li>
            <li>Every equivalent format is generated instantly, ready to copy into CSS</li>
            <li>Set foreground and background in the contrast section for a WCAG pass/fail verdict</li>
            <li>The tint and shade row gives you a 10-step scale for design tokens</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Contrast failures are the single most common accessibility defect on the web, and they are trivially avoidable if you check while choosing colors rather than after launch. The ratio here uses the WCAG 2.1 relative luminance formula &mdash; the same one automated auditors like Lighthouse and axe apply. OKLCH output is included because it is now supported in every major browser and keeps perceived lightness consistent when you generate a scale.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [COLOR_CONVERTER_LOGIC]
    FUNCTION: Color Converter Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Color space conversion (RGB/HSL/HSV/CMYK/OKLCH), WCAG luminance and palette generation
    UniqueID: 900221
=========================================================== */
(function () {
    'use strict';

    function $(id) { return document.getElementById(id); }

    /* ---------- Parsing ---------- */
    function parseColor(input) {
        var str = String(input).trim();
        if (!str) return null;

        // Let the browser normalise named colors and modern syntaxes
        var probe = document.createElement('div');
        probe.style.color = '';
        probe.style.color = str;
        if (!probe.style.color) return null;

        document.body.appendChild(probe);
        var computed = getComputedStyle(probe).color;
        document.body.removeChild(probe);

        var m = computed.match(/rgba?\(\s*([\d.]+)[,\s]+([\d.]+)[,\s]+([\d.]+)(?:[,\s/]+([\d.]+))?\s*\)/);
        if (!m) return null;

        return {
            r: Math.round(parseFloat(m[1])),
            g: Math.round(parseFloat(m[2])),
            b: Math.round(parseFloat(m[3])),
            a: m[4] !== undefined ? parseFloat(m[4]) : 1
        };
    }

    /* ---------- Conversions ---------- */
    function toHex(c) {
        var h = function (n) { return Math.round(n).toString(16).padStart(2, '0'); };
        return '#' + h(c.r) + h(c.g) + h(c.b) + (c.a < 1 ? h(c.a * 255) : '');
    }

    function rgbToHsl(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        var max = Math.max(r, g, b), min = Math.min(r, g, b);
        var h = 0, s = 0, l = (max + min) / 2;
        var d = max - min;

        if (d !== 0) {
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            if (max === r) h = ((g - b) / d + (g < b ? 6 : 0));
            else if (max === g) h = (b - r) / d + 2;
            else h = (r - g) / d + 4;
            h *= 60;
        }

        return { h: h, s: s * 100, l: l * 100 };
    }

    function hslToRgb(h, s, l) {
        h = ((h % 360) + 360) % 360; s /= 100; l /= 100;
        var c = (1 - Math.abs(2 * l - 1)) * s;
        var x = c * (1 - Math.abs((h / 60) % 2 - 1));
        var m = l - c / 2;
        var rgb;

        if (h < 60) rgb = [c, x, 0];
        else if (h < 120) rgb = [x, c, 0];
        else if (h < 180) rgb = [0, c, x];
        else if (h < 240) rgb = [0, x, c];
        else if (h < 300) rgb = [x, 0, c];
        else rgb = [c, 0, x];

        return {
            r: Math.round((rgb[0] + m) * 255),
            g: Math.round((rgb[1] + m) * 255),
            b: Math.round((rgb[2] + m) * 255),
            a: 1
        };
    }

    function rgbToHsv(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        var max = Math.max(r, g, b), min = Math.min(r, g, b);
        var d = max - min;
        var h = 0;

        if (d !== 0) {
            if (max === r) h = ((g - b) / d + (g < b ? 6 : 0));
            else if (max === g) h = (b - r) / d + 2;
            else h = (r - g) / d + 4;
            h *= 60;
        }

        return { h: h, s: max === 0 ? 0 : (d / max) * 100, v: max * 100 };
    }

    function rgbToCmyk(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        var k = 1 - Math.max(r, g, b);
        if (k === 1) return { c: 0, m: 0, y: 0, k: 100 };
        return {
            c: ((1 - r - k) / (1 - k)) * 100,
            m: ((1 - g - k) / (1 - k)) * 100,
            y: ((1 - b - k) / (1 - k)) * 100,
            k: k * 100
        };
    }

    /* sRGB -> OKLCH (Björn Ottosson's Oklab) */
    function rgbToOklch(r, g, b) {
        var lin = function (v) {
            v /= 255;
            return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
        };

        var R = lin(r), G = lin(g), B = lin(b);

        var l = Math.cbrt(0.4122214708 * R + 0.5363325363 * G + 0.0514459929 * B);
        var m = Math.cbrt(0.2119034982 * R + 0.6806995451 * G + 0.1073969566 * B);
        var s = Math.cbrt(0.0883024619 * R + 0.2817188376 * G + 0.6299787005 * B);

        var L = 0.2104542553 * l + 0.7936177850 * m - 0.0040720468 * s;
        var A = 1.9779984951 * l - 2.4285922050 * m + 0.4505937099 * s;
        var Bb = 0.0259040371 * l + 0.7827717662 * m - 0.8086757660 * s;

        var C = Math.sqrt(A * A + Bb * Bb);
        var H = (Math.atan2(Bb, A) * 180 / Math.PI + 360) % 360;

        return { l: L * 100, c: C, h: H };
    }

    /* ---------- WCAG luminance ---------- */
    function luminance(c) {
        var chan = function (v) {
            v /= 255;
            return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
        };
        return 0.2126 * chan(c.r) + 0.7152 * chan(c.g) + 0.0722 * chan(c.b);
    }

    function contrastRatio(a, b) {
        var l1 = luminance(a), l2 = luminance(b);
        var light = Math.max(l1, l2), dark = Math.min(l1, l2);
        return (light + 0.05) / (dark + 0.05);
    }

    /* ---------- Rendering ---------- */
    function renderFormats(c) {
        var hsl = rgbToHsl(c.r, c.g, c.b);
        var hsv = rgbToHsv(c.r, c.g, c.b);
        var cmyk = rgbToCmyk(c.r, c.g, c.b);
        var oklch = rgbToOklch(c.r, c.g, c.b);

        var rows = [
            ['HEX', toHex(c).toUpperCase()],
            ['HEX (short)', toHex(c).length === 7 && /^#(.)\1(.)\2(.)\3$/.test(toHex(c))
                ? '#' + toHex(c)[1] + toHex(c)[3] + toHex(c)[5]
                : '(not reducible)'],
            ['RGB', 'rgb(' + c.r + ', ' + c.g + ', ' + c.b + ')'],
            ['RGB (modern)', 'rgb(' + c.r + ' ' + c.g + ' ' + c.b + (c.a < 1 ? ' / ' + c.a : '') + ')'],
            ['HSL', 'hsl(' + hsl.h.toFixed(0) + ', ' + hsl.s.toFixed(1) + '%, ' + hsl.l.toFixed(1) + '%)'],
            ['HSV / HSB', 'hsv(' + hsv.h.toFixed(0) + ', ' + hsv.s.toFixed(1) + '%, ' + hsv.v.toFixed(1) + '%)'],
            ['CMYK', 'cmyk(' + cmyk.c.toFixed(0) + '%, ' + cmyk.m.toFixed(0) + '%, ' + cmyk.y.toFixed(0) + '%, ' + cmyk.k.toFixed(0) + '%)'],
            ['OKLCH', 'oklch(' + oklch.l.toFixed(1) + '% ' + oklch.c.toFixed(3) + ' ' + oklch.h.toFixed(1) + ')'],
            ['Relative luminance', luminance(c).toFixed(4)],
            ['Decimal', String(c.r * 65536 + c.g * 256 + c.b)]
        ];

        $('formatsBody').innerHTML = rows.map(function (r) {
            return '<tr><td class="key">' + r[0] + '</td>'
                 + '<td class="val">' + Tool.esc(r[1]) + '</td>'
                 + '<td><button type="button" class="btn-scifi btn-scifi-sm" data-copy="' + Tool.esc(r[1]) + '">COPY</button></td></tr>';
        }).join('');
    }

    function renderShades(c) {
        var hsl = rgbToHsl(c.r, c.g, c.b);
        var steps = [95, 85, 75, 65, 55, 45, 35, 25, 15, 8];

        $('shadeRow').innerHTML = steps.map(function (l) {
            var s = hslToRgb(hsl.h, hsl.s, l);
            var hex = toHex(s).toUpperCase();
            var textColor = l > 50 ? '#101a28' : '#c8d8e8';
            return '<div class="tool-swatch-cell" data-copy="' + hex + '" style="background:' + hex + ';color:' + textColor + ';">' + hex + '</div>';
        }).join('');

        var harmonies = [
            ['Complementary', [hsl.h + 180]],
            ['Triadic', [hsl.h + 120, hsl.h + 240]],
            ['Analogous', [hsl.h - 30, hsl.h + 30]],
            ['Split complement', [hsl.h + 150, hsl.h + 210]],
            ['Tetradic', [hsl.h + 90, hsl.h + 180, hsl.h + 270]]
        ];

        $('harmonyBody').innerHTML = harmonies.map(function (h) {
            var swatches = h[1].map(function (hue) {
                var hex = toHex(hslToRgb(hue, hsl.s, hsl.l)).toUpperCase();
                return '<span class="tool-chip" data-copy="' + hex + '" style="cursor:pointer;border-left:12px solid ' + hex + ';">' + hex + '</span>';
            }).join(' ');
            return '<tr><td class="key">' + h[0] + '</td><td>' + swatches + '</td></tr>';
        }).join('');
    }

    function updateColor(source) {
        var raw = $('colorInput').value;
        var c = parseColor(raw);

        if (!c) {
            Tool.msg('Could not parse "' + raw + '" as a color', 'error');
            return;
        }

        $('swatch').style.background = toHex(c);
        if (source !== 'picker') {
            var hex6 = toHex(c).slice(0, 7);
            $('colorPicker').value = hex6;
        }

        renderFormats(c);
        renderShades(c);
    }

    function updateContrast() {
        var fg = parseColor($('fgInput').value);
        var bg = parseColor($('bgInput').value);

        if (!fg || !bg) return;

        var ratio = contrastRatio(fg, bg);
        $('ratioValue').textContent = ratio.toFixed(2) + ':1';
        $('ratioValue').style.color = ratio >= 4.5 ? '#5aa878' : ratio >= 3 ? '#c8a050' : '#c85050';

        var verdict = function (id, threshold) {
            var pass = ratio >= threshold;
            $(id).textContent = pass ? 'PASS' : 'FAIL';
            $(id).style.color = pass ? '#5aa878' : '#c85050';
        };

        verdict('aaNormal', 4.5);
        verdict('aaLarge', 3);
        verdict('aaaNormal', 7);
        verdict('aaaLarge', 4.5);
        verdict('uiContrast', 3);

        var demo = $('contrastDemo');
        demo.style.background = toHex(bg);
        demo.style.color = toHex(fg);
    }

    Tool.ready(function () {
        var debounced = Tool.debounce(function () { updateColor('text'); }, 200);

        $('colorInput').addEventListener('input', debounced);

        $('colorPicker').addEventListener('input', function () {
            $('colorInput').value = $('colorPicker').value;
            updateColor('picker');
        });

        ['fgInput', 'bgInput'].forEach(function (id) {
            $(id).addEventListener('input', Tool.debounce(updateContrast, 200));
        });

        $('fgPicker').addEventListener('input', function () {
            $('fgInput').value = $('fgPicker').value;
            updateContrast();
        });

        $('bgPicker').addEventListener('input', function () {
            $('bgInput').value = $('bgPicker').value;
            updateContrast();
        });

        $('btnSwapContrast').addEventListener('click', function () {
            var tmp = $('fgInput').value;
            $('fgInput').value = $('bgInput').value;
            $('bgInput').value = tmp;
            $('fgPicker').value = (parseColor($('fgInput').value) ? toHex(parseColor($('fgInput').value)).slice(0, 7) : '#000000');
            $('bgPicker').value = (parseColor($('bgInput').value) ? toHex(parseColor($('bgInput').value)).slice(0, 7) : '#ffffff');
            updateContrast();
        });

        $('btnUseCurrent').addEventListener('click', function () {
            $('fgInput').value = $('colorInput').value;
            var c = parseColor($('fgInput').value);
            if (c) $('fgPicker').value = toHex(c).slice(0, 7);
            updateContrast();
        });

        // Delegated copy for format rows, swatches and harmony chips
        document.addEventListener('click', function (e) {
            var val = e.target.getAttribute && e.target.getAttribute('data-copy');
            if (val) Tool.copy(val, val + ' copied');
        });

        updateColor('init');
        updateContrast();
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
