<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Image Compressor & Converter";
$page_description = "Free online image compressor. Compress and resize JPG, PNG and WebP images in your browser with a live quality preview. No uploads, no file size limits.";
$page_keywords = "image compressor, compress images online, resize image, convert to webp, reduce image file size, image optimizer";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/image-compressor.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.img-item {
    display: grid;
    grid-template-columns: 96px 1fr auto;
    gap: 1rem;
    align-items: center;
    background: #101a28;
    border: 1px solid #2a4050;
    padding: 12px;
    margin-bottom: 8px;
}
.img-thumb {
    width: 96px;
    height: 72px;
    object-fit: cover;
    border: 1px solid #2a4050;
    background: #0a1018;
}
.img-name {
    font-family: "Share Tech Mono", monospace;
    font-size: 11px;
    color: #c8d8e8;
    word-break: break-all;
}
.img-meta {
    font-family: "Share Tech Mono", monospace;
    font-size: 10px;
    color: #506070;
    margin-top: 4px;
}
.img-saving { color: #5aa878; }
.img-growth { color: #c8a050; }
@media (max-width: 700px) {
    .img-item { grid-template-columns: 64px 1fr; }
    .img-item .img-actions { grid-column: 1 / -1; }
}
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [IMAGE_COMPRESSOR_TOOL]
    FUNCTION: Image Compressor & Converter Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Canvas-based client-side image compression, resizing and format conversion
    UniqueID: 900130
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Image Compressor'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">IMAGE COMPRESSOR</h1>
        <p class="lead text-muted">Compress, resize and convert images without uploading them</p>
    </section>

    <section class="tool-section">
        <div class="tool-dropzone" id="dropZone">
            DROP IMAGES HERE OR CLICK TO BROWSE<br>
            <span style="color:#405060;">JPG &middot; PNG &middot; WebP &middot; GIF &middot; BMP &mdash; multiple files supported</span>
        </div>
        <input type="file" id="fileInput" accept="image/*" multiple hidden>
    </section>

    <section class="tool-section">
        <div class="tool-grid-3">
            <div>
                <label class="tool-label" for="quality">Quality &mdash; <span id="qualityVal">80</span>%</label>
                <input type="range" id="quality" min="10" max="100" value="80" step="1" style="width:100%;">
            </div>
            <div>
                <label class="tool-label" for="format">Output Format</label>
                <select id="format" class="tool-select">
                    <option value="image/jpeg">JPEG</option>
                    <option value="image/webp" selected>WebP</option>
                    <option value="image/png">PNG (lossless)</option>
                </select>
            </div>
            <div>
                <label class="tool-label" for="maxWidth">Max Width (px, 0 = original)</label>
                <input type="number" id="maxWidth" class="tool-input" value="0" min="0" step="10">
            </div>
        </div>

        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnProcess">RECOMPRESS ALL</button>
            <button type="button" class="btn-scifi" id="btnDownloadAll">DOWNLOAD ALL</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
        </div>

        <div id="message" class="tool-msg"></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">RESULTS</h2>
        <div class="tool-stats">
            <div class="tool-stat"><div class="tool-stat-value" id="statCount">0</div><div class="tool-stat-label">Images</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statOriginal">0 B</div><div class="tool-stat-label">Original Total</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statCompressed">0 B</div><div class="tool-stat-label">Compressed Total</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statSaved">0%</div><div class="tool-stat-label">Saved</div></div>
        </div>
        <div id="imageList"></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">HOW TO USE</h2>
        <ul class="feature-list">
            <li>Drop one or more images onto the zone above, or click to browse</li>
            <li>Pick an output format &mdash; WebP usually beats JPEG by 25-35% at the same quality</li>
            <li>Drag the quality slider and hit "Recompress all" to compare results</li>
            <li>Set a max width to downscale oversized photos before compressing</li>
            <li>Download images individually, or use "Download all" for the whole batch</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Oversized images are the single biggest cause of slow page loads. This tool re-encodes them entirely in your browser using the Canvas API, so nothing is uploaded, there is no file size cap, and no server ever sees your photos. PNG output is lossless, so quality only applies to JPEG and WebP.</p>
        <p class="tool-hint">Note: re-encoding a PNG screenshot as JPEG or WebP is usually a large win, but re-encoding an already-compressed JPEG at high quality can produce a <em>larger</em> file. The results list flags that when it happens.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [IMAGE_COMPRESSOR_LOGIC]
    FUNCTION: Image Compressor Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Canvas re-encoding pipeline with resize, format conversion and batch download
    UniqueID: 900131
=========================================================== */
(function () {
    'use strict';

    var items = [];   // { file, name, originalSize, blob, width, height, url }
    var listEl, qualityEl, formatEl, maxWidthEl;

    function $(id) { return document.getElementById(id); }

    function extFor(mime) {
        if (mime === 'image/webp') return 'webp';
        if (mime === 'image/png') return 'png';
        return 'jpg';
    }

    /* Load a File into an HTMLImageElement */
    function loadImage(file) {
        return new Promise(function (resolve, reject) {
            var url = URL.createObjectURL(file);
            var img = new Image();
            img.onload = function () {
                URL.revokeObjectURL(url);
                resolve(img);
            };
            img.onerror = function () {
                URL.revokeObjectURL(url);
                reject(new Error('Could not decode ' + file.name));
            };
            img.src = url;
        });
    }

    /* Re-encode one image at the current settings */
    function compress(item) {
        return loadImage(item.file).then(function (img) {
            var maxW = parseInt(maxWidthEl.value, 10) || 0;
            var w = img.naturalWidth;
            var h = img.naturalHeight;

            if (maxW > 0 && w > maxW) {
                h = Math.round(h * (maxW / w));
                w = maxW;
            }

            var canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;

            var ctx = canvas.getContext('2d');
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';

            // JPEG has no alpha channel - flatten onto white to avoid black fringing
            if (formatEl.value === 'image/jpeg') {
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, w, h);
            }

            ctx.drawImage(img, 0, 0, w, h);

            return new Promise(function (resolve) {
                canvas.toBlob(function (blob) {
                    if (item.url) URL.revokeObjectURL(item.url);
                    item.blob = blob;
                    item.width = w;
                    item.height = h;
                    item.mime = formatEl.value;
                    item.url = URL.createObjectURL(blob);
                    resolve(item);
                }, formatEl.value, parseInt(qualityEl.value, 10) / 100);
            });
        });
    }

    function render() {
        if (!items.length) {
            listEl.innerHTML = '';
            updateStats();
            return;
        }

        listEl.innerHTML = items.map(function (item, i) {
            var pct = item.blob
                ? ((1 - item.blob.size / item.originalSize) * 100)
                : 0;
            var pctClass = pct >= 0 ? 'img-saving' : 'img-growth';
            var pctText = item.blob
                ? (pct >= 0 ? '-' : '+') + Math.abs(pct).toFixed(1) + '%'
                : 'processing...';

            return '<div class="img-item">'
                 + '<img class="img-thumb" src="' + (item.url || '') + '" alt="">'
                 + '<div>'
                 +   '<div class="img-name">' + Tool.esc(item.name) + '</div>'
                 +   '<div class="img-meta">'
                 +     Tool.bytes(item.originalSize) + ' &rarr; '
                 +     (item.blob ? Tool.bytes(item.blob.size) : '...') + ' '
                 +     '<span class="' + pctClass + '">' + pctText + '</span>'
                 +     (item.width ? ' &middot; ' + item.width + '&times;' + item.height + 'px' : '')
                 +   '</div>'
                 + '</div>'
                 + '<div class="img-actions">'
                 +   '<button type="button" class="btn-scifi btn-scifi-sm" data-dl="' + i + '">DOWNLOAD</button> '
                 +   '<button type="button" class="btn-scifi-danger btn-scifi-sm" data-rm="' + i + '">&times;</button>'
                 + '</div>'
                 + '</div>';
        }).join('');

        updateStats();
    }

    function updateStats() {
        var original = items.reduce(function (s, i) { return s + i.originalSize; }, 0);
        var compressed = items.reduce(function (s, i) { return s + (i.blob ? i.blob.size : 0); }, 0);

        $('statCount').textContent = items.length;
        $('statOriginal').textContent = Tool.bytes(original);
        $('statCompressed').textContent = Tool.bytes(compressed);
        $('statSaved').textContent = original
            ? ((1 - compressed / original) * 100).toFixed(1) + '%'
            : '0%';
    }

    function processAll() {
        if (!items.length) {
            Tool.msg('Add some images first', 'error');
            return;
        }

        Tool.msg('Compressing ' + items.length + ' image(s)...');

        Promise.all(items.map(compress))
            .then(function () {
                render();
                Tool.msg('Done - ' + items.length + ' image(s) compressed');
            })
            .catch(function (err) {
                Tool.msg(err.message, 'error');
                render();
            });
    }

    function addFiles(files) {
        var accepted = 0;

        Array.prototype.forEach.call(files, function (file) {
            if (!file.type.startsWith('image/')) return;
            items.push({
                file: file,
                name: file.name.replace(/\.[^.]+$/, ''),
                originalSize: file.size,
                blob: null,
                url: null
            });
            accepted++;
        });

        if (!accepted) {
            Tool.msg('No image files found in that selection', 'error');
            return;
        }

        processAll();
    }

    Tool.ready(function () {
        listEl = $('imageList');
        qualityEl = $('quality');
        formatEl = $('format');
        maxWidthEl = $('maxWidth');

        qualityEl.addEventListener('input', function () {
            $('qualityVal').textContent = qualityEl.value;
        });

        Tool.fileDrop('dropZone', 'fileInput', addFiles);

        $('btnProcess').addEventListener('click', processAll);

        $('btnDownloadAll').addEventListener('click', function () {
            var ready = items.filter(function (i) { return i.blob; });
            if (!ready.length) {
                Tool.msg('Nothing to download yet', 'error');
                return;
            }
            // Staggered so browsers do not block the burst of downloads
            ready.forEach(function (item, i) {
                setTimeout(function () {
                    Tool.download(item.name + '.' + extFor(item.mime), item.blob);
                }, i * 350);
            });
            Tool.msg('Downloading ' + ready.length + ' file(s)');
        });

        $('btnClear').addEventListener('click', function () {
            items.forEach(function (i) { if (i.url) URL.revokeObjectURL(i.url); });
            items = [];
            $('fileInput').value = '';
            render();
            Tool.msg('Cleared');
        });

        listEl.addEventListener('click', function (e) {
            var dl = e.target.getAttribute('data-dl');
            var rm = e.target.getAttribute('data-rm');

            if (dl !== null) {
                var item = items[parseInt(dl, 10)];
                if (item && item.blob) Tool.download(item.name + '.' + extFor(item.mime), item.blob);
            } else if (rm !== null) {
                var idx = parseInt(rm, 10);
                if (items[idx] && items[idx].url) URL.revokeObjectURL(items[idx].url);
                items.splice(idx, 1);
                render();
            }
        });
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
