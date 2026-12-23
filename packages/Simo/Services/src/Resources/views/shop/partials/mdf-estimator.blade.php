@php
    $mdfEstWhatsapp = \Simo\Services\Support\PhoneHelper::businessConfig()['whatsapp'];

    $mdfEstServices = [
        'habillage-mural-mdf' => ['min' => 1725, 'max' => 1725, 'width' => 350, 'height' => 280],
        'placard-sur-mesure' => ['min' => 2000, 'max' => 2000, 'width' => 300, 'height' => 260],
        'dressing-sur-mesure' => ['min' => 1199, 'max' => 2990, 'width' => 300, 'height' => 260],
        'meuble-tv-sur-mesure' => ['min' => 1100, 'max' => 1250, 'width' => 350, 'height' => 280],
    ];

    $mdfEstDefault = $mdfEstDefault ?? 'habillage-mural-mdf';

    if (! isset($mdfEstServices[$mdfEstDefault])) {
        $mdfEstDefault = 'habillage-mural-mdf';
    }

    $mdfEstNames = collect($mdfEstServices)->mapWithKeys(fn ($rates, $slug) => [
        $slug => trans('simo-services::app.shop.mdf-estimator.services.'.$slug),
    ])->all();
@endphp

<section class="simo-mdf-est" data-mdf-est aria-label="@lang('simo-services::app.shop.mdf-estimator.title')">
    <h2 class="simo-mdf-est-title">📐 @lang('simo-services::app.shop.mdf-estimator.title')</h2>

    <p class="simo-mdf-est-subtitle">@lang('simo-services::app.shop.mdf-estimator.subtitle')</p>

    <div class="simo-mdf-est-grid">
        <div class="simo-mdf-est-field simo-mdf-est-field-wide">
            <label>@lang('simo-services::app.shop.mdf-estimator.service-label')</label>

            <select data-mdf-est-service>
                @foreach ($mdfEstServices as $slug => $rates)
                    <option value="{{ $slug }}" @selected($slug === $mdfEstDefault)>
                        {{ $mdfEstNames[$slug] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="simo-mdf-est-field">
            <label>@lang('simo-services::app.shop.mdf-estimator.width-label')</label>

            <input type="number" inputmode="numeric" min="30" max="1000" step="1"
                value="{{ $mdfEstServices[$mdfEstDefault]['width'] }}" data-mdf-est-width />
        </div>

        <div class="simo-mdf-est-field">
            <label>@lang('simo-services::app.shop.mdf-estimator.height-label')</label>

            <input type="number" inputmode="numeric" min="30" max="400" step="1"
                value="{{ $mdfEstServices[$mdfEstDefault]['height'] }}" data-mdf-est-height />
        </div>
    </div>

    <div class="simo-mdf-est-result">
        <p class="simo-mdf-est-result-label">@lang('simo-services::app.shop.mdf-estimator.result-label')</p>

        <p class="simo-mdf-est-price" dir="ltr" data-mdf-est-price>--</p>

        <p class="simo-mdf-est-basis" data-mdf-est-basis></p>
    </div>

    @if ($mdfEstWhatsapp !== '')
        <a href="https://wa.me/{{ $mdfEstWhatsapp }}" target="_blank" rel="noopener"
            class="simo-mdf-est-cta" data-mdf-est-whatsapp>
            💬 @lang('simo-services::app.shop.mdf-estimator.whatsapp-cta')
        </a>
    @endif

    <p class="simo-mdf-est-note">@lang('simo-services::app.shop.mdf-estimator.note')</p>
</section>

@pushOnce('scripts')
    <script>
        (function () {
            const rates = @json($mdfEstServices);
            const names = @json($mdfEstNames);
            const whatsappNumber = @json($mdfEstWhatsapp);
            const basisTemplate = @json(trans('simo-services::app.shop.mdf-estimator.basis'));
            const basisRangeTemplate = @json(trans('simo-services::app.shop.mdf-estimator.basis-range'));
            const messageTemplate = @json(trans('simo-services::app.shop.mdf-estimator.whatsapp-message'));
            const invalidLabel = @json(trans('simo-services::app.shop.mdf-estimator.invalid'));

            function formatMoney(val) {
                return new Intl.NumberFormat('fr-FR').format(Math.round(val / 50) * 50) + ' DH';
            }

            function recalculate(root) {
                const serviceEl = root.querySelector('[data-mdf-est-service]');
                const widthEl = root.querySelector('[data-mdf-est-width]');
                const heightEl = root.querySelector('[data-mdf-est-height]');
                const priceEl = root.querySelector('[data-mdf-est-price]');
                const basisEl = root.querySelector('[data-mdf-est-basis]');
                const whatsappEl = root.querySelector('[data-mdf-est-whatsapp]');

                if (! serviceEl || ! widthEl || ! heightEl || ! priceEl) {
                    return;
                }

                const rate = rates[serviceEl.value];
                const width = Number(widthEl.value);
                const height = Number(heightEl.value);
                const valid = rate && width >= 30 && width <= 1000 && height >= 30 && height <= 400;

                if (! valid) {
                    priceEl.textContent = '--';

                    if (basisEl) {
                        basisEl.textContent = invalidLabel;
                    }

                    return;
                }

                const area = (width / 100) * (height / 100);
                const totalMin = area * rate.min;
                const totalMax = area * rate.max;
                const priceText = totalMin === totalMax
                    ? formatMoney(totalMin)
                    : formatMoney(totalMin) + ' – ' + formatMoney(totalMax);

                priceEl.textContent = priceText;

                if (basisEl) {
                    basisEl.textContent = (rate.min === rate.max ? basisTemplate : basisRangeTemplate)
                        .replace(':rate', new Intl.NumberFormat('fr-FR').format(rate.min))
                        .replace(':rateMax', new Intl.NumberFormat('fr-FR').format(rate.max))
                        .replace(':area', area.toFixed(2).replace('.', ','));
                }

                if (whatsappEl && whatsappNumber) {
                    const message = messageTemplate
                        .replace(':service', names[serviceEl.value] || serviceEl.value)
                        .replace(':width', String(width))
                        .replace(':height', String(height))
                        .replace(':price', priceText);

                    whatsappEl.href = 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(message);
                }
            }

            function recalculateAll() {
                document.querySelectorAll('[data-mdf-est]').forEach(recalculate);
            }

            document.addEventListener('input', function (event) {
                const root = event.target && event.target.closest ? event.target.closest('[data-mdf-est]') : null;

                if (root) {
                    recalculate(root);
                }
            });

            document.addEventListener('change', function (event) {
                const root = event.target && event.target.closest ? event.target.closest('[data-mdf-est]') : null;

                if (! root) {
                    return;
                }

                if (event.target.hasAttribute('data-mdf-est-service')) {
                    const rate = rates[event.target.value];
                    const widthEl = root.querySelector('[data-mdf-est-width]');
                    const heightEl = root.querySelector('[data-mdf-est-height]');

                    if (rate && widthEl && heightEl) {
                        widthEl.value = rate.width;
                        heightEl.value = rate.height;
                    }
                }

                recalculate(root);
            });

            recalculateAll();

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function () {
                    setTimeout(recalculateAll, 0);
                });
            } else {
                setTimeout(recalculateAll, 0);
            }
        })();
    </script>
@endPushOnce
