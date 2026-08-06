/* ZCMS site-wide helpers: back-to-top button + "/" search hotkey.
   Vanilla JS, no dependencies. Loaded on every page via inc/footer.php. */
(function () {
    'use strict';

    var reduced = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---- back to top ---- */
    var top = document.querySelector('.zl-top');
    if (top) {
        var onScroll = function () {
            top.hidden = (window.scrollY || document.documentElement.scrollTop) < 600;
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        top.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
        });
    }

    /* ---- "/" focuses search (or navigates to it) ---- */
    document.addEventListener('keydown', function (ev) {
        if (ev.key !== '/' || ev.ctrlKey || ev.metaKey || ev.altKey) return;
        var t = ev.target;
        var tag = t && t.tagName;
        if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' ||
            (t && t.isContentEditable)) return;
        ev.preventDefault();
        var box = document.getElementById('zl-search-input');
        if (box) box.focus();
        else window.location.href = '/search.php';
    });
})();
