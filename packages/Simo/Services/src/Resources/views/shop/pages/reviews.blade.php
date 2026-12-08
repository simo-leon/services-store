@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.reviews.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.reviews.description')" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.reviews.title')
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.pages.reviews.title')
        </h1>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 text-center dark:border-gray-700 dark:bg-gray-800">
            <p class="text-base text-gray-700 dark:text-gray-300">
                @lang('simo-services::app.shop.pages.reviews.empty')
            </p>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('simo.reservations.create') }}" class="rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900">
                @lang('simo-services::app.shop.hub.cta')
            </a>

            @include('simo-services::shop.partials.whatsapp-button')
        </div>
    </div>
</x-shop::layouts>
