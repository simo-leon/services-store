@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.description')" />
    <link rel="canonical" href="{{ url()->full() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="DarLux" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.title')" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.description')" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/'.$category.'.jpg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.title')" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.description')" />
    <meta name="twitter:image" content="{{ asset('vendor/simo-services/images/'.$category.'.jpg') }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.services.pillar.'.$category) }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.services.pillar.'.$category) }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.services.pillar.'.$category) }}?locale=en" />
@endPush

<x-shop::layouts :has-feature="false">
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
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>

    <div class="mx-auto max-w-7xl px-4 py-6 md:py-10">
        <section class="relative overflow-hidden rounded-2xl">
            <img src="{{ asset('vendor/simo-services/images/'.$category.'.jpg') }}" alt="@lang('simo-services::app.shop.categories.'.$category)" class="absolute inset-0 h-full w-full object-cover" />

            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-black/20"></div>

            <div class="relative px-6 py-12 md:px-10 md:py-16">
                <p class="text-sm text-gray-200">
                    <a href="{{ route('simo.services.index') }}" class="underline">@lang('simo-services::app.shop.nav.services')</a>
                    /
                    @lang('simo-services::app.shop.categories.'.$category)
                </p>

                <h1 class="mt-3 max-w-2xl text-3xl font-bold leading-tight text-white md:text-4xl">
                    @lang('simo-services::app.shop.categories.'.$category)
                </h1>

                <p class="mt-3 max-w-2xl text-base text-gray-100">
                    @lang('simo-services::app.shop.pillar.'.$category.'-intro')
                </p>

                <p class="mt-2 max-w-2xl text-sm text-gray-200">
                    @lang('simo-services::app.shop.categories.'.$category.'-desc')
                </p>

                <div class="mt-6">
                    <a href="{{ asset('vendor/simo-services/catalogues/catalogue-'.$category.'.pdf') }}" download target="_blank" rel="noopener" class="inline-block rounded-md bg-amber-500 px-5 py-3 text-sm font-semibold text-white hover:bg-amber-600">
                        @lang('simo-services::app.shop.catalogues.download-pillar', ['name' => trans('simo-services::app.shop.categories.'.$category)])
                    </a>
                </div>

                @php
                    $pillarGuide = [
                        'electricite' => 'prix-electricien-maroc',
                        'mdf' => 'prix-placard-dressing-maroc',
                        'salon' => 'prix-salon-marocain-maroc',
                    ][$category] ?? null;
                @endphp

                @if ($pillarGuide)
                    <p class="mt-4 text-sm">
                        <a href="{{ route('simo.guides.show', ['slug' => $pillarGuide]) }}" class="font-medium text-white underline">
                            @lang('simo-services::app.shop.guides.'.$pillarGuide.'.title')
                        </a>
                    </p>
                @endif
            </div>
        </section>

        @if ($category === 'design')
            <section class="mt-10">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.design.steps-title')
                </h2>

                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.design.step-1-title')</p>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.design.step-1-text')</p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.design.step-2-title')</p>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.design.step-2-text')</p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.design.step-3-title')</p>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.design.step-3-text')</p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.design.step-4-title')</p>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.design.step-4-text')</p>
                    </div>
                </div>
            </section>
        @endif

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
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
