@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.description')" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.services.pillar.'.$category) }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.services.pillar.'.$category) }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.services.pillar.'.$category) }}?locale=en" />
@endPush

<x-shop::layouts>
    <x-slot:title>
        @lang('simo-services::app.shop.seo.pillar.'.$category.'.title')
    </x-slot>

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => trans('simo-services::app.shop.nav.services'), 'item' => route('simo.services.index')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => trans('simo-services::app.shop.categories.'.$category), 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>

    <div class="mx-auto max-w-7xl px-4 py-10">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            <a href="{{ route('simo.services.index') }}" class="underline">@lang('simo-services::app.shop.nav.services')</a>
            /
            @lang('simo-services::app.shop.categories.'.$category)
        </p>

        <h1 class="mt-4 text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.categories.'.$category)
        </h1>

        <p class="mt-3 max-w-2xl text-base text-gray-600 dark:text-gray-300">
            @lang('simo-services::app.shop.pillar.'.$category.'-intro')
        </p>

        <p class="mt-3 text-base text-gray-600 dark:text-gray-300">
            @lang('simo-services::app.shop.categories.'.$category.'-desc')
        </p>

        <div class="mt-8 overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left dark:border-gray-700">
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.nav.services')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.services.from')</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr class="border-b border-gray-100 last:border-0 dark:border-gray-700">
                            <td class="px-4 py-3">
                                <a href="{{ route('simo.services.show', ['slug' => $service->slug]) }}" class="font-medium text-gray-900 underline dark:text-white">
                                    {{ $service->nameFor() }}
                                </a>
                                <p class="mt-1 text-gray-600 dark:text-gray-300">{{ $service->descriptionFor() }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 font-bold text-gray-900 dark:text-white">{{ $service->priceLabel() }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('simo.reservations.create', ['service' => $service->slug]) }}" class="rounded-md bg-gray-900 px-3 py-2 text-xs font-medium text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900">
                                    @lang('simo-services::app.shop.services.book')
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                @include('simo-services::shop.partials.service-card', ['service' => $service])
            @endforeach
        </div>

        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('simo.reservations.create') }}" class="rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900">
                @lang('simo-services::app.shop.hub.cta')
            </a>

            @include('simo-services::shop.partials.whatsapp-button')
        </div>

        <p class="mt-6 text-sm text-gray-500 dark:text-gray-400">
            @lang('simo-services::app.shop.common.no-payment')
        </p>
    </div>
</x-shop::layouts>
