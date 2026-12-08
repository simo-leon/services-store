@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.hub.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.hub.description')" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.services.index') }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.services.index') }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.services.index') }}?locale=en" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.hub.title')
    </x-slot>

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => core()->getConfigData('general.services.business.business_name'),
            'description' => trans('simo-services::app.shop.seo.hub.description'),
            'areaServed' => $cities->map(fn ($city) => $city->nameFor('fr'))->all(),
            'priceRange' => '50 DH - 24,900 DH',
            'currenciesAccepted' => 'MAD',
            'paymentAccepted' => 'Cash',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>

    <div class="mx-auto max-w-7xl px-4 py-6 md:py-10">
        <section class="relative overflow-hidden rounded-2xl">
            <img src="{{ asset('vendor/simo-services/images/hero.jpg') }}" alt="@lang('simo-services::app.shop.seo.hub.title')" class="absolute inset-0 h-full w-full object-cover" />

            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-black/20"></div>

            <div class="relative px-6 py-16 md:px-12 md:py-24">
                <h1 class="max-w-2xl text-3xl font-bold leading-tight text-white md:text-5xl">
                    @lang('simo-services::app.shop.hub.title')
                </h1>

                <p class="mt-4 max-w-xl text-base text-gray-100 md:text-lg">
                    @lang('simo-services::app.shop.hub.subtitle')
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a
                        href="{{ route('simo.reservations.create') }}"
                        class="rounded-lg bg-amber-500 px-5 py-3 text-sm font-semibold text-white hover:bg-amber-600"
                    >
                        @lang('simo-services::app.shop.hub.cta')
                    </a>

                    @include('simo-services::shop.partials.whatsapp-button')
                </div>

                <p class="mt-6 text-sm text-gray-200">
                    @lang('simo-services::app.shop.common.devis-24h') · @lang('simo-services::app.shop.common.no-payment')
                </p>
            </div>
        </section>

        <section class="mt-10 overflow-hidden rounded-2xl border border-amber-200 bg-amber-50 dark:border-amber-800 dark:bg-amber-950/40 md:mt-14">
            <div class="grid md:grid-cols-2">
                <img src="{{ asset('vendor/simo-services/images/design.jpg') }}" alt="@lang('simo-services::app.shop.hub.design')" class="h-56 w-full object-cover md:h-full" />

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

        <section class="mt-12 md:mt-16">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.group-home-title')
            </h2>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['electricite', 'mdf', 'salon', 'climatisation'] as $category)
                    @include('simo-services::shop.partials.pillar-card', ['category' => $category, 'services' => $pillars[$category]])
                @endforeach
            </div>
        </section>

        <section class="mt-12 md:mt-16">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.group-pro-title')
            </h2>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['industrie', 'maintenance', 'piscines', 'puits'] as $category)
                    @include('simo-services::shop.partials.pillar-card', ['category' => $category, 'services' => $pillars[$category]])
                @endforeach
            </div>
        </section>

        @if ($products->count())
            <section class="mt-12 md:mt-16">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                            @lang('simo-services::app.shop.hub.boutique-title')
                        </h2>

                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                            @lang('simo-services::app.shop.hub.boutique-subtitle')
                        </p>
                    </div>

                    <a href="{{ route('shop.search.index') }}" class="text-sm font-medium text-gray-900 underline dark:text-white">
                        @lang('simo-services::app.shop.hub.boutique-view-all')
                    </a>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
                    @foreach ($products as $product)
                        @include('simo-services::shop.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </section>
        @endif

        <section class="mt-12 md:mt-16">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.how-title')
            </h2>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pages.how-it-works.step-1-title')</p>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.pages.how-it-works.step-1-text')</p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pages.how-it-works.step-2-title')</p>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.pages.how-it-works.step-2-text')</p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pages.how-it-works.step-3-title')</p>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.pages.how-it-works.step-3-text')</p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pages.how-it-works.step-4-title')</p>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.pages.how-it-works.step-4-text')</p>
                </div>
            </div>

            <p class="mt-6">
                <a href="{{ route('simo.pages.how-it-works') }}" class="text-sm font-medium text-gray-900 underline dark:text-white">
                    @lang('simo-services::app.shop.pages.how-it-works.title')
                </a>
            </p>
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
</x-shop::layouts>
