@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.zones.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.zones.description')" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.zones.title')
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-10">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.pages.zones.title')
        </h1>

        <p class="mt-3 max-w-2xl text-base text-gray-700 dark:text-gray-300">
            @lang('simo-services::app.shop.pages.zones.intro')
        </p>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($cities as $city)
                <a href="{{ route('simo.cities.show', ['slug' => $city->slug]) }}" class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $city->nameFor() }}</h2>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                        @lang('simo-services::app.shop.cities.travel-fee') : {{ $city->travelFeeLabel() }}
                    </p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                        @lang('simo-services::app.shop.cities.delay') : {{ $city->text('delay') }}
                    </p>
                </a>
            @endforeach
        </div>

        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('simo.reservations.create') }}" class="rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900">
                @lang('simo-services::app.shop.hub.cta')
            </a>

            @include('simo-services::shop.partials.whatsapp-button')
        </div>
    </div>
</x-shop::layouts>
