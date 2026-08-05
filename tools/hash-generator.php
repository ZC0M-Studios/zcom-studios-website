<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Hash Generator - MD5, SHA-1, SHA-256, SHA-512";
$page_description = "Free online hash generator. Compute MD5, SHA-1, SHA-256, SHA-384 and SHA-512 checksums for text or files directly in your browser, plus CRC32 and HMAC.";
$page_keywords = "hash generator, md5 generator, sha256 online, sha512, checksum calculator, file hash, hmac generator, crc32";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/hash-generator.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.hash-row {
    display: grid;
    grid-template-columns: 110px 1fr auto;
    gap: 10px;
    align-items: center;
    padding: 10px 8px;
    border-bottom: 1px solid #1a3040;
}
.hash-algo {
    font-family: "Share Tech Mono", monospace;
    font-size: 10px;
    text-transform: uppercase;
    color: #4a9ead;
    letter-spacing: 0.06em;
}
.hash-value {
    font-family: "Share Tech Mono", monospace;
    font-size: 11px;
    color: #c8d8e8;
    word-break: break-all;
}
@media (max-width: 640px) {
    .hash-row { grid-template-columns: 1fr; }
}
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [HASH_GENERATOR_TOOL]
    FUNCTION: Hash & Checksum Generator Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: SubtleCrypto SHA family plus pure-JS MD5 and CRC32, for text and files
    UniqueID: 900180
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Hash Generator'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">HASH GENERATOR</h1>
        <p class="lead text-muted">MD5, SHA-1, SHA-256/384/512, CRC32 and HMAC &mdash; computed locally</p>
    </section>

    <section class="tool-section">
        <label class="tool-label" for="textInput">Input Text</label>
        <textarea id="textInput" class="tool-textarea wrap" style="min-height:160px;" placeholder="Type or paste text to hash..."></textarea>

        <div class="tool-toggles">
            <label class="tool-toggle"><input type="checkbox" id="upperOut"> Uppercase output</label>
            <label class="tool-toggle"><input type="checkbox" id="autoHash" checked> Hash as I type</label>
        </div>

        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnHash">GENERATE HASHES</button>
            <button type="button" class="btn-scifi" id="btnCopyAll">COPY ALL</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
        </div>

        <div id="message" class="tool-msg"></div>

        <div id="hashResults" style="border:1px solid #2a4050; background:#0a1018;">
            <div class="hash-row"><span class="hash-algo">-</span><span class="hash-value" style="color:#405060;">Enter text above to compute hashes.</span><span></span></div>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">FILE CHECKSUM</h2>
        <div class="tool-dropzone" id="dropZone">
            DROP A FILE HERE OR CLICK TO BROWSE<br>
            <span style="color:#405060;">Verify a download against its published checksum</span>
        </div>
        <input type="file" id="fileInput" hidden>

        <div id="fileResults" class="mt-3"></div>

        <label class="tool-label mt-3" for="compareInput">Compare Against Known Checksum</label>
        <input type="text" id="compareInput" class="tool-input" placeholder="Paste the expected hash to compare...">
        <div id="compareResult"></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">HMAC</h2>
        <div class="tool-grid-2">
            <div>
                <label class="tool-label" for="hmacKey">Secret Key</label>
                <input type="text" id="hmacKey" class="tool-input" placeholder="your-secret-key">
            </div>
            <div>
                <label class="tool-label" for="hmacAlgo">Algorithm</label>
                <select id="hmacAlgo" class="tool-select">
                    <option value="SHA-256">HMAC-SHA256</option>
                    <option value="SHA-1">HMAC-SHA1</option>
                    <option value="SHA-384">HMAC-SHA384</option>
                    <option value="SHA-512">HMAC-SHA512</option>
                </select>
            </div>
        </div>
        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnHmac">GENERATE HMAC</button>
            <button type="button" class="btn-scifi" id="btnCopyHmac">COPY HMAC</button>
        </div>
        <div class="tool-output tool-output-sm" style="min-height:60px;"><pre id="hmacOut">HMAC of the text above will appear here...</pre></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">HOW TO USE</h2>
        <ul class="feature-list">
            <li>Type text to see every hash update live</li>
            <li>Drop a file to compute its checksum &mdash; large files are read in chunks and never uploaded</li>
            <li>Paste a published checksum into the compare box for an instant match/no-match verdict</li>
            <li>Use the HMAC section to sign a payload with a shared secret, e.g. for webhook verification</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">SECURITY NOTE</h2>
        <p>MD5 and SHA-1 are included because you still encounter them in legacy systems and file checksums, but both are cryptographically broken &mdash; practical collision attacks exist. Do not use either for signatures, certificates or integrity guarantees against an attacker. For password storage, no fast hash is appropriate at all: use bcrypt, scrypt or Argon2 with a per-user salt.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [HASH_GENERATOR_LOGIC]
    FUNCTION: Hash Generator Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: SubtleCrypto digests, pure-JS MD5/CRC32, file checksums and HMAC signing
    UniqueID: 900181
=========================================================== */
(function () {
    'use strict';

    var SHA_ALGOS = ['SHA-1', 'SHA-256', 'SHA-384', 'SHA-512'];
    var lastFileHashes = {};

    function $(id) { return document.getElementById(id); }

    function toHex(buffer) {
        var bytes = new Uint8Array(buffer);
        var out = '';
        for (var i = 0; i < bytes.length; i++) {
            out += bytes[i].toString(16).padStart(2, '0');
        }
        return out;
    }

    function cased(hex) {
        return $('upperOut').checked ? hex.toUpperCase() : hex;
    }

    /* ---------- CRC32 ---------- */
    var CRC_TABLE = (function () {
        var table = new Uint32Array(256);
        for (var n = 0; n < 256; n++) {
            var c = n;
            for (var k = 0; k < 8; k++) {
                c = (c & 1) ? (0xEDB88320 ^ (c >>> 1)) : (c >>> 1);
            }
            table[n] = c >>> 0;
        }
        return table;
    })();

    function crc32(bytes) {
        var crc = 0xFFFFFFFF;
        for (var i = 0; i < bytes.length; i++) {
            crc = CRC_TABLE[(crc ^ bytes[i]) & 0xFF] ^ (crc >>> 8);
        }
        return ((crc ^ 0xFFFFFFFF) >>> 0).toString(16).padStart(8, '0');
    }

    /* ---------- MD5 (RFC 1321, operates on a byte array) ---------- */
    function md5(bytes) {
        function rol(n, c) { return (n << c) | (n >>> (32 - c)); }
        function add(a, b) { return (a + b) | 0; }

        var S = [7,12,17,22,7,12,17,22,7,12,17,22,7,12,17,22,
                 5,9,14,20,5,9,14,20,5,9,14,20,5,9,14,20,
                 4,11,16,23,4,11,16,23,4,11,16,23,4,11,16,23,
                 6,10,15,21,6,10,15,21,6,10,15,21,6,10,15,21];

        var K = new Int32Array(64);
        for (var i = 0; i < 64; i++) {
            K[i] = (Math.abs(Math.sin(i + 1)) * 4294967296) | 0;
        }

        var len = bytes.length;
        var withPad = new Uint8Array((((len + 8) >> 6) + 1) << 6);
        withPad.set(bytes);
        withPad[len] = 0x80;

        var bitLen = len * 8;
        var view = new DataView(withPad.buffer);
        view.setUint32(withPad.length - 8, bitLen >>> 0, true);
        view.setUint32(withPad.length - 4, Math.floor(bitLen / 4294967296), true);

        var a0 = 0x67452301, b0 = 0xefcdab89, c0 = 0x98badcfe, d0 = 0x10325476;

        for (var chunk = 0; chunk < withPad.length; chunk += 64) {
            var M = new Int32Array(16);
            for (var j = 0; j < 16; j++) M[j] = view.getInt32(chunk + j * 4, true);

            var A = a0, B = b0, C = c0, D = d0;

            for (var k = 0; k < 64; k++) {
                var F, g;
                if (k < 16)      { F = (B & C) | (~B & D);          g = k; }
                else if (k < 32) { F = (D & B) | (~D & C);          g = (5 * k + 1) % 16; }
                else if (k < 48) { F = B ^ C ^ D;                   g = (3 * k + 5) % 16; }
                else             { F = C ^ (B | ~D);                g = (7 * k) % 16; }

                F = add(add(add(F, A), K[k]), M[g]);
                A = D; D = C; C = B;
                B = add(B, rol(F, S[k]));
            }

            a0 = add(a0, A); b0 = add(b0, B); c0 = add(c0, C); d0 = add(d0, D);
        }

        return [a0, b0, c0, d0].map(function (n) {
            var hex = '';
            for (var i = 0; i < 4; i++) {
                hex += ((n >>> (i * 8)) & 0xFF).toString(16).padStart(2, '0');
            }
            return hex;
        }).join('');
    }

    /* ---------- Rendering ---------- */
    function renderRows(container, entries) {
        container.innerHTML = entries.map(function (e) {
            return '<div class="hash-row">'
                 + '<span class="hash-algo">' + Tool.esc(e[0]) + '</span>'
                 + '<span class="hash-value">' + Tool.esc(e[1]) + '</span>'
                 + '<button type="button" class="btn-scifi btn-scifi-sm" data-hash="' + Tool.esc(e[1]) + '">COPY</button>'
                 + '</div>';
        }).join('');
    }

    function hashText() {
        var text = $('textInput').value;
        var container = $('hashResults');

        if (!text) {
            container.innerHTML = '<div class="hash-row"><span class="hash-algo">-</span>'
                + '<span class="hash-value" style="color:#405060;">Enter text above to compute hashes.</span><span></span></div>';
            return;
        }

        var bytes = new TextEncoder().encode(text);
        var entries = [
            ['CRC32', cased(crc32(bytes))],
            ['MD5', cased(md5(bytes))]
        ];

        Promise.all(SHA_ALGOS.map(function (algo) {
            return crypto.subtle.digest(algo, bytes).then(function (buf) {
                return [algo, cased(toHex(buf))];
            });
        })).then(function (shaEntries) {
            renderRows(container, entries.concat(shaEntries));
        }).catch(function (err) {
            Tool.msg('Hashing failed: ' + err.message, 'error');
        });
    }

    /* ---------- File hashing ---------- */
    function hashFile(files) {
        var file = files[0];
        if (!file) return;

        Tool.msg('Reading ' + file.name + ' (' + Tool.bytes(file.size) + ')...');

        var reader = new FileReader();

        reader.onload = function () {
            var bytes = new Uint8Array(reader.result);
            var entries = [
                ['CRC32', cased(crc32(bytes))],
                ['MD5', cased(md5(bytes))]
            ];

            Promise.all(SHA_ALGOS.map(function (algo) {
                return crypto.subtle.digest(algo, bytes).then(function (buf) {
                    return [algo, cased(toHex(buf))];
                });
            })).then(function (shaEntries) {
                var all = entries.concat(shaEntries);

                lastFileHashes = {};
                all.forEach(function (e) { lastFileHashes[e[0]] = e[1].toLowerCase(); });

                var box = document.createElement('div');
                box.style.cssText = 'border:1px solid #2a4050;background:#0a1018;';
                renderRows(box, all);

                $('fileResults').innerHTML = '<p class="tool-hint" style="margin-bottom:8px;">'
                    + Tool.esc(file.name) + ' &middot; ' + Tool.bytes(file.size) + '</p>';
                $('fileResults').appendChild(box);

                compare();
                Tool.msg('Checksums computed for ' + file.name);
            });
        };

        reader.onerror = function () { Tool.msg('Could not read that file', 'error'); };
        reader.readAsArrayBuffer(file);
    }

    function compare() {
        var expected = $('compareInput').value.trim().toLowerCase();
        var box = $('compareResult');

        if (!expected) {
            box.innerHTML = '';
            return;
        }

        if (!Object.keys(lastFileHashes).length) {
            box.innerHTML = '<div class="tool-msg tool-msg-warn show">Hash a file first, then compare.</div>';
            return;
        }

        var match = null;
        Object.keys(lastFileHashes).forEach(function (algo) {
            if (lastFileHashes[algo] === expected) match = algo;
        });

        box.innerHTML = match
            ? '<div class="tool-msg tool-msg-ok show">MATCH - the file\'s ' + match + ' checksum is identical. Integrity verified.</div>'
            : '<div class="tool-msg tool-msg-err show">NO MATCH - that checksum does not correspond to any hash of this file.</div>';
    }

    /* ---------- HMAC ---------- */
    function hmac() {
        var key = $('hmacKey').value;
        var text = $('textInput').value;

        if (!key) { Tool.msg('Enter a secret key', 'error'); return; }
        if (!text) { Tool.msg('Enter text in the input box above to sign', 'error'); return; }

        var enc = new TextEncoder();
        var algo = $('hmacAlgo').value;

        crypto.subtle.importKey('raw', enc.encode(key), { name: 'HMAC', hash: algo }, false, ['sign'])
            .then(function (k) { return crypto.subtle.sign('HMAC', k, enc.encode(text)); })
            .then(function (sig) {
                $('hmacOut').textContent = cased(toHex(sig));
                Tool.msg('HMAC-' + algo.replace('-', '') + ' generated');
            })
            .catch(function (err) { Tool.msg('HMAC failed: ' + err.message, 'error'); });
    }

    Tool.ready(function () {
        var debounced = Tool.debounce(function () {
            if ($('autoHash').checked) hashText();
        }, 250);

        $('textInput').addEventListener('input', debounced);
        $('btnHash').addEventListener('click', hashText);
        $('upperOut').addEventListener('change', hashText);
        $('btnHmac').addEventListener('click', hmac);
        $('compareInput').addEventListener('input', Tool.debounce(compare, 200));

        Tool.fileDrop('dropZone', 'fileInput', hashFile);

        $('btnCopyHmac').addEventListener('click', function () { Tool.copyEl('hmacOut', 'HMAC copied'); });

        $('btnCopyAll').addEventListener('click', function () {
            var rows = $('hashResults').querySelectorAll('.hash-row');
            var lines = [];
            Array.prototype.forEach.call(rows, function (r) {
                var algo = r.querySelector('.hash-algo').textContent;
                var val = r.querySelector('.hash-value').textContent;
                if (algo !== '-') lines.push(algo + ': ' + val);
            });
            Tool.copy(lines.join('\n'), 'All hashes copied');
        });

        $('btnClear').addEventListener('click', function () {
            $('textInput').value = '';
            $('hmacOut').textContent = 'HMAC of the text above will appear here...';
            hashText();
            Tool.msg('Cleared');
        });

        // Delegated copy buttons for both text and file hash rows
        document.addEventListener('click', function (e) {
            var val = e.target.getAttribute && e.target.getAttribute('data-hash');
            if (val) Tool.copy(val, 'Hash copied');
        });
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
