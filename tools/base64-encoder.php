<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Base64 Encoder & Decoder";
$page_description = "Free online Base64 encoder and decoder with full UTF-8 support. Convert text or files to Base64 and data URIs instantly in your browser - nothing is uploaded.";
$page_keywords = "base64 encoder, base64 decoder, encode base64, decode base64, file to base64, data uri generator, base64url";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/base64-encoder.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [BASE64_TOOL]
    FUNCTION: Base64 Encoder & Decoder Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: UTF-8 safe Base64 text conversion plus file-to-data-URI encoding
    UniqueID: 900150
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Base64 Encoder'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">BASE64 ENCODER / DECODER</h1>
        <p class="lead text-muted">UTF-8 safe text and file encoding, entirely client-side</p>
    </section>

    <section class="tool-section">
        <div class="tool-toggles">
            <label class="tool-toggle"><input type="checkbox" id="urlSafe"> Base64URL (<code>-_</code> instead of <code>+/</code>, no padding)</label>
            <label class="tool-toggle"><input type="checkbox" id="lineWrap"> Wrap output at 76 characters (MIME)</label>
        </div>

        <div class="tool-grid-2">
            <div>
                <label class="tool-label" for="plainInput">Plain Text</label>
                <textarea id="plainInput" class="tool-textarea wrap" placeholder="Type text to encode..."></textarea>
            </div>
            <div>
                <label class="tool-label" for="b64Input">Base64</label>
                <textarea id="b64Input" class="tool-textarea wrap" placeholder="Paste Base64 to decode..."></textarea>
            </div>
        </div>

        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnEncode">ENCODE &rarr;</button>
            <button type="button" class="btn-scifi-primary" id="btnDecode">&larr; DECODE</button>
            <button type="button" class="btn-scifi" id="btnCopyB64">COPY BASE64</button>
            <button type="button" class="btn-scifi" id="btnCopyPlain">COPY TEXT</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
        </div>

        <div id="message" class="tool-msg"></div>

        <div class="tool-stats">
            <div class="tool-stat"><div class="tool-stat-value" id="statPlain">0</div><div class="tool-stat-label">Text Bytes</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statB64">0</div><div class="tool-stat-label">Base64 Chars</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statOverhead">0%</div><div class="tool-stat-label">Size Overhead</div></div>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">FILE &rarr; BASE64 / DATA URI</h2>
        <div class="tool-dropzone" id="dropZone">
            DROP A FILE HERE OR CLICK TO BROWSE<br>
            <span style="color:#405060;">Images, fonts, SVG, anything &mdash; converted locally</span>
        </div>
        <input type="file" id="fileInput" hidden>

        <div id="fileInfo"></div>

        <div class="tool-actions">
            <button type="button" class="btn-scifi" id="btnCopyDataUri">COPY DATA URI</button>
            <button type="button" class="btn-scifi" id="btnCopyCss">COPY AS CSS url()</button>
            <button type="button" class="btn-scifi" id="btnCopyImg">COPY AS &lt;img&gt; TAG</button>
        </div>

        <label class="tool-label">Data URI Output</label>
        <div class="tool-output" style="min-height:140px;"><pre id="dataUriOut">Drop a file above to generate a data URI...</pre></div>
        <p class="tool-hint">Data URIs inflate a file by roughly 33%. They are worth it for small assets (under ~4KB) where saving an HTTP request beats the extra bytes, and for inlining icons into CSS.</p>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">HOW TO USE</h2>
        <ul class="feature-list">
            <li>Type in the left box and click "Encode" to produce Base64</li>
            <li>Paste Base64 into the right box and click "Decode" to recover the text</li>
            <li>Enable Base64URL when the value goes into a URL, filename or JWT segment</li>
            <li>Drop any file in the lower panel to get a ready-to-paste data URI</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Browser <code>btoa()</code> throws on any character above U+00FF, which is why so many quick-and-dirty encoders mangle emoji and accented text. This tool encodes through <code>TextEncoder</code> first, so UTF-8 round-trips correctly every time. All conversion happens locally &mdash; useful when the data you are decoding is a token or config blob you should not paste into a remote service.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [BASE64_LOGIC]
    FUNCTION: Base64 Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: UTF-8 safe encode/decode, Base64URL variant, file to data URI
    UniqueID: 900151
=========================================================== */
(function () {
    'use strict';

    var currentDataUri = '';
    var currentFileName = '';

    function $(id) { return document.getElementById(id); }

    /* UTF-8 string -> standard Base64 */
    function encodeUtf8(str) {
        var bytes = new TextEncoder().encode(str);
        var binary = '';
        for (var i = 0; i < bytes.length; i++) binary += String.fromCharCode(bytes[i]);
        return btoa(binary);
    }

    /* Standard Base64 -> UTF-8 string */
    function decodeUtf8(b64) {
        var binary = atob(b64);
        var bytes = new Uint8Array(binary.length);
        for (var i = 0; i < binary.length; i++) bytes[i] = binary.charCodeAt(i);
        return new TextDecoder('utf-8', { fatal: false }).decode(bytes);
    }

    function toUrlSafe(b64) {
        return b64.replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    }

    function fromUrlSafe(str) {
        var b64 = str.replace(/-/g, '+').replace(/_/g, '/').replace(/\s+/g, '');
        while (b64.length % 4) b64 += '=';
        return b64;
    }

    function wrap(str, width) {
        return str.replace(new RegExp('.{1,' + width + '}', 'g'), '$&\n').trim();
    }

    function updateStats() {
        var plain = $('plainInput').value;
        var b64 = $('b64Input').value.replace(/\s/g, '');
        var plainBytes = new TextEncoder().encode(plain).length;

        $('statPlain').textContent = plainBytes.toLocaleString();
        $('statB64').textContent = b64.length.toLocaleString();
        $('statOverhead').textContent = plainBytes
            ? '+' + ((b64.length / plainBytes - 1) * 100).toFixed(0) + '%'
            : '0%';
    }

    function encode() {
        var text = $('plainInput').value;

        if (!text) {
            Tool.msg('Enter some text to encode', 'error');
            return;
        }

        try {
            var out = encodeUtf8(text);
            if ($('urlSafe').checked) out = toUrlSafe(out);
            if ($('lineWrap').checked) out = wrap(out, 76);

            $('b64Input').value = out;
            updateStats();
            Tool.msg('Encoded ' + new TextEncoder().encode(text).length + ' bytes');
        } catch (err) {
            Tool.msg('Encoding failed: ' + err.message, 'error');
        }
    }

    function decode() {
        var raw = $('b64Input').value.trim();

        if (!raw) {
            Tool.msg('Paste some Base64 to decode', 'error');
            return;
        }

        try {
            var normalized = fromUrlSafe(raw);

            if (!/^[A-Za-z0-9+/]*={0,2}$/.test(normalized)) {
                throw new Error('contains characters that are not valid Base64');
            }

            $('plainInput').value = decodeUtf8(normalized);
            updateStats();
            Tool.msg('Decoded successfully');
        } catch (err) {
            Tool.msg('Invalid Base64: ' + err.message, 'error');
        }
    }

    function handleFile(files) {
        var file = files[0];
        if (!file) return;

        if (file.size > 20 * 1024 * 1024) {
            Tool.msg('File is larger than 20MB - the resulting data URI would be unusable', 'error');
            return;
        }

        var reader = new FileReader();

        reader.onload = function () {
            currentDataUri = reader.result;
            currentFileName = file.name;

            $('dataUriOut').textContent = currentDataUri;
            $('fileInfo').innerHTML = '<div class="tool-stats">'
                + '<div class="tool-stat"><div class="tool-stat-value">' + Tool.bytes(file.size) + '</div><div class="tool-stat-label">Original</div></div>'
                + '<div class="tool-stat"><div class="tool-stat-value">' + Tool.bytes(currentDataUri.length) + '</div><div class="tool-stat-label">As Data URI</div></div>'
                + '<div class="tool-stat"><div class="tool-stat-value">' + Tool.esc(file.type || 'unknown') + '</div><div class="tool-stat-label">MIME Type</div></div>'
                + '</div>';

            Tool.msg('Encoded ' + file.name);
        };

        reader.onerror = function () { Tool.msg('Could not read that file', 'error'); };
        reader.readAsDataURL(file);
    }

    function requireDataUri() {
        if (!currentDataUri) {
            Tool.msg('Encode a file first', 'error');
            return false;
        }
        return true;
    }

    Tool.ready(function () {
        $('btnEncode').addEventListener('click', encode);
        $('btnDecode').addEventListener('click', decode);
        $('plainInput').addEventListener('input', updateStats);
        $('b64Input').addEventListener('input', updateStats);

        $('urlSafe').addEventListener('change', function () {
            if ($('plainInput').value) encode();
        });
        $('lineWrap').addEventListener('change', function () {
            if ($('plainInput').value) encode();
        });

        $('btnCopyB64').addEventListener('click', function () { Tool.copyEl('b64Input', 'Base64 copied'); });
        $('btnCopyPlain').addEventListener('click', function () { Tool.copyEl('plainInput', 'Text copied'); });

        $('btnClear').addEventListener('click', function () {
            $('plainInput').value = '';
            $('b64Input').value = '';
            updateStats();
            Tool.msg('Cleared');
        });

        Tool.fileDrop('dropZone', 'fileInput', handleFile);

        $('btnCopyDataUri').addEventListener('click', function () {
            if (requireDataUri()) Tool.copy(currentDataUri, 'Data URI copied');
        });

        $('btnCopyCss').addEventListener('click', function () {
            if (requireDataUri()) Tool.copy('background-image: url("' + currentDataUri + '");', 'CSS rule copied');
        });

        $('btnCopyImg').addEventListener('click', function () {
            if (requireDataUri()) {
                Tool.copy('<img src="' + currentDataUri + '" alt="' + currentFileName + '">', 'Image tag copied');
            }
        });

        updateStats();
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
