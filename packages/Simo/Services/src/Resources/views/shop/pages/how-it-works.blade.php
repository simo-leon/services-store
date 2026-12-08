@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.how-it-works.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.how-it-works.description')" />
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
