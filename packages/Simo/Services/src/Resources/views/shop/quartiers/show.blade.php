@php
    $pageTitle = trans('simo-services::app.shop.quartiers.page.seo-title', ['quartier' => $quartier]);
    $pageDescription = trans('simo-services::app.shop.quartiers.page.seo-description', ['quartier' => $quartier]);
    $faqItems = collect(trans('simo-services::app.shop.quartiers.page.faq'))->map(fn ($item) => [
        'q' => str_replace(':quartier', $quartier, $item['q']),
        'a' => str_replace(':quartier', $quartier, $item['a']),
    ])->all();
@endphp

@push('meta')
    <meta name="title" content="{{ $pageTitle }}" />
    <meta name="description" content="{{ $pageDescription }}" />
    <link rel="canonical" href="{{ url()->full() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Squidlux" />
    <meta property="og:title" content="{{ $pageTitle }}" />
    <meta property="og:description" content="{{ $pageDescription }}" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/hero.jpg'?v=20261223b') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $pageTitle }}" />
    <meta name="twitter:description" content="{{ $pageDescription }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.quartiers.show', ['slug' => $slug]) }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.quartiers.show', ['slug' => $slug]) }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.quartiers.show', ['slug' => $slug]) }}?locale=en" />
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqItems)->map(fn ($item) => [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
            ])->all(),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        {{ $pageTitle }}
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.quartiers.page.title', ['quartier' => $quartier])
        </h1>

        <p class="mt-3 text-base leading-relaxed text-gray-700 dark:text-gray-300">
            @lang('simo-services::app.shop.quartiers.page.intro', ['quartier' => $quartier])
        </p>

        <section class="mt-8">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.quartiers.page.services-title', ['quartier' => $quartier])
            </h2>
            <p class="mt-2 text-base leading-relaxed text-gray-700 dark:text-gray-300">
                @lang('simo-services::app.shop.quartiers.page.services-text')
            </p>

            <div class="mt-4 flex flex-wrap gap-2">
                @foreach (['electricite', 'mdf', 'salon', 'climatisation'] as $pillar)
                    <a href="{{ route('simo.services.pillar.'.$pillar) }}" class="rounded-full border border-gray-200 bg-white px-3 py-1 text-sm text-gray-700 underline dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        @lang('simo-services::app.shop.categories.'.$pillar)
                    </a>
                @endforeach
            </div>
        </section>

        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('simo.reservations.create') }}" class="rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900">
                @lang('simo-services::app.shop.hub.cta')
            </a>

            @include('simo-services::shop.partials.whatsapp-button', [
                'message' => trans('simo-services::app.shop.quartiers.page.whatsapp-message', ['quartier' => $quartier]),
            ])

            <a href="{{ route('simo.estimator.index') }}" class="rounded-md border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:text-white dark:hover:bg-gray-800">
                @lang('simo-services::app.shop.nav.estimator')
            </a>
        </div>

        <p class="mt-6 text-sm text-gray-500 dark:text-gray-400">
            @lang('simo-services::app.shop.common.no-payment')
        </p>

        <section class="mt-10">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.quartiers.page.prices-title')
            </h2>

            <div class="mt-4 space-y-2">
                @foreach ($guides as $guide)
                    <p class="text-base">
                        <a href="{{ route('simo.guides.show', ['slug' => $guide]) }}" class="font-medium text-gray-900 underline dark:text-white">
                            @lang('simo-services::app.shop.guides.'.$guide.'.title')
                        </a>
                    </p>
                @endforeach
            </div>
        </section>

        <section class="mt-10">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.services.faq.title')</h2>

            <div class="mt-4 space-y-5">
                @foreach ($faqItems as $item)
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $item['q'] }}</p>
                        <p class="mt-1 text-base leading-relaxed text-gray-700 dark:text-gray-300">{{ $item['a'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mt-10">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.quartiers.page.other-title')
            </h2>

            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($quartiers as $otherSlug => $otherName)
                    @if ($otherSlug !== $slug)
                        <a href="{{ route('simo.quartiers.show', ['slug' => $otherSlug]) }}" class="rounded-full border border-gray-200 bg-white px-3 py-1 text-sm text-gray-700 underline dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ $otherName }}</a>
                    @endif
                @endforeach
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($cities as $city)
                    <a href="{{ route('simo.cities.show', ['slug' => $city->slug]) }}" class="rounded-full border border-gray-200 bg-white px-3 py-1 text-sm text-gray-700 underline dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ $city->nameFor() }}</a>
                @endforeach
            </div>
        </section>
    </div>
</x-shop::layouts>
