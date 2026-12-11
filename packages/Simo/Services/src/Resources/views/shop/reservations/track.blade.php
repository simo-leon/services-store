@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.track.seo-title')" />
    <meta name="description" content="@lang('simo-services::app.shop.track.seo-description')" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.track.seo-title')
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-8 md:py-12">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.track.title')
        </h1>

        <p class="mt-3 text-base text-gray-600 dark:text-gray-300">
            @lang('simo-services::app.shop.track.subtitle')
        </p>

        @if ($errors->any())
            <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-700 dark:bg-red-900/30 dark:text-red-200">
                <ul class="list-disc ps-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('simo.reservations.track') }}" class="mt-8 grid gap-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 md:grid-cols-2">
            <div>
                <label for="reference" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.reservations.confirmation.reference')
                </label>
                <input
                    type="text"
                    name="reference"
                    id="reference"
                    required
                    placeholder="RES-20261211-0001"
                    value="{{ old('reference', $referenceInput) }}"
                    class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.reservations.form.phone')
                </label>
                <input
                    type="tel"
                    name="phone"
                    id="phone"
                    required
                    placeholder="06XXXXXXXX"
                    value="{{ old('phone', $phoneInput) }}"
                    class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="w-full rounded-md bg-amber-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-amber-600">
                    @lang('simo-services::app.shop.track.submit')
                </button>
            </div>
        </form>

        @if ($searched && ! $reservation && ! $errors->any())
            <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900 dark:border-amber-700 dark:bg-gray-800 dark:text-amber-200">
                @lang('simo-services::app.shop.track.not-found')
            </div>
        @endif

        @if ($reservation)
            @php
                $badgeClass = match ($reservation->status) {
                    'confirmed' => 'bg-green-100 text-green-800',
                    'done' => 'bg-blue-100 text-blue-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                    default => 'bg-amber-100 text-amber-800',
                };
            @endphp

            <div class="mt-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $reservation->reference }}</p>
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $badgeClass }}">
                        {{ $reservation->statusLabel() }}
                    </span>
                </div>

                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between border-b border-gray-100 pb-2 dark:border-gray-700">
                        <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.reservations.form.service')</dt>
                        <dd class="text-gray-900 dark:text-white">{{ $reservation->service_label }}</dd>
                    </div>
                    <div class="flex justify-between border-b border-gray-100 pb-2 dark:border-gray-700">
                        <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.reservations.form.date')</dt>
                        <dd class="text-gray-900 dark:text-white">{{ $reservation->service_date->format('Y-m-d') }} · {{ $reservation->time_slot }}</dd>
                    </div>
                    <div class="flex justify-between border-b border-gray-100 pb-2 dark:border-gray-700">
                        <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.reservations.form.city')</dt>
                        <dd class="text-gray-900 dark:text-white">{{ $reservation->city }}</dd>
                    </div>
                </dl>

                <div class="mt-6 flex flex-wrap gap-3">
                    @include('simo-services::shop.partials.whatsapp-button', [
                        'message' => trans('simo-services::app.shop.reservations.confirmation.whatsapp-message', [
                            'reference' => $reservation->reference,
                            'service' => $reservation->service_label,
                            'date' => $reservation->service_date->format('Y-m-d'),
                            'slot' => $reservation->time_slot,
                        ]),
                    ])

                    @if ($reservation->status === 'done')
                        <a href="{{ route('simo.reservations.review.show', ['reference' => $reservation->reference]) }}" class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">
                            @lang('simo-services::app.shop.reservations.review.link')
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</x-shop::layouts>
