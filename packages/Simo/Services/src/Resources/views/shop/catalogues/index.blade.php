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
        <img src="{{ asset('vendor/simo-services/images/hero.jpg') }}" alt="@lang('simo-services::app.shop.catalogues.title')" class="w-full rounded-2xl object-cover" />

        <h1 class="mt-6 text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.catalogues.title')
        </h1>

        <p class="mt-3 max-w-2xl text-base text-gray-600 dark:text-gray-300">
            @lang('simo-services::app.shop.catalogues.subtitle')
        </p>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($catalogues as $catalogue)
                <article class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <img src="{{ asset('vendor/simo-services/images/'.$catalogue['pillar'].'.jpg') }}" alt="{{ $catalogue['name'] }}" class="aspect-video w-full object-cover" />

                    <div class="flex grow flex-col p-5">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">{{ $catalogue['name'] }}</h2>

                        <p class="mt-2 grow text-sm text-gray-600 dark:text-gray-300">{{ $catalogue['description'] }}</p>

                        <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                            @lang('simo-services::app.shop.catalogues.services-count', ['count' => $catalogue['services_count']])
                            @if ($catalogue['size'])
                                · PDF {{ $catalogue['size'] }}
                            @endif
                        </p>

                        <a href="{{ $catalogue['url'] }}" download class="mt-4 block rounded-md bg-amber-500 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-amber-600">
                            @lang('simo-services::app.shop.catalogues.download')
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <p class="mt-8 text-center text-xs text-gray-500 dark:text-gray-400">
            @lang('simo-services::app.shop.common.no-payment')
        </p>
    </div>
</x-shop::layouts>
