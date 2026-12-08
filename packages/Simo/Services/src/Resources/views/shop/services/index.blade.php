@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.hub.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.hub.description')" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.services.index') }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.services.index') }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.services.index') }}?locale=en" />
@endPush

<x-shop::layouts>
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

    <div class="mx-auto max-w-7xl px-4 py-10">
        <section class="rounded-xl bg-gray-900 px-6 py-12 text-white dark:bg-gray-800">
            <h1 class="text-3xl font-bold leading-tight md:text-4xl">
                @lang('simo-services::app.shop.hub.title')
            </h1>

            <p class="mt-4 max-w-2xl text-base text-gray-300">
                @lang('simo-services::app.shop.hub.subtitle')
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a
                    href="{{ route('simo.reservations.create') }}"
                    class="rounded-md bg-white px-5 py-3 text-sm font-semibold text-gray-900 hover:bg-gray-200"
                >
                    @lang('simo-services::app.shop.hub.cta')
                </a>

                @include('simo-services::shop.partials.whatsapp-button')
            </div>

            <p class="mt-6 text-sm text-gray-400">
                @lang('simo-services::app.shop.common.devis-24h') · @lang('simo-services::app.shop.common.no-payment')
            </p>
        </section>

        <section class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.nav.services')
            </h2>

            <div class="mt-6 grid gap-6 md:grid-cols-3">
                <a href="{{ route('simo.services.pillar.electricite') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.hub.electricite')</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.hub.electricite-desc')</p>
                    <p class="mt-3 text-sm font-medium text-gray-900 dark:text-white">{{ $electricite->count() }} @lang('simo-services::app.shop.nav.services')</p>
                </a>

                <a href="{{ route('simo.services.pillar.mdf') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.hub.mdf')</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.hub.mdf-desc')</p>
                    <p class="mt-3 text-sm font-medium text-gray-900 dark:text-white">{{ $mdf->count() }} @lang('simo-services::app.shop.nav.services')</p>
                </a>

                <a href="{{ route('simo.services.pillar.salon') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.hub.salon')</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.hub.salon-desc')</p>
                    <p class="mt-3 text-sm font-medium text-gray-900 dark:text-white">{{ $salon->count() }} @lang('simo-services::app.shop.nav.services')</p>
                </a>
            </div>
        </section>

        <section class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.packs-title')
            </h2>

            <div class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ($salon as $pack)
                    @include('simo-services::shop.partials.service-card', ['service' => $pack])
                @endforeach
            </div>
        </section>

        <section class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.how-title')
            </h2>

            <div class="mt-6 grid gap-6 md:grid-cols-4">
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

        <section class="mt-12">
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
