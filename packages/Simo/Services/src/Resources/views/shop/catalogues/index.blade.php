@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.catalogues.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.catalogues.description')" />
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
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.catalogues.title')
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-6 md:py-10">
        <img src="{{ asset('vendor/simo-services/images/hero.jpg') }}" alt="@lang('simo-services::app.shop.catalogues.title')" class="simo-page-hero w-full rounded-2xl object-cover" />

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
