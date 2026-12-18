<link rel="icon" type="image/svg+xml" href="{{ asset('vendor/simo-services/images/logo-mark.svg') }}" />
<link rel="icon" type="image/png" href="{{ asset('vendor/simo-services/images/logo-mark.png') }}" />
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
