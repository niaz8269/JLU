/* JLU Homepage JS (Phase 2 redesign)
   - Smooth anchor scrolling
   - Count-up animation for hero/stat numbers
   Carousel initialisers were removed because the redesigned homepage no
   longer uses Bootstrap carousels. */

/* ---- Measure header heights so the overlay nav lines up under the utility bar ---- */
(function () {
    function setHeaderVars() {
        var th = document.querySelector('.top-header'), bb = document.querySelector('.brand-bar');
        if (th) document.body.style.setProperty('--th-h', th.offsetHeight + 'px');
        if (bb && !bb.classList.contains('fixed')) document.body.style.setProperty('--bb-h', bb.offsetHeight + 'px');
    }
    setHeaderVars();
    document.addEventListener('DOMContentLoaded', setHeaderVars);
    window.addEventListener('load', setHeaderVars);
    window.addEventListener('resize', setHeaderVars);
})();

/* ---- Hero carousel: decode every slide image first, then start the fade, so slides never pop in ---- */
(function () {
    var hero = document.getElementById('heroCarousel');
    if (!hero) return;
    var slides = Array.prototype.slice.call(hero.querySelectorAll('.home-hero__bg'));
    function urlOf(el) {
        var d = el.getAttribute('data-bg');
        if (d) return d;
        var m = /url\(["']?([^"')]+)["']?\)/.exec(el.style.backgroundImage || '');
        return m ? m[1] : '';
    }
    function ready(el) {
        var u = urlOf(el);
        return new Promise(function (resolve) {
            if (!u) { resolve(); return; }
            var img = new Image();
            img.src = u;
            var done = function () {
                if (el.getAttribute('data-bg')) { el.style.backgroundImage = "url('" + u + "')"; el.removeAttribute('data-bg'); }
                resolve();
            };
            if (img.decode) { img.decode().then(done, done); } else { img.onload = done; img.onerror = done; }
        });
    }
    function start() {
        Promise.all(slides.map(ready)).then(function () {
            if (!window.bootstrap || !bootstrap.Carousel) return;
            var c = bootstrap.Carousel.getOrCreateInstance(hero, { interval: 6000, ride: false, pause: false, touch: true });
            c.cycle();
        });
    }
    // Start after the page has loaded so the first paint is not delayed.
    if (document.readyState === 'complete') { start(); }
    else { window.addEventListener('load', start); }
})();

document.addEventListener('DOMContentLoaded', function () {
    /* ---- Smooth scroll for in-page anchors ---- */
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var targetId = this.getAttribute('href');
            if (targetId === '#' || targetId.length < 2) return;
            var target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                window.scrollTo({ top: target.offsetTop - 100, behavior: 'smooth' });
            }
        });
    });

    /* ---- Count-up for [data-count] numbers ---- */
    var counters = document.querySelectorAll('[data-count]');
    if (counters.length && 'IntersectionObserver' in window) {
        var run = function (el) {
            var target = parseFloat(el.getAttribute('data-count')) || 0;
            var suffix = el.getAttribute('data-suffix') || '';
            var dur = 1200, start = null;
            var step = function (ts) {
                if (!start) start = ts;
                var p = Math.min((ts - start) / dur, 1);
                el.textContent = Math.floor(p * target).toLocaleString() + suffix;
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) { run(entry.target); io.unobserve(entry.target); }
            });
        }, { threshold: 0.4 });
        counters.forEach(function (c) { io.observe(c); });
    }
});
