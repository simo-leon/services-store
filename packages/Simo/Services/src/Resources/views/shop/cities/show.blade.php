@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.city.title', ['city' => $city->nameFor()])" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.city.description', ['city' => $city->nameFor(), 'travel_fee' => $city->travelFeeLabel()])" />
    <link rel="canonical" href="{{ url()->full() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Squidlux" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.city.title', ['city' => $city->nameFor()])" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.city.description', ['city' => $city->nameFor(), 'travel_fee' => $city->travelFeeLabel()])" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/hero.jpg'?v=20261223b') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.seo.city.title', ['city' => $city->nameFor()])" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.seo.city.description', ['city' => $city->nameFor(), 'travel_fee' => $city->travelFeeLabel()])" />
    <meta name="twitter:image" content="{{ asset('vendor/simo-services/images/hero.jpg'?v=20261223b') }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.cities.show', ['slug' => $city->slug]) }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.cities.show', ['slug' => $city->slug]) }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.cities.show', ['slug' => $city->slug]) }}?locale=en" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.city.title', ['city' => $city->nameFor()])
    </x-slot>

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => trans('simo-services::app.shop.pages.zones.title'), 'item' => route('simo.pages.zones')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $city->nameFor(), 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>

    <div class="mx-auto max-w-7xl px-4 py-10">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            <a href="{{ route('simo.pages.zones') }}" class="underline">@lang('simo-services::app.shop.pages.zones.title')</a>
            /
            {{ $city->nameFor() }}
        </p>

        <h1 class="mt-4 text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.cities.services-in', ['city' => $city->nameFor()])
        </h1>

        <p class="mt-3 max-w-2xl text-base leading-relaxed text-gray-700 dark:text-gray-300">
            {{ $city->text('intro') }}
        </p>

        <div class="mt-6 flex flex-wrap gap-4">
            <div class="rounded-lg border border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.cities.travel-fee')</p>
                <p class="mt-1 text-base font-bold text-gray-900 dark:text-white">{{ $city->travelFeeLabel() }}</p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.cities.delay')</p>
                <p class="mt-1 text-base font-bold text-gray-900 dark:text-white">{{ $city->text('delay') }}</p>
            </div>
        </div>

        @if ($city->text('note'))
            <p class="mt-6 max-w-2xl rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-700 dark:bg-amber-900/30 dark:text-amber-100">
                {{ $city->text('note') }}
            </p>
        @endif

        <section class="mt-10">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.cities.districts')
            </h2>

            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($city->districtsFor() as $district)
                    <span class="rounded-full border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-800 dark:text-white">{{ $district }}</span>
                @endforeach
            </div>
        </section>

        <section class="mt-10">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.nav.services')
            </h2>

            <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    @include('simo-services::shop.partials.service-card', ['service' => $service])
                @endforeach
            </div>
        </section>

        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('simo.reservations.create', ['city' => $city->slug]) }}" class="rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900">
                @lang('simo-services::app.shop.cities.book-in-city', ['city' => $city->nameFor()])
            </a>

            @include('simo-services::shop.partials.whatsapp-button')
        </div>

        <section class="mt-10">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.pages.zones.title')
            </h2>

            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($cities as $otherCity)
                    <a href="{{ route('simo.cities.show', ['slug' => $otherCity->slug]) }}" class="rounded-full border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-white">{{ $otherCity->nameFor() }}</a>
                @endforeach
            </div>
        </section>
    </div>
</x-shop::layouts>
