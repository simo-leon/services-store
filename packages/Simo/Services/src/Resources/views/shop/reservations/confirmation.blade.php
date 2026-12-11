@php
    $whatsappMessage = trans('simo-services::app.shop.reservations.confirmation.whatsapp-message', [
        'reference' => $reservation->reference,
        'service' => $reservation->service_label,
        'date' => $reservation->service_date->format('Y-m-d'),
        'slot' => $reservation->time_slot,
    ]);
@endphp

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.reservations.confirmation.title')
    </x-slot>

    @push('meta')
        <meta name="robots" content="noindex, nofollow">
        <meta name="description" content="@lang('simo-services::app.shop.reservations.confirmation.meta-description')">
    @endpush

    <div class="mx-auto max-w-2xl px-4 py-10">
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-700 dark:bg-green-900/30 dark:text-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="mt-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.reservations.confirmation.title')
            </h1>

            <p class="mt-3 text-base text-gray-700 dark:text-gray-300">
                @lang('simo-services::app.shop.reservations.confirmation.text', [
                    'name' => $reservation->customer_name,
                    'reference' => $reservation->reference,
                    'phone' => $reservation->phone,
                ])
            </p>

            <dl class="mt-6 space-y-3 text-sm">
                <div class="flex flex-wrap justify-between gap-2 border-b border-gray-100 pb-2 dark:border-gray-700">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.reservations.confirmation.reference')</dt>
                    <dd class="font-bold text-gray-900 dark:text-white">{{ $reservation->reference }}</dd>
                </div>
                <div class="flex flex-wrap justify-between gap-2 border-b border-gray-100 pb-2 dark:border-gray-700">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.reservations.form.service')</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $reservation->service_label }}</dd>
                </div>
                <div class="flex flex-wrap justify-between gap-2 border-b border-gray-100 pb-2 dark:border-gray-700">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.reservations.form.date')</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $reservation->service_date->format('Y-m-d') }} · {{ $reservation->time_slot }}</dd>
                </div>
                <div class="flex flex-wrap justify-between gap-2 border-b border-gray-100 pb-2 dark:border-gray-700">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.reservations.form.city')</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $cityName }}</dd>
                </div>
                <div class="flex flex-wrap justify-between gap-2">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.reservations.form.phone')</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $reservation->phone }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-wrap gap-3">
                @include('simo-services::shop.partials.whatsapp-button', ['message' => $whatsappMessage])

                @if ($reservation->status === 'done')
                    <a href="{{ route('simo.reservations.review.show', ['reference' => $reservation->reference]) }}" class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">
                        @lang('simo-services::app.shop.reservations.review.link')
                    </a>
                @endif

                <a href="{{ route('simo.reservations.track', ['reference' => $reservation->reference, 'phone' => $reservation->phone]) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:text-white">
                    @lang('simo-services::app.shop.nav.track')
                </a>

                <a href="{{ route('shop.home.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:text-white">
                    @lang('simo-services::app.shop.reservations.confirmation.back-home')
                </a>
            </div>
        </div>
    </div>
</x-shop::layouts>
