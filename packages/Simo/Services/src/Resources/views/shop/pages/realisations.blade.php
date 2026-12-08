@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.realisations.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.realisations.description')" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.realisations.title')
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-10">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.pages.realisations.title')
        </h1>

        <p class="mt-3 max-w-2xl text-base text-gray-700 dark:text-gray-300">
            @lang('simo-services::app.shop.pages.realisations.text')
        </p>

        <div class="mt-8 grid gap-6 md:grid-cols-2">
            <figure class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <img
                    src="{{ asset('vendor/simo-services/images/realisation-salon-2026-12-04.jpg') }}"
                    alt="Salon aménagé — banquettes, table basse MDF, niches éclairées"
                    class="h-auto w-full"
                    loading="lazy"
                />
                <figcaption class="p-4 text-sm text-gray-600 dark:text-gray-300">
                    @lang('simo-services::app.shop.pages.realisations.caption')
                </figcaption>
            </figure>
        </div>

        <p class="mt-8 text-sm text-gray-500 dark:text-gray-400">
            @lang('simo-services::app.shop.pages.realisations.empty')
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('simo.reservations.create') }}" class="rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900">
                @lang('simo-services::app.shop.hub.cta')
            </a>

            @include('simo-services::shop.partials.whatsapp-button')
        </div>
    </div>
</x-shop::layouts>
