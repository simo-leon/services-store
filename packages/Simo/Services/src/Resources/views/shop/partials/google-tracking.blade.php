@php
    $gtmId = trim((string) core()->getConfigData('general.services.google.gtm_id'));

    if (! preg_match('/^GTM-[A-Z0-9]+$/', $gtmId)) {
        $gtmId = '';
    }
@endphp

@if ($gtmId !== '')
    <script>
        (function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
            var f = d.getElementsByTagName(s)[0];
            var j = d.createElement(s);
            var dl = l !== 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', '{{ $gtmId }}');
    </script>
@endif

<script>
    (function () {
        if (window.__simoGoogleTracking) {
            return;
        }

        window.__simoGoogleTracking = true;
        window.dataLayer = window.dataLayer || [];

        var estimatorUsed = false;

        function pushEvent(name, extra) {
            var payload = {
                event: name,
                page_path: window.location.pathname,
                locale: document.documentElement.lang || '',
            };

            if (extra) {
                Object.keys(extra).forEach(function (key) {
                    payload[key] = extra[key];
                });
            }

            window.dataLayer.push(payload);
        }

        document.addEventListener('click', function (event) {
            var link = event.target && event.target.closest ? event.target.closest('a[href]') : null;

            if (! link) {
                return;
            }

            var href = link.getAttribute('href') || '';

            if (/^tel:/i.test(href)) {
                pushEvent('phone_click');

                return;
            }

            var host = '';

            try {
                host = new URL(href, window.location.href).hostname;
            } catch (e) {
                host = '';
            }

            if (host === 'wa.me' || host === 'api.whatsapp.com') {
                pushEvent('whatsapp_click');
            }
        }, true);

        document.addEventListener('change', function (event) {
            if (estimatorUsed || ! event.target || ! event.target.closest) {
                return;
            }

            var root = event.target.closest('[data-mdf-est]');

            if (! root) {
                return;
            }

            estimatorUsed = true;

            var serviceEl = root.querySelector('[data-mdf-est-service]');
            var extra = {};

            if (serviceEl && serviceEl.value) {
                extra.estimator_service = serviceEl.value;
            }

            pushEvent('estimator_use', extra);
        }, true);

        document.addEventListener('submit', function (event) {
            var form = event.target;

            if (! form || form.tagName !== 'FORM' || (form.method || '').toLowerCase() !== 'post') {
                return;
            }

            var path = '';

            try {
                path = new URL(form.action, window.location.href).pathname;
            } catch (e) {
                path = '';
            }

            var match = path.match(/\/(reservation|inquiries)\/?$/);

            if (match) {
                pushEvent('booking_submit', {
                    form_type: match[1] === 'reservation' ? 'reservation' : 'inquiry',
                });
            }
        }, true);
    })();
</script>
