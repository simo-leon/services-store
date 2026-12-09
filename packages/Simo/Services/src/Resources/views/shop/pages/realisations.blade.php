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
