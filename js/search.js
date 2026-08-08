/* ZCMS client-side search. Fetches the curated JSON index from
   /search.php?format=json once, then scores matches as the user types:
   title hit x3, tag hit x2, excerpt hit x1. Vanilla JS, no dependencies. */
(function () {
    'use strict';

    var input = document.getElementById('zl-search-input');
    var list = document.getElementById('zl-search-results');
    var status = document.getElementById('zl-search-status');
    if (!input || !list) return;

    var index = null;
    var timer = null;

    function esc(s) {
        var d = document.createElement('div');
        d.textContent = s == null ? '' : String(s);
        return d.innerHTML;
    }

    function tokens(q) {
        return q.toLowerCase().split(/\s+/).filter(Boolean);
    }

    function score(item, toks) {
        var title = item.title.toLowerCase();
        var excerpt = (item.excerpt || '').toLowerCase();
        var tags = (item.tags || []).join(' ').toLowerCase();
        var total = 0;
        for (var i = 0; i < toks.length; i++) {
            var t = toks[i], s = 0;
            if (title.indexOf(t) !== -1) s += 3;
            if (tags.indexOf(t) !== -1) s += 2;
            if (excerpt.indexOf(t) !== -1) s += 1;
            if (s === 0) return 0; // every token must match somewhere
            total += s;
        }
        return total;
    }

    function render(results, q) {
        list.innerHTML = '';
        if (status) {
            status.textContent = q === '' ? '' :
                (results.length === 0 ? 'NO SIGNALS MATCH THAT QUERY.'
                    : results.length + ' SIGNAL' + (results.length === 1 ? '' : 'S') + ' FOUND.');
        }
        var html = '';
        for (var i = 0; i < Math.min(results.length, 30); i++) {
            var r = results[i].item;
            var tagLinks = '';
            for (var j = 0; j < (r.tags || []).length; j++) {
                tagLinks += ' <a class="zl-tag" href="/search.php?tag=' + encodeURIComponent(r.tags[j]) + '">' + esc(r.tags[j]) + '</a>';
            }
            html += '<li>' +
                '<a class="zl-sr-title" href="' + esc(r.url) + '">' + esc(r.title) + '</a>' +
                (r.excerpt ? '<p class="zl-sr-excerpt">' + esc(r.excerpt) + '</p>' : '') +
                '<p class="zl-sr-meta">' + esc(r.label.toUpperCase()) + ' — ' + esc(r.date) + '</p>' +
                (tagLinks ? '<div class="zl-tagrow">' + tagLinks + '</div>' : '') +
                '</li>';
        }
        list.innerHTML = html;
    }

    function run() {
        var q = input.value.trim();
        if (history.replaceState) {
            var url = q === '' ? location.pathname : location.pathname + '?q=' + encodeURIComponent(q);
            history.replaceState(null, '', url);
        }
        if (!index || q === '') { render([], q); return; }
        var toks = tokens(q);
        var results = [];
        for (var i = 0; i < index.length; i++) {
            var s = score(index[i], toks);
            if (s > 0) results.push({ score: s, item: index[i] });
        }
        results.sort(function (a, b) {
            return b.score - a.score || (a.item.date < b.item.date ? 1 : -1);
        });
        render(results, q);
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(run, 120);
    });

    fetch('/search.php?format=json')
        .then(function (r) { return r.json(); })
        .then(function (data) {
            index = data;
            var q = new URLSearchParams(location.search).get('q');
            if (q) { input.value = q; }
            run();
        })
        .catch(function () {
            if (status) status.textContent = 'SEARCH INDEX UNAVAILABLE.';
        });
})();
