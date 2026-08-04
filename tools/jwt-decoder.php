<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "JWT Decoder & Verifier";
$page_description = "Free online JWT decoder. Decode JSON Web Token headers and payloads, read expiry claims in human time, and verify HMAC signatures entirely in your browser.";
$page_keywords = "JWT decoder, decode JWT, JSON web token, JWT debugger, JWT verify signature, jwt.io alternative";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/jwt-decoder.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.jwt-parts {
    font-family: "Share Tech Mono", monospace;
    font-size: 12px;
    word-break: break-all;
    background: #0a1018;
    border: 1px solid #2a4050;
    padding: 12px;
    line-height: 1.7;
}
.jwt-h { color: #c87090; }
.jwt-p { color: #c87090; opacity: 0; }
.jwt-payload { color: #4a9ead; }
.jwt-sig { color: #5aa878; }
.jwt-dot { color: #c8d8e8; }
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [JWT_DECODER_TOOL]
    FUNCTION: JWT Decoder & Verifier Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Client-side JWT decoding with claim interpretation and HMAC verification
    UniqueID: 900140
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('JWT Decoder'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">JWT DECODER</h1>
        <p class="lead text-muted">Decode and inspect JSON Web Tokens without leaving your browser</p>
    </section>

    <section class="tool-section">
        <label class="tool-label" for="jwtInput">Encoded Token</label>
        <textarea id="jwtInput" class="tool-textarea wrap" style="min-height:140px;" placeholder="Paste your JWT here... eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIn0.signature"></textarea>

        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnDecode">DECODE</button>
            <button type="button" class="btn-scifi" id="btnSample">LOAD SAMPLE</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
        </div>

        <div id="message" class="tool-msg"></div>

        <div id="jwtParts" class="jwt-parts" style="display:none;"></div>
        <p class="tool-hint">Colour coding: <span class="jwt-h">header</span> &middot; <span class="jwt-payload">payload</span> &middot; <span class="jwt-sig">signature</span></p>
    </section>

    <section class="tool-section">
        <div id="claimSummary"></div>
    </section>

    <section class="tool-section">
        <div class="tool-grid-2">
            <div>
                <label class="tool-label">Header</label>
                <div class="tool-output tool-output-sm" style="min-height:160px;"><pre id="headerOut">Decoded header appears here...</pre></div>
            </div>
            <div>
                <label class="tool-label">Payload</label>
                <div class="tool-output tool-output-sm" style="min-height:160px;"><pre id="payloadOut">Decoded payload appears here...</pre></div>
            </div>
        </div>
        <div class="tool-actions">
            <button type="button" class="btn-scifi" id="btnCopyPayload">COPY PAYLOAD</button>
            <button type="button" class="btn-scifi" id="btnCopyHeader">COPY HEADER</button>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">REGISTERED CLAIMS</h2>
        <div class="tool-table-wrap">
            <table class="tool-kv">
                <thead><tr><th>Claim</th><th>Raw</th><th>Meaning</th></tr></thead>
                <tbody id="claimsBody">
                    <tr><td colspan="3" style="color:#405060;">Decode a token to see its claims.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">SIGNATURE VERIFICATION <span class="tool-chip">HMAC ONLY</span></h2>
        <label class="tool-label" for="secretInput">Shared Secret (HS256 / HS384 / HS512)</label>
        <input type="text" id="secretInput" class="tool-input" placeholder="your-256-bit-secret">
        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnVerify">VERIFY SIGNATURE</button>
        </div>
        <div id="verifyResult"></div>
        <p class="tool-hint">Verification uses the Web Crypto API locally. RS/ES/PS (asymmetric) algorithms need a public key and are not supported here &mdash; the decoder still reads those tokens fine.</p>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">HOW TO USE</h2>
        <ul class="feature-list">
            <li>Paste a JWT into the input &mdash; it decodes automatically as you type</li>
            <li>Header and payload are Base64URL-decoded and pretty-printed</li>
            <li>Time claims (<code>exp</code>, <code>iat</code>, <code>nbf</code>) are converted to readable dates with a live expiry check</li>
            <li>To verify an HMAC-signed token, enter the shared secret and click "Verify signature"</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">SECURITY NOTE</h2>
        <p>A JWT payload is only Base64-encoded, not encrypted &mdash; anyone holding the token can read its contents. Never put passwords or secrets in a payload. This decoder runs entirely in your browser and never transmits your token or secret anywhere, but you should still avoid pasting production tokens into any online tool.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [JWT_DECODER_LOGIC]
    FUNCTION: JWT Decoder Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Base64URL decoding, claim interpretation and HMAC signature verification
    UniqueID: 900141
=========================================================== */
(function () {
    'use strict';

    var SAMPLE = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IlpDT00gU3R1ZGlvcyIsImlhdCI6MTUxNjIzOTAyMiwiZXhwIjoxNzk4NzYxNjAwLCJyb2xlIjoiYWRtaW4ifQ.wS6M9Zt3FZuXQeCJcXKxsOgQVYUOxU5xX9x-Kk1nGZo';

    var CLAIM_MEANINGS = {
        iss: 'Issuer - who created and signed this token',
        sub: 'Subject - who the token is about (usually a user id)',
        aud: 'Audience - who the token is intended for',
        exp: 'Expiration time - token is invalid after this',
        nbf: 'Not before - token is invalid until this',
        iat: 'Issued at - when the token was created',
        jti: 'JWT ID - unique identifier for this token'
    };

    var TIME_CLAIMS = ['exp', 'nbf', 'iat', 'auth_time', 'updated_at'];

    var lastParts = null;

    function $(id) { return document.getElementById(id); }

    /* Base64URL -> UTF-8 string */
    function b64urlDecode(str) {
        var b64 = str.replace(/-/g, '+').replace(/_/g, '/');
        while (b64.length % 4) b64 += '=';

        var binary = atob(b64);
        var bytes = new Uint8Array(binary.length);
        for (var i = 0; i < binary.length; i++) bytes[i] = binary.charCodeAt(i);

        return new TextDecoder('utf-8').decode(bytes);
    }

    function fmtDate(seconds) {
        var d = new Date(seconds * 1000);
        if (isNaN(d.getTime())) return 'invalid date';
        return d.toISOString().replace('T', ' ').replace(/\.\d+Z$/, ' UTC');
    }

    function relative(seconds) {
        var diff = seconds * 1000 - Date.now();
        var abs = Math.abs(diff);
        var unit, value;

        if (abs < 60000) { value = Math.round(abs / 1000); unit = 'second'; }
        else if (abs < 3600000) { value = Math.round(abs / 60000); unit = 'minute'; }
        else if (abs < 86400000) { value = Math.round(abs / 3600000); unit = 'hour'; }
        else { value = Math.round(abs / 86400000); unit = 'day'; }

        var plural = value === 1 ? '' : 's';
        return diff < 0
            ? value + ' ' + unit + plural + ' ago'
            : 'in ' + value + ' ' + unit + plural;
    }

    function renderParts(parts) {
        var el = $('jwtParts');
        el.style.display = 'block';
        el.innerHTML = '<span class="jwt-h">' + Tool.esc(parts[0]) + '</span>'
                     + '<span class="jwt-dot">.</span>'
                     + '<span class="jwt-payload">' + Tool.esc(parts[1]) + '</span>'
                     + (parts.length > 2
                        ? '<span class="jwt-dot">.</span><span class="jwt-sig">' + Tool.esc(parts[2]) + '</span>'
                        : '');
    }

    function renderSummary(payload, header) {
        var box = $('claimSummary');
        var chips = [];

        chips.push('<span class="tool-chip">alg: ' + Tool.esc(header.alg || 'none') + '</span>');
        if (header.typ) chips.push('<span class="tool-chip">typ: ' + Tool.esc(header.typ) + '</span>');
        if (header.kid) chips.push('<span class="tool-chip">kid: ' + Tool.esc(header.kid) + '</span>');

        var now = Date.now() / 1000;

        if (typeof payload.exp === 'number') {
            chips.push(payload.exp < now
                ? '<span class="tool-chip err">EXPIRED ' + Tool.esc(relative(payload.exp)) + '</span>'
                : '<span class="tool-chip ok">VALID - expires ' + Tool.esc(relative(payload.exp)) + '</span>');
        } else {
            chips.push('<span class="tool-chip warn">NO EXPIRY CLAIM</span>');
        }

        if (typeof payload.nbf === 'number' && payload.nbf > now) {
            chips.push('<span class="tool-chip warn">NOT YET VALID</span>');
        }

        if (header.alg === 'none') {
            chips.push('<span class="tool-chip err">UNSIGNED TOKEN</span>');
        }

        box.innerHTML = chips.join(' ');
    }

    function renderClaims(payload) {
        var body = $('claimsBody');
        var keys = Object.keys(payload);

        if (!keys.length) {
            body.innerHTML = '<tr><td colspan="3" style="color:#405060;">Payload has no claims.</td></tr>';
            return;
        }

        body.innerHTML = keys.map(function (k) {
            var v = payload[k];
            var raw = typeof v === 'object' ? JSON.stringify(v) : String(v);
            var meaning = CLAIM_MEANINGS[k] || 'Custom claim';

            if (TIME_CLAIMS.indexOf(k) !== -1 && typeof v === 'number') {
                meaning = fmtDate(v) + ' (' + relative(v) + ')';
            }

            return '<tr><td class="key">' + Tool.esc(k) + '</td>'
                 + '<td>' + Tool.esc(raw) + '</td>'
                 + '<td class="val">' + Tool.esc(meaning) + '</td></tr>';
        }).join('');
    }

    function decode() {
        var raw = $('jwtInput').value.trim().replace(/^Bearer\s+/i, '');

        if (!raw) {
            $('jwtParts').style.display = 'none';
            $('headerOut').textContent = 'Decoded header appears here...';
            $('payloadOut').textContent = 'Decoded payload appears here...';
            $('claimSummary').innerHTML = '';
            $('claimsBody').innerHTML = '<tr><td colspan="3" style="color:#405060;">Decode a token to see its claims.</td></tr>';
            lastParts = null;
            return;
        }

        var parts = raw.split('.');

        if (parts.length < 2) {
            Tool.msg('Not a JWT - expected at least two dot-separated segments', 'error');
            return;
        }

        try {
            var header = JSON.parse(b64urlDecode(parts[0]));
            var payload = JSON.parse(b64urlDecode(parts[1]));

            $('headerOut').textContent = JSON.stringify(header, null, 2);
            $('payloadOut').textContent = JSON.stringify(payload, null, 2);

            renderParts(parts);
            renderSummary(payload, header);
            renderClaims(payload);

            lastParts = parts;
        } catch (err) {
            Tool.msg('Could not decode token: ' + err.message, 'error');
            $('headerOut').textContent = 'Error: ' + err.message;
            lastParts = null;
        }
    }

    function verify() {
        var secret = $('secretInput').value;
        var box = $('verifyResult');

        if (!lastParts || lastParts.length < 3) {
            box.innerHTML = '<div class="tool-msg tool-msg-err show">Decode a complete three-part token first.</div>';
            return;
        }

        if (!secret) {
            box.innerHTML = '<div class="tool-msg tool-msg-err show">Enter the shared secret.</div>';
            return;
        }

        var header;
        try {
            header = JSON.parse(b64urlDecode(lastParts[0]));
        } catch (e) {
            box.innerHTML = '<div class="tool-msg tool-msg-err show">Malformed header.</div>';
            return;
        }

        var map = { HS256: 'SHA-256', HS384: 'SHA-384', HS512: 'SHA-512' };
        var hash = map[header.alg];

        if (!hash) {
            box.innerHTML = '<div class="tool-msg tool-msg-warn show">Algorithm "'
                + Tool.esc(header.alg || 'none')
                + '" is not an HMAC algorithm. Only HS256/HS384/HS512 can be verified with a shared secret.</div>';
            return;
        }

        var enc = new TextEncoder();
        var data = enc.encode(lastParts[0] + '.' + lastParts[1]);

        crypto.subtle.importKey('raw', enc.encode(secret), { name: 'HMAC', hash: hash }, false, ['sign'])
            .then(function (key) { return crypto.subtle.sign('HMAC', key, data); })
            .then(function (sig) {
                var bytes = new Uint8Array(sig);
                var binary = '';
                for (var i = 0; i < bytes.length; i++) binary += String.fromCharCode(bytes[i]);

                var expected = btoa(binary)
                    .replace(/\+/g, '-')
                    .replace(/\//g, '_')
                    .replace(/=+$/, '');

                box.innerHTML = expected === lastParts[2]
                    ? '<div class="tool-msg tool-msg-ok show">Signature is VALID for this secret (' + Tool.esc(header.alg) + ').</div>'
                    : '<div class="tool-msg tool-msg-err show">Signature does NOT match. Wrong secret, or the token was altered.</div>';
            })
            .catch(function (err) {
                box.innerHTML = '<div class="tool-msg tool-msg-err show">Verification failed: ' + Tool.esc(err.message) + '</div>';
            });
    }

    Tool.ready(function () {
        $('jwtInput').addEventListener('input', Tool.debounce(decode, 200));
        $('btnDecode').addEventListener('click', decode);
        $('btnVerify').addEventListener('click', verify);

        $('btnSample').addEventListener('click', function () {
            $('jwtInput').value = SAMPLE;
            $('secretInput').value = 'zcom-studios-demo-secret';
            decode();
            Tool.msg('Sample token loaded - the demo secret is pre-filled below');
        });

        $('btnClear').addEventListener('click', function () {
            $('jwtInput').value = '';
            $('secretInput').value = '';
            $('verifyResult').innerHTML = '';
            decode();
            Tool.msg('Cleared');
        });

        $('btnCopyPayload').addEventListener('click', function () { Tool.copyEl('payloadOut', 'Payload copied'); });
        $('btnCopyHeader').addEventListener('click', function () { Tool.copyEl('headerOut', 'Header copied'); });
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
