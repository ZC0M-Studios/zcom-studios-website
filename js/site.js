/* Site helpers: live search results and the "/" shortcut. No dependencies.
   The finder is a normal GET form, so search still works without this file. */
(function () {
    'use strict';

    var form = document.querySelector('[data-finder]');
    var input = form && form.querySelector('input[type="search"]');

    document.addEventListener('keydown', function (ev) {
        if (ev.key !== '/' || ev.ctrlKey || ev.metaKey || ev.altKey) return;
        var t = ev.target;
        if (/^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName) || t.isContentEditable) return;
        ev.preventDefault();
        if (input) input.focus();
        else window.location.href = '/search.php';
    });

    if (!input) return;

    var limit = parseInt(form.getAttribute('data-finder'), 10) || 6;
    var status = form.querySelector('[data-finder-status]');
    var page = document.querySelector('[data-finder-results]');
    var box = page;
    if (!box) { // no results area on this page: open a panel under the field
        box = document.createElement('div');
        box.className = 'finder-panel';
        box.hidden = true;
        form.appendChild(box);
    }

    var index = null;
    var timer = null;

    function load() {
        if (!index) {
            index = fetch('/search.php?format=json').then(function (r) {
                if (!r.ok) throw new Error(r.status);
                return r.json();
            }).catch(function () { index = null; return null; });
        }
        return index;
    }

    function el(tag, text, cls) {
        var n = document.createElement(tag);
        if (text) n.textContent = text;
        if (cls) n.className = cls;
        return n;
    }

    function search(items, q) {
        var words = q.toLowerCase().split(/\s+/);
        return items.map(function (item) {
            var total = 0;
            for (var i = 0; i < words.length; i++) {
                var s = (item.title.toLowerCase().indexOf(words[i]) > -1 ? 3 : 0) +
                        (item.tags.join(' ').indexOf(words[i]) > -1 ? 2 : 0) +
                        (item.excerpt.toLowerCase().indexOf(words[i]) > -1 ? 1 : 0);
                if (!s) return null;
                total += s;
            }
            return { score: total, item: item };
        }).filter(Boolean).sort(function (a, b) {
            return b.score - a.score || (a.item.date < b.item.date ? 1 : -1);
        });
    }

    function run() {
        var q = input.value.trim();
        if (page && location.pathname === '/search.php') {
            history.replaceState(null, '', '/search.php' + (q ? '?q=' + encodeURIComponent(q) : ''));
        }
        if (!q) { box.textContent = ''; box.hidden = !page; status.textContent = ''; return; }
        load().then(function (items) {
            if (!items || q !== input.value.trim()) return;
            var hits = search(items, q);
            status.textContent = hits.length + (hits.length === 1 ? ' result' : ' results');
            box.textContent = '';
            box.hidden = false;
            if (!hits.length) {
                box.appendChild(el('p', 'No matches for "' + q + '". Try a shorter word.'));
                return;
            }
            var list = el('ul', '', 'mixed');
            hits.slice(0, limit).forEach(function (h) {
                var li = el('li');
                var a = el('a', h.item.title);
                a.href = h.item.url;
                li.appendChild(a);
                li.appendChild(el('span', h.item.label, 'note'));
                if (page) li.appendChild(el('p', h.item.excerpt));
                list.appendChild(li);
            });
            box.appendChild(list);
        });
    }

    input.addEventListener('focus', load, { once: true });
    input.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(run, 100); });
    if (!page) {
        form.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape') { box.hidden = true; input.focus(); }
        });
        document.addEventListener('click', function (ev) { if (!form.contains(ev.target)) box.hidden = true; });
        form.addEventListener('focusout', function (ev) {
            if (ev.relatedTarget && !form.contains(ev.relatedTarget)) box.hidden = true;
        });
        input.addEventListener('focus', function () { if (input.value.trim()) run(); });
    }
})();
