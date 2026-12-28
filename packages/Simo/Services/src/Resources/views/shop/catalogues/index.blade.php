@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.catalogues.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.catalogues.description')" />
    <link rel="canonical" href="{{ route('simo.catalogues.index') }}?locale={{ app()->getLocale() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Squidlux" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.catalogues.title')" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.catalogues.description')" />
    <meta property="og:url" content="{{ route('simo.catalogues.index') }}?locale={{ app()->getLocale() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/hero.jpg?v=20261223b') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.seo.catalogues.title')" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.seo.catalogues.description')" />
    <meta name="twitter:image" content="{{ asset('vendor/simo-services/images/hero.jpg?v=20261223b') }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.catalogues.index') }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.catalogues.index') }}?locale=ar" />
    <link rel="alternate" hreflang="x-default" href="{{ route('simo.catalogues.index') }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.catalogues.index') }}?locale=en" />
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => trans('simo-services::app.shop.nav.home'), 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => trans('simo-services::app.shop.catalogues.title'), 'item' => route('simo.catalogues.index')],
                    ],
                ],
                [
                    '@type' => 'ItemList',
                    'name' => trans('simo-services::app.shop.catalogues.title'),
                    'itemListElement' => $catalogues->map(fn ($catalogue, $index) => [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'name' => $catalogue['meta_title'],
                        'url' => $catalogue['url'],
                    ])->values()->all(),
                ],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.catalogues.title')
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-6 md:py-10">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            <a href="{{ route('simo.services.index') }}" class="underline">@lang('simo-services::app.shop.nav.services')</a>
            /
            @lang('simo-services::app.shop.catalogues.title')
        </p>

        <img src="{{ asset('vendor/simo-services/images/hero.jpg?v=20261223b') }}" alt="@lang('simo-services::app.shop.catalogues.title')" class="simo-page-hero mt-6 w-full rounded-2xl object-cover" loading="lazy" />

        <h1 class="mt-6 text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.catalogues.title')
        </h1>

        <p class="mt-3 max-w-2xl text-base text-gray-600 dark:text-gray-300">
            @lang('simo-services::app.shop.catalogues.subtitle')
        </p>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($catalogues as $catalogue)
                @include('simo-services::shop.partials.catalogue-card', ['catalogue' => $catalogue])
            @endforeach
        </div>

        <p class="mt-8 text-center text-xs text-gray-500 dark:text-gray-400">
            @lang('simo-services::app.shop.common.no-payment')
        </p>
    </div>
</x-shop::layouts>
