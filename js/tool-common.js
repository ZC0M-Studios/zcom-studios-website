/* ========================================================
    //ANCHOR [TOOL_COMMON_JS]
    FUNCTION: Shared Tool Page Utilities
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Small helper library shared by every /tools/*.php page.
                 Exposes window.Tool with messaging, clipboard, download,
                 escaping and debounce helpers. No dependencies.
    UniqueID: 900110
=========================================================== */
(function (window, document) {
    'use strict';

    var msgTimer = null;

    /* ----------------------------------------------------
        Show a transient status message in #message
        (or any element id passed as third argument).
    ---------------------------------------------------- */
    function msg(text, type, targetId) {
        var el = document.getElementById(targetId || 'message');
        if (!el) return;

        var cls = 'tool-msg show ';
        if (type === 'error') cls += 'tool-msg-err';
        else if (type === 'warn') cls += 'tool-msg-warn';
        else cls += 'tool-msg-ok';

        el.className = cls;
        el.textContent = text;

        if (msgTimer) clearTimeout(msgTimer);
        msgTimer = setTimeout(function () {
            el.className = 'tool-msg';
        }, 4000);
    }

    /* ----------------------------------------------------
        Copy arbitrary text to the clipboard, with a
        fallback for non-secure contexts (plain http).
    ---------------------------------------------------- */
    function copy(text, okMessage) {
        if (!text) {
            msg('Nothing to copy', 'error');
            return;
        }

        var done = function () { msg(okMessage || 'Copied to clipboard'); };
        var fail = function () { msg('Copy failed - select and copy manually', 'error'); };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done).catch(fail);
            return;
        }

        // Fallback: hidden textarea + execCommand
        try {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            done();
        } catch (e) {
            fail();
        }
    }

    /* ----------------------------------------------------
        Copy the text content of an element by id.
    ---------------------------------------------------- */
    function copyEl(id, okMessage) {
        var el = document.getElementById(id);
        copy(el ? (el.value !== undefined ? el.value : el.textContent) : '', okMessage);
    }

    /* ----------------------------------------------------
        Trigger a client-side file download.
    ---------------------------------------------------- */
    function download(filename, content, mime) {
        var blob = content instanceof Blob
            ? content
            : new Blob([content], { type: mime || 'text/plain;charset=utf-8' });
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
    }

    /* ----------------------------------------------------
        Escape a string for safe insertion into innerHTML.
    ---------------------------------------------------- */
    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    /* ----------------------------------------------------
        Debounce a function by `wait` milliseconds.
    ---------------------------------------------------- */
    function debounce(fn, wait) {
        var t = null;
        return function () {
            var ctx = this, args = arguments;
            clearTimeout(t);
            t = setTimeout(function () { fn.apply(ctx, args); }, wait || 200);
        };
    }

    /* ----------------------------------------------------
        Format a byte count as a human readable string.
    ---------------------------------------------------- */
    function bytes(n) {
        if (n === 0) return '0 B';
        var units = ['B', 'KB', 'MB', 'GB'];
        var i = Math.floor(Math.log(n) / Math.log(1024));
        i = Math.min(i, units.length - 1);
        return (n / Math.pow(1024, i)).toFixed(i === 0 ? 0 : 2) + ' ' + units[i];
    }

    /* ----------------------------------------------------
        Wire a drop zone + hidden file input to a callback.
    ---------------------------------------------------- */
    function fileDrop(zoneId, inputId, onFiles) {
        var zone = document.getElementById(zoneId);
        var input = document.getElementById(inputId);
        if (!zone || !input) return;

        zone.addEventListener('click', function () { input.click(); });

        input.addEventListener('change', function () {
            if (input.files && input.files.length) onFiles(input.files);
        });

        ['dragenter', 'dragover'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) {
                e.preventDefault();
                e.stopPropagation();
                zone.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) {
                e.preventDefault();
                e.stopPropagation();
                zone.classList.remove('dragover');
            });
        });

        zone.addEventListener('drop', function (e) {
            var files = e.dataTransfer && e.dataTransfer.files;
            if (files && files.length) onFiles(files);
        });
    }

    /* ----------------------------------------------------
        Run a callback once the DOM is ready.
    ---------------------------------------------------- */
    function ready(fn) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn);
        } else {
            fn();
        }
    }

    window.Tool = {
        msg: msg,
        copy: copy,
        copyEl: copyEl,
        download: download,
        esc: esc,
        debounce: debounce,
        bytes: bytes,
        fileDrop: fileDrop,
        ready: ready
    };
})(window, document);
