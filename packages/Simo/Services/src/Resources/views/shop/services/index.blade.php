@php
    $business = \Simo\Services\Support\PhoneHelper::businessConfig();
@endphp

@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.hub.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.hub.description')" />
    <link rel="canonical" href="{{ url()->full() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $business['name'] }}" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.hub.title')" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.hub.description')" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/hero.jpg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.seo.hub.title')" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.seo.hub.description')" />
    <meta name="twitter:image" content="{{ asset('vendor/simo-services/images/hero.jpg') }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('shop.home.index') }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('shop.home.index') }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('shop.home.index') }}?locale=en" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.hub.title')
    </x-slot>

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => $business['name'],
            'description' => trans('simo-services::app.shop.seo.hub.description'),
            'telephone' => '+'.ltrim($business['whatsapp'] ?: $business['phone'], '+'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $business['address'],
                'addressLocality' => 'Casablanca',
                'addressCountry' => 'MA',
            ],
            'areaServed' => $cities->map(fn ($city) => $city->nameFor())->all(),
            ...($priceRange ? ['priceRange' => $priceRange] : []),
            'currenciesAccepted' => 'MAD',
            'paymentAccepted' => 'Cash',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>

    <div class="simo-home-3d mx-auto max-w-7xl px-4 py-6 md:py-10">
        <div class="simo-offerbar" aria-hidden="true">
            <div class="simo-offerbar-track">
                @for ($i = 0; $i < 2; $i++)
                    <span>⚡ @lang('simo-services::app.shop.common.devis-24h')</span>
                    <span>💵 @lang('simo-services::app.shop.common.no-payment')</span>
                    <span>🪵 @lang('simo-services::app.shop.categories.mdf')</span>
                    <span>🛋️ @lang('simo-services::app.shop.categories.salon')</span>
                    <span>🎨 @lang('simo-services::app.shop.categories.design')</span>
                    <span>💡 @lang('simo-services::app.shop.categories.electricite')</span>
                    <span>❄️ @lang('simo-services::app.shop.categories.climatisation')</span>
                    <span>📍 {{ $cities->count() }} @lang('simo-services::app.shop.hub.trust-cities')</span>
                @endfor
            </div>
        </div>

        <section class="simo-neon-hero">
            <div class="simo-hero-grid">
                <div>
                    <span class="simo-hero-kicker">
                        <span class="dot"></span>
                        Squidlux · {{ $business['address'] }}
                    </span>

                    <h1 class="simo-hero-title">
                        @lang('simo-services::app.shop.hub.title')
                    </h1>

                    <p class="simo-hero-lead">
                        @lang('simo-services::app.shop.hub.subtitle')
                    </p>

                    <div class="simo-hero-cta">
                        <a href="{{ route('simo.reservations.create') }}" class="simo-btn-volt">
                            @lang('simo-services::app.shop.hub.cta')
                        </a>

                        <a href="{{ route('simo.estimator.index') }}" class="simo-btn-ghost">
                            @lang('simo-services::app.shop.nav.estimator')
                        </a>

                        @include('simo-services::shop.partials.whatsapp-button')
                    </div>

                    <p class="simo-hero-note">
                        @lang('simo-services::app.shop.common.devis-24h') · @lang('simo-services::app.shop.common.no-payment')
                    </p>

                    <div class="simo-hero-stats">
                        <div>
                            <b>{{ $pillars->flatten()->count() }}</b>
                            <small>@lang('simo-services::app.shop.hub.trust-services')</small>
                        </div>

                        <div>
                            <b>{{ $cities->count() }}</b>
                            <small>@lang('simo-services::app.shop.hub.trust-cities')</small>
                        </div>

                        <div>
                            <b>{{ collect($shopCategories)->sum('count') }}</b>
                            <small>@lang('simo-services::app.shop.hub.trust-products')</small>
                        </div>
                    </div>
                </div>

                <div class="simo-holo" data-simo-holo>
                    <div class="simo-holo-beam"></div>
                    <div class="simo-holo-base"></div>

                    <span class="simo-chip-float simo-chip-a">🪵 @lang('simo-services::app.shop.categories.mdf')</span>
                    <span class="simo-chip-float simo-chip-b">🛋️ @lang('simo-services::app.shop.categories.salon')</span>
                    <span class="simo-chip-float simo-chip-c">🎨 @lang('simo-services::app.shop.categories.design')</span>

                    @foreach ([[12, 5, 7, 0], [30, 4, 9, 2], [55, 6, 8, 1], [72, 4, 10, 3], [86, 5, 7.5, 1.5], [42, 3, 11, 4]] as $particle)
                        <span
                            class="simo-particle"
                            style="inset-inline-start: {{ $particle[0] }}%; bottom: 12%; width: {{ $particle[1] }}px; height: {{ $particle[1] }}px; animation-duration: {{ $particle[2] }}s; animation-delay: {{ $particle[3] }}s;"
                        ></span>
                    @endforeach

                    <div class="simo-holo-tilt" data-simo-holo-tilt>
                        <div class="simo-holo-rings">
                            <span class="simo-ring r1"></span>
                            <span class="simo-ring r2"></span>
                            <span class="simo-ring r3"></span>
                        </div>

                        <div class="simo-holo-cylinder">
                            @foreach (['mdf', 'salon', 'design', 'electricite', 'climatisation', 'industrie', 'maintenance', 'piscines'] as $index => $category)
                                <a
                                    href="{{ route('simo.services.pillar.'.$category) }}"
                                    class="simo-holo-card {{ $index < 3 ? 'simo-holo-priority' : 'simo-holo-secondary' }}"
                                    style="transform: rotateY({{ $index * 45 }}deg) translateZ(var(--radius));"
                                >
                                    <img
                                        src="{{ asset('vendor/simo-services/images/'.\Simo\Services\Models\Service::HOLOGRAM_IMAGES[$category]) }}"
                                        alt="@lang('simo-services::app.shop.categories.'.$category)"
                                        loading="{{ $index < 3 ? 'eager' : 'lazy' }}" decoding="async" @if ($index === 0) fetchpriority="high" @endif
                                    />
                                    <span class="hc-name">@lang('simo-services::app.shop.categories.'.$category)</span>
                                    <span class="hc-count">{{ $pillars[$category]->count() }} @lang('simo-services::app.shop.nav.services')</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="mt-6 grid grid-cols-3 gap-3">
            <div class="simo-stat-card rounded-xl border border-gray-200 bg-white px-3 py-4 text-center dark:border-gray-700 dark:bg-gray-800">
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $pillars->flatten()->count() }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.hub.trust-services')</p>
            </div>

            <div class="simo-stat-card rounded-xl border border-gray-200 bg-white px-3 py-4 text-center dark:border-gray-700 dark:bg-gray-800">
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $cities->count() }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.hub.trust-cities')</p>
            </div>

            <div class="simo-stat-card rounded-xl border border-gray-200 bg-white px-3 py-4 text-center dark:border-gray-700 dark:bg-gray-800">
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ collect($shopCategories)->sum('count') }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.hub.trust-products')</p>
            </div>
        </div>


        <section class="simo-trust-strip" aria-label="@lang('simo-services::app.shop.hub.why-title')">
            <div class="simo-trust-item"><span class="simo-trust-icon" aria-hidden="true">📐</span>@lang('simo-services::app.shop.hub.trust-sur-mesure')</div>
            <div class="simo-trust-item"><span class="simo-trust-icon" aria-hidden="true">💬</span>@lang('simo-services::app.shop.hub.trust-devis')</div>
            <div class="simo-trust-item"><span class="simo-trust-icon" aria-hidden="true">🛠️</span>@lang('simo-services::app.shop.hub.trust-install')</div>
            <div class="simo-trust-item"><span class="simo-trust-icon" aria-hidden="true">📍</span>@lang('simo-services::app.shop.hub.trust-base')</div>
        </section>

        <section class="mt-12 md:mt-16" id="realisations">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.realisations-title')
            </h2>

            <p class="mt-2 max-w-2xl text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-services::app.shop.hub.realisations-subtitle')
            </p>

            <div class="simo-real-grid">
                @foreach ([
                    ['saad/mdf-habillage.jpg', 'realisation-habillage', 'simo.services.pillar.mdf'],
                    ['saad/mdf-placard.jpg', 'realisation-placard', 'simo.services.pillar.mdf'],
                    ['saad/salon-premium.jpg', 'realisation-salon-premium', 'simo.services.pillar.salon'],
                    ['saad/salon-confort.jpg', 'realisation-salon-confort', 'simo.services.pillar.salon'],
                ] as $realisation)
                    <a href="{{ route($realisation[2]) }}" class="simo-real-card">
                        <img src="{{ asset('vendor/simo-services/images/'.$realisation[0]) }}" alt="@lang('simo-services::app.shop.hub.'.$realisation[1])" loading="lazy" decoding="async" />
                        <div class="simo-real-body">
                            <h3>@lang('simo-services::app.shop.hub.'.$realisation[1])</h3>
                            <p>@lang('simo-services::app.shop.hub.'.$realisation[1].'-text')</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        @include('simo-services::shop.partials.mdf-estimator')

        <section class="simo-flagship mt-10 overflow-hidden rounded-2xl border border-amber-200 bg-amber-50 dark:border-amber-800 dark:bg-amber-950/40 md:mt-14">
            <div class="grid md:grid-cols-2">
                <img src="{{ asset('vendor/simo-services/images/saad/design-home.jpg') }}" alt="@lang('simo-services::app.shop.hub.design')" class="simo-hero-img w-full object-cover" loading="lazy" decoding="async" />

                <div class="p-6 md:p-10">
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                        @lang('simo-services::app.shop.hub.design')
                    </p>

                    <h2 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white md:text-3xl">
                        @lang('simo-services::app.shop.hub.flagship-title')
                    </h2>

                    <p class="mt-3 text-base text-gray-700 dark:text-gray-300">
                        @lang('simo-services::app.shop.hub.flagship-subtitle')
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a
                            href="{{ route('simo.services.pillar.design') }}"
                            class="rounded-lg bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900"
                        >
                            @lang('simo-services::app.shop.hub.flagship-cta')
                        </a>

                        <a
                            href="{{ route('simo.reservations.create', ['service' => 'conception-maison-complete']) }}"
                            class="rounded-lg bg-white px-5 py-3 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 hover:bg-gray-100 dark:bg-gray-800 dark:text-white dark:ring-gray-600"
                        >
                            @lang('simo-services::app.shop.hub.cta')
                        </a>
                    </div>
                </div>
            </div>
        </section>


        <section class="mt-10 md:mt-14" id="catalogues">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                        @lang('simo-services::app.shop.hub.catalogues-title')
                    </h2>

                    <p class="mt-2 max-w-2xl text-sm text-gray-600 dark:text-gray-300">
                        @lang('simo-services::app.shop.hub.catalogues-subtitle')
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('simo.catalogues.index') }}" class="text-sm font-medium text-gray-900 underline dark:text-white">
                        @lang('simo-services::app.shop.hub.catalogues-cta')
                    </a>

                    <div class="simo-carousel-nav">
                        <button type="button" class="simo-carousel-btn" data-simo-carousel-prev aria-label="@lang('shop::app.components.products.carousel.previous')">
                            <span class="simo-carousel-arrow" aria-hidden="true">&#8249;</span>
                        </button>

                        <button type="button" class="simo-carousel-btn" data-simo-carousel-next aria-label="@lang('shop::app.components.products.carousel.next')">
                            <span class="simo-carousel-arrow" aria-hidden="true">&#8250;</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="simo-catalogue-carousel mt-6" data-simo-carousel>
                @foreach ($catalogues as $catalogue)
                    <div class="simo-catalogue-item">
                        @include('simo-services::shop.partials.catalogue-card', ['catalogue' => $catalogue])
                    </div>
                @endforeach
            </div>

            <script>
                (function () {
                    document.addEventListener('click', function (event) {
                        var next = event.target.closest('[data-simo-carousel-next]');
                        var prev = event.target.closest('[data-simo-carousel-prev]');

                        if (! next && ! prev) {
                            return;
                        }

                        var strip = document.querySelector('[data-simo-carousel]');

                        if (! strip) {
                            return;
                        }

                        var sign = document.documentElement.dir === 'rtl' ? -1 : 1;

                        strip.scrollBy({
                            left: (next ? 1 : -1) * sign * strip.clientWidth * 0.9,
                            behavior: 'smooth'
                        });
                    });
                })();
            </script>
        </section>

        <section class="simo-guides-strip simo-reveal">
            <h2>@lang('simo-services::app.shop.hub.guides-title')</h2>

            <div class="simo-guides-chips">
                @foreach ($guides as $guide)
                    <a href="{{ route('simo.guides.show', ['slug' => $guide]) }}">
                        @lang('simo-services::app.shop.guides.'.$guide.'.title')
                    </a>
                @endforeach
            </div>
        </section>

        <section class="mt-12 md:mt-16">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.priority-title')
            </h2>

            <div class="simo-pillar-priority mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (['mdf', 'salon', 'design'] as $category)
                    @include('simo-services::shop.partials.pillar-card', ['category' => $category, 'services' => $pillars[$category]])
                @endforeach
            </div>
        </section>

        <section class="mt-12 md:mt-16">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.secondary-title')
            </h2>

            <div class="simo-pillar-secondary mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (['electricite', 'climatisation', 'industrie', 'maintenance', 'piscines', 'puits'] as $category)
                    @include('simo-services::shop.partials.pillar-card', ['category' => $category, 'services' => $pillars[$category]])
                @endforeach
            </div>
        </section>

        @if (count($shopCategories))
            <section class="mt-12 md:mt-16">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.hub.shop-by-category')
                </h2>

                <div class="mt-6 flex gap-4 overflow-x-auto pb-2 md:grid md:grid-cols-4 md:overflow-visible lg:grid-cols-8">
                    @foreach ($shopCategories as $shopCategory)
                        <a href="{{ $shopCategory['url'] }}" class="simo-shop-cat group w-40 shrink-0 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800 md:w-auto">
                            @if ($shopCategory['image'])
                                <img src="{{ $shopCategory['image'] }}" alt="{{ $shopCategory['name'] }}" class="aspect-square w-full object-cover transition group-hover:scale-105" loading="lazy" />
                            @endif

                            <div class="p-3">
                                <p class="text-sm font-semibold leading-snug text-gray-900 dark:text-white">{{ $shopCategory['name'] }}</p>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.hub.products-count', ['count' => $shopCategory['count']])</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="mt-12 md:mt-16">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.hub.boutique-title')
                </h2>

                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                    @lang('simo-services::app.shop.hub.boutique-subtitle')
                </p>
            </section>

            @foreach ($shopCategories as $shopCategory)
                <section class="mt-10 md:mt-12">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $shopCategory['name'] }}</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.hub.products-count', ['count' => $shopCategory['count']])</p>
                        </div>

                        <a href="{{ $shopCategory['url'] }}" class="text-sm font-medium text-gray-900 underline dark:text-white">
                            @lang('simo-services::app.shop.hub.category-view-all')
                        </a>
                    </div>

                    <v-shop-category-grid :category-id="{{ $shopCategory['id'] }}" :limit="4"></v-shop-category-grid>
                </section>
            @endforeach
        @endif

        <section class="mt-12 md:mt-16">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.guides-title')
            </h2>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($guides as $guide)
                    <a href="{{ route('simo.guides.show', ['slug' => $guide]) }}" class="simo-guide-card rounded-lg border border-gray-200 bg-white p-5 hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-base font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.guides.'.$guide.'.title')</p>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.guides.'.$guide.'.intro')</p>
                    </a>
                @endforeach
            </div>
        </section>

        @include('simo-services::shop.partials.inquiry-form')

        <section class="mt-12 md:mt-16" id="process">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.process-title')
            </h2>

            <div class="simo-process-grid">
                @foreach ([1, 2, 3] as $step)
                    <div class="simo-step-card">
                        <span class="simo-step-num">{{ $step }}</span>
                        <h3>@lang('simo-services::app.shop.hub.process-'.$step.'-title')</h3>
                        <p>@lang('simo-services::app.shop.hub.process-'.$step.'-text')</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                @include('simo-services::shop.partials.whatsapp-button')

                <a href="{{ route('simo.pages.how-it-works') }}" class="text-sm font-medium text-gray-900 underline dark:text-white">
                    @lang('simo-services::app.shop.hub.how-cta')
                </a>
            </div>
        </section>

        <section class="mt-12 md:mt-16" id="why-squidlux">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.why-title')
            </h2>

            <div class="simo-why-grid">
                @foreach ([1, 2, 3, 4] as $point)
                    <div class="simo-why-card">
                        <h3>@lang('simo-services::app.shop.hub.why-'.$point.'-title')</h3>
                        <p>@lang('simo-services::app.shop.hub.why-'.$point.'-text')</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mt-12 md:mt-16" id="faq">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.faq-title')
            </h2>

            <div class="simo-faq-list">
                @foreach ([1, 2, 3, 4, 5, 6, 7, 8, 9] as $question)
                    <details class="simo-faq-item">
                        <summary>@lang('simo-services::app.shop.hub.faq-'.$question.'-q')</summary>
                        <p>@lang('simo-services::app.shop.hub.faq-'.$question.'-a')</p>
                    </details>
                @endforeach
            </div>

            <script type="application/ld+json">
                {!! json_encode([
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => collect([1, 2, 3, 4, 5, 6, 7, 8, 9])->map(fn ($question) => [
                        '@type' => 'Question',
                        'name' => trans('simo-services::app.shop.hub.faq-'.$question.'-q'),
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => trans('simo-services::app.shop.hub.faq-'.$question.'-a'),
                        ],
                    ])->all(),
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
            </script>
        </section>

        <section class="mt-12 md:mt-16">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.cities-title')
            </h2>

            <div class="mt-6 flex flex-wrap gap-3">
                @foreach ($cities as $city)
                    <a
                        href="{{ route('simo.cities.show', ['slug' => $city->slug]) }}"
                        class="rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                    >
                        {{ $city->nameFor() }} · {{ $city->travelFeeLabel() }}
                    </a>
                @endforeach
            </div>
        </section>
    </div>

    @pushOnce('scripts')
        <script type="text/x-template" id="v-shop-category-grid-template">
            <div>
                <template v-if="isLoading">
                    <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
                        <x-shop::shimmer.products.cards.grid count="4" />
                    </div>
                </template>

                <template v-else-if="products.length">
                    <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
                        <x-shop::products.card ::mode="'grid'" v-for="product in products" />
                    </div>
                </template>

                <template v-else-if="hasError">
                    <p class="mt-6 text-sm text-gray-500 dark:text-gray-400">
                        @lang('simo-services::app.shop.hub.products-error')
                    </p>
                </template>

                <template v-else>
                    <p class="mt-6 text-sm text-gray-500 dark:text-gray-400">
                        @lang('simo-services::app.shop.hub.boutique-empty')
                    </p>
                </template>
            </div>
        </script>

        <script type="module">
            app.component('v-shop-category-grid', {
                template: '#v-shop-category-grid-template',

                props: {
                    categoryId: {
                        type: Number,
                        required: true,
                    },

                    limit: {
                        type: Number,
                        default: 4,
                    },
                },

                data() {
                    return {
                        isLoading: true,

                        hasError: false,

                        products: [],
                    };
                },

                mounted() {
                    this.getProducts();
                },

                methods: {
                    getProducts() {
                        this.$axios.get("{{ route('shop.api.products.index') }}", {
                            params: {
                                category_id: this.categoryId,
                                limit: this.limit,
                            },
                        })
                            .then(response => {
                                this.isLoading = false;

                                this.hasError = false;

                                this.products = (response.data.data ?? []).slice(0, this.limit);
                            })
                            .catch(() => {
                                this.isLoading = false;

                                this.hasError = true;
                            });
                    },
                },
            });
        </script>
    @endPushOnce

    <script>
        (function () {
            var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var saveData = navigator.connection && navigator.connection.saveData;
            var home = document.querySelector('.simo-home-3d');
            var holo = document.querySelector('[data-simo-holo]');
            var tilt = document.querySelector('[data-simo-holo-tilt]');

            if (holo && tilt && ! reduced) {
                holo.addEventListener('pointermove', function (event) {
                    var rect = holo.getBoundingClientRect();
                    var x = (event.clientX - rect.left) / rect.width - 0.5;
                    var y = (event.clientY - rect.top) / rect.height - 0.5;

                    tilt.style.transform = 'rotateY(' + (x * 14) + 'deg) rotateX(' + (-y * 9) + 'deg)';
                });

                holo.addEventListener('pointerleave', function () {
                    tilt.style.transform = '';
                });
            }

            if (home && ! reduced && ! saveData) {
                var strip = home.querySelector('[data-simo-carousel]');

                if (strip) {
                    var coverFrame = null;
                    var cover = function () {
                        coverFrame = null;

                        var center = strip.getBoundingClientRect().left + strip.clientWidth / 2;

                        strip.querySelectorAll('.simo-catalogue-item > article').forEach(function (article) {
                            var rect = article.getBoundingClientRect();
                            var offset = (rect.left + rect.width / 2 - center) / strip.clientWidth;
                            var clamped = Math.max(-1, Math.min(1, offset));

                            article.style.setProperty('--ry', (clamped * -26) + 'deg');
                            article.style.setProperty('--cs', String(1 - Math.abs(clamped) * 0.08));
                        });
                    };

                    strip.addEventListener('scroll', function () {
                        if (! coverFrame) {
                            coverFrame = requestAnimationFrame(cover);
                        }
                    }, { passive: true });

                    cover();
                }

                var flagship = home.querySelector('.simo-flagship');
                var scrollFrame = null;

                if (flagship) {
                    window.addEventListener('scroll', function () {
                        if (scrollFrame) {
                            return;
                        }

                        scrollFrame = requestAnimationFrame(function () {
                            scrollFrame = null;

                            var rect = flagship.getBoundingClientRect();

                            if (rect.bottom < 0 || rect.top > window.innerHeight) {
                                return;
                            }

                            var progress = (rect.top + rect.height / 2 - window.innerHeight / 2) / window.innerHeight;

                            flagship.style.setProperty('--py', (progress * -22) + 'px');
                        });
                    }, { passive: true });
                }
            }

            var revealItems = document.querySelectorAll('.simo-reveal');

            if (reduced || ! ('IntersectionObserver' in window)) {
                revealItems.forEach(function (item) { item.classList.add('in'); });

                return;
            }

            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            revealItems.forEach(function (item) { observer.observe(item); });
        })();
    </script>
</x-shop::layouts>
