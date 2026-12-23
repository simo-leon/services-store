<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link rel="icon" type="image/svg+xml" href="{{ asset('vendor/simo-services/images/logo-mark.svg'?v=20261223b') }}" />
<link rel="icon" type="image/png" href="{{ asset('vendor/simo-services/images/logo-mark.png'?v=20261223b') }}" />
<link rel="stylesheet" href="{{ asset('vendor/simo-services/css/brand.css') }}?v={{ file_exists(public_path('vendor/simo-services/css/brand.css')) ? filemtime(public_path('vendor/simo-services/css/brand.css')) : '1' }}" />
<meta name="theme-color" content="#0a0a0a" />
<meta property="og:site_name" content="Squidlux" />

{{--
    Prices must render with Western (Latin) digits even in the Arabic
    locale. The storefront JavaScript formats prices from the
    content-language meta tag, and plain `ar` makes Intl use Eastern
    Arabic digits. Switching the tag to `ar-u-nu-latn` (same language,
    Latin numbering system) makes the JavaScript formatter use Western
    digits; Arabic text, `lang="ar"` and RTL are untouched. This runs
    inline in <head>, before the deferred shop bundle executes.
--}}
<script>
    (function () {
        var meta = document.querySelector('meta[http-equiv="content-language"]');

        if (meta && meta.content === 'ar') {
            meta.setAttribute('content', 'ar-u-nu-latn');
        }
    })();
</script>

{{-- Global scroll-reveal: .simo-reveal cards exist on pillar/service
     pages too, not only the home — without this they stayed
     opacity:0 forever (black empty pages, 2026-12-18). --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var items = document.querySelectorAll('.simo-reveal:not(.in)');

        if (! items.length) {
            return;
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || ! ('IntersectionObserver' in window)) {
            items.forEach(function (item) { item.classList.add('in'); });

            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        items.forEach(function (item) { observer.observe(item); });
    });
</script>

{{-- Site-wide 3D tilt (2026-12-23): light CSS-3D, no WebGL. Skips forms,
     checkout/cart, header/footer; respects reduced motion and save-data. --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        if (! window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            return;
        }

        if (navigator.connection && navigator.connection.saveData) {
            return;
        }

        if (/\/(checkout|cart)(\/|$)/.test(window.location.pathname)) {
            return;
        }

        var selector = '.simo-reveal, .simo-real-card, .simo-step-card, .simo-why-card, .simo-trust-item, .simo-stat-card, .simo-guide-card, .simo-shop-cat, .simo-catalogue-item > article';
        var active = null;
        var frame = null;

        document.addEventListener('pointermove', function (event) {
            var card = event.target.closest(selector);

            if (card && (card.closest('form, header, footer') || card.querySelector('input, select, textarea'))) {
                card = null;
            }

            if (active && active !== card) {
                active.classList.remove('simo-tilting');
                active.style.transform = '';
                active = null;
            }

            if (! card || frame) {
                return;
            }

            var clientX = event.clientX;
            var clientY = event.clientY;

            frame = requestAnimationFrame(function () {
                frame = null;

                var rect = card.getBoundingClientRect();

                if (! rect.width || ! rect.height) {
                    return;
                }

                var x = (clientX - rect.left) / rect.width - 0.5;
                var y = (clientY - rect.top) / rect.height - 0.5;
                var max = window.innerWidth < 768 ? 6 : 10;

                active = card;
                card.classList.add('simo-tilting');
                card.style.transform = 'rotateY(' + (x * max) + 'deg) rotateX(' + (-y * max * 0.8) + 'deg) translateZ(12px)';
                card.style.setProperty('--shx', (-x * 26) + 'px');
                card.style.setProperty('--shy', (18 - y * 14) + 'px');
            });
        }, { passive: true });

        document.addEventListener('pointerleave', function () {
            if (active) {
                active.classList.remove('simo-tilting');
                active.style.transform = '';
                active = null;
            }
        });
    });
</script>

{{-- Performance: pause infinite 3D/marquee animations when the tab is
     hidden or the hero is off-screen, so scrolling stays light. --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var root = document.documentElement;

        function sync() {
            root.classList.toggle('simo-anim-paused', document.hidden);
        }

        document.addEventListener('visibilitychange', sync);
        sync();

        var hero = document.querySelector('.simo-neon-hero, .simo-offerbar');

        if (hero && 'IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                root.classList.toggle('simo-hero-offscreen', ! entries[0].isIntersecting);
            }, { rootMargin: '120px' }).observe(hero);
        }
    });
</script>
