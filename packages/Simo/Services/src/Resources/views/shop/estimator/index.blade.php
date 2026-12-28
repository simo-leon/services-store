@php
    $cityPayloads = $cities->map(fn ($city) => [
        'slug' => $city->slug,
        'name' => $city->nameFor(),
        'min' => (int) $city->travel_fee_min,
        'max' => (int) $city->travel_fee_max,
    ])->values();
@endphp

@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.estimator.seo-title')" />
    <meta name="description" content="@lang('simo-services::app.shop.estimator.seo-description')" />
    <link rel="canonical" href="{{ route('simo.estimator.index') }}?locale={{ app()->getLocale() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Squidlux" />
    <meta property="og:title" content="@lang('simo-services::app.shop.estimator.seo-title')" />
    <meta property="og:description" content="@lang('simo-services::app.shop.estimator.seo-description')" />
    <meta property="og:url" content="{{ route('simo.estimator.index') }}?locale={{ app()->getLocale() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/hero.jpg?v=20261223b') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.estimator.seo-title')" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.estimator.seo-description')" />
    <meta name="twitter:image" content="{{ asset('vendor/simo-services/images/hero.jpg?v=20261223b') }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.estimator.index') }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.estimator.index') }}?locale=ar" />
    <link rel="alternate" hreflang="x-default" href="{{ route('simo.estimator.index') }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.estimator.index') }}?locale=en" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.estimator.seo-title')
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8 md:py-12">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.estimator.title')
        </h1>

        <p class="mt-3 text-base text-gray-600 dark:text-gray-300">
            @lang('simo-services::app.shop.estimator.subtitle')
        </p>

        <div class="mt-8 grid gap-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div>
                <label for="est-type" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.estimator.type-label')
                </label>

                <select id="est-type" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="electricite">@lang('simo-services::app.shop.estimator.types.electricite')</option>
                    <option value="mdf">@lang('simo-services::app.shop.estimator.types.mdf')</option>
                    <option value="climatisation">@lang('simo-services::app.shop.estimator.types.climatisation')</option>
                    <option value="salon">@lang('simo-services::app.shop.estimator.types.salon')</option>
                </select>
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label id="est-qty-label" for="est-qty" class="block text-sm font-medium text-gray-900 dark:text-white">
                        @lang('simo-services::app.shop.estimator.qty-label.electricite')
                    </label>

                    <span id="est-qty-value" class="text-sm font-bold text-amber-600">8</span>
                </div>

                <input id="est-qty" type="range" min="1" max="60" value="8" class="mt-2 w-full accent-amber-500" />
            </div>

            <div>
                <label for="est-city" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.reservations.form.city')
                </label>

                <select id="est-city" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    @foreach ($cities as $city)
                        <option value="{{ $city->slug }}">
                            {{ $city->nameFor() }} — {{ $city->travelFeeLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-700 dark:bg-gray-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-700 dark:text-amber-400">
                    @lang('simo-services::app.shop.estimator.result-label')
                </p>

                <p id="est-range" class="mt-1 text-3xl font-bold text-gray-900 dark:text-white" dir="ltr">
                    --
                </p>

                <p id="est-travel-note" class="mt-2 text-xs text-gray-600 dark:text-gray-300"></p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a id="est-book-link" href="{{ route('simo.reservations.create') }}" class="rounded-lg bg-amber-500 px-5 py-3 text-sm font-semibold text-white hover:bg-amber-600">
                    @lang('simo-services::app.shop.estimator.book-cta')
                </a>

                @include('simo-services::shop.partials.whatsapp-button')
            </div>

            <p class="text-xs text-gray-500 dark:text-gray-400">
                @lang('simo-services::app.shop.estimator.disclaimer')
            </p>
        </div>
    </div>

    {{--
        The shop mounts Vue on #app at DOMContentLoaded and re-renders the
        server HTML, which drops listeners attached to the pre-mount nodes.
        The slider therefore moved but nothing updated. Listeners are
        delegated on document (never replaced) and every handler looks
        its elements up fresh, and the initial calculation runs again
        after the mount.
    --}}
    @pushOnce('scripts')
        <script>
            (function () {
                const presets = @json($presets);
                const cities = @json($cityPayloads);
                const qtyLabels = {
                    electricite: @json(trans('simo-services::app.shop.estimator.qty-label.electricite')),
                    mdf: @json(trans('simo-services::app.shop.estimator.qty-label.mdf')),
                    climatisation: @json(trans('simo-services::app.shop.estimator.qty-label.climatisation')),
                    salon: @json(trans('simo-services::app.shop.estimator.qty-label.salon')),
                };
                const typeNames = {
                    electricite: @json(trans('simo-services::app.shop.estimator.types.electricite')),
                    mdf: @json(trans('simo-services::app.shop.estimator.types.mdf')),
                    climatisation: @json(trans('simo-services::app.shop.estimator.types.climatisation')),
                    salon: @json(trans('simo-services::app.shop.estimator.types.salon')),
                };
                const travelTemplate = @json(trans('simo-services::app.shop.estimator.travel-included'));
                const freeTravelLabel = @json(trans('simo-services::app.shop.cities.free-travel'));
                const bookBaseUrl = @json(route('simo.reservations.create'));

                function formatMoney(val) {
                    return new Intl.NumberFormat('fr-FR').format(Math.round(val)) + ' DH';
                }

                function syncType() {
                    const typeEl = document.getElementById('est-type');
                    const qtyEl = document.getElementById('est-qty');
                    const qtyLabelEl = document.getElementById('est-qty-label');

                    if (! typeEl || ! qtyEl) {
                        return;
                    }

                    const preset = presets[typeEl.value];

                    if (! preset) {
                        return;
                    }

                    qtyEl.min = preset.min_qty;
                    qtyEl.max = preset.max_qty;
                    qtyEl.value = preset.default_qty;

                    if (qtyLabelEl) {
                        qtyLabelEl.textContent = qtyLabels[typeEl.value];
                    }

                    recalculate();
                }

                function recalculate() {
                    const typeEl = document.getElementById('est-type');
                    const qtyEl = document.getElementById('est-qty');
                    const qtyValueEl = document.getElementById('est-qty-value');
                    const cityEl = document.getElementById('est-city');
                    const rangeEl = document.getElementById('est-range');
                    const travelNoteEl = document.getElementById('est-travel-note');
                    const bookLinkEl = document.getElementById('est-book-link');

                    if (! typeEl || ! qtyEl || ! rangeEl) {
                        return;
                    }

                    const preset = presets[typeEl.value];

                    if (! preset) {
                        return;
                    }

                    const qty = Number(qtyEl.value || preset.default_qty);
                    const city = (cityEl ? cities.find(c => c.slug === cityEl.value) : null) || { slug: '', name: '', min: 0, max: 0 };

                    if (qtyValueEl) {
                        qtyValueEl.textContent = String(qty);
                    }

                    const totalMin = preset.base_min + (qty * preset.min_unit) + city.min;
                    const totalMax = preset.base_max + (qty * preset.max_unit) + city.max;

                    rangeEl.textContent = formatMoney(totalMin) + ' – ' + formatMoney(totalMax);

                    if (travelNoteEl) {
                        const travelText = city.max === 0
                            ? freeTravelLabel
                            : (city.min + ' – ' + city.max + ' DH');
                        travelNoteEl.textContent = travelTemplate.replace(':city', city.name).replace(':fee', travelText);
                    }

                    if (bookLinkEl) {
                        const params = new URLSearchParams();

                        if (preset.service_slug) {
                            params.set('service', preset.service_slug);
                        }

                        if (city.slug) {
                            params.set('city', city.slug);
                        }

                        params.set('notes', typeNames[typeEl.value] + ' (' + qty + ') — ' + rangeEl.textContent);
                        bookLinkEl.href = bookBaseUrl + '?' + params.toString();
                    }
                }

                document.addEventListener('input', function (event) {
                    if (event.target && event.target.id === 'est-qty') {
                        recalculate();
                    }
                });

                document.addEventListener('change', function (event) {
                    if (! event.target) {
                        return;
                    }

                    if (event.target.id === 'est-type') {
                        syncType();
                    }

                    if (event.target.id === 'est-city') {
                        recalculate();
                    }
                });

                syncType();

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function () {
                        setTimeout(syncType, 0);
                    });
                } else {
                    setTimeout(syncType, 0);
                }
            })();
        </script>
    @endPushOnce
</x-shop::layouts>
