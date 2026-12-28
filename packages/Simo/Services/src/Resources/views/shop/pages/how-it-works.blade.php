@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.how-it-works.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.how-it-works.description')" />
    <link rel="canonical" href="{{ route('simo.pages.how-it-works') }}?locale={{ app()->getLocale() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Squidlux" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.how-it-works.title')" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.how-it-works.description')" />
    <meta property="og:url" content="{{ route('simo.pages.how-it-works') }}?locale={{ app()->getLocale() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/hero.jpg?v=20261223b') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.seo.how-it-works.title')" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.seo.how-it-works.description')" />
    <meta name="twitter:image" content="{{ asset('vendor/simo-services/images/hero.jpg?v=20261223b') }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.pages.how-it-works') }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.pages.how-it-works') }}?locale=ar" />
    <link rel="alternate" hreflang="x-default" href="{{ route('simo.pages.how-it-works') }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.pages.how-it-works') }}?locale=en" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.how-it-works.title')
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.pages.how-it-works.title')
        </h1>

        <div class="mt-8 space-y-6">
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pages.how-it-works.step-1-title')</h2>
                <p class="mt-2 text-base text-gray-700 dark:text-gray-300">@lang('simo-services::app.shop.pages.how-it-works.step-1-text')</p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pages.how-it-works.step-2-title')</h2>
                <p class="mt-2 text-base text-gray-700 dark:text-gray-300">@lang('simo-services::app.shop.pages.how-it-works.step-2-text')</p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pages.how-it-works.step-3-title')</h2>
                <p class="mt-2 text-base text-gray-700 dark:text-gray-300">@lang('simo-services::app.shop.pages.how-it-works.step-3-text')</p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pages.how-it-works.step-4-title')</h2>
                <p class="mt-2 text-base text-gray-700 dark:text-gray-300">@lang('simo-services::app.shop.pages.how-it-works.step-4-text')</p>
            </div>
        </div>

        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('simo.reservations.create') }}" class="rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900">
                @lang('simo-services::app.shop.hub.cta')
            </a>

            @include('simo-services::shop.partials.whatsapp-button')
        </div>
    </div>
</x-shop::layouts>
