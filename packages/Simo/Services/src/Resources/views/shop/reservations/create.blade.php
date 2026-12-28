@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.reservation.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.reservation.description')" />
    <link rel="canonical" href="{{ route('simo.reservations.create') }}?locale={{ app()->getLocale() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Squidlux" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.reservation.title')" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.reservation.description')" />
    <meta property="og:url" content="{{ route('simo.reservations.create') }}?locale={{ app()->getLocale() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/hero.jpg?v=20261223b') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.seo.reservation.title')" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.seo.reservation.description')" />
    <meta name="twitter:image" content="{{ asset('vendor/simo-services/images/hero.jpg?v=20261223b') }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.reservations.create') }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.reservations.create') }}?locale=ar" />
    <link rel="alternate" hreflang="x-default" href="{{ route('simo.reservations.create') }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.reservations.create') }}?locale=en" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.reservation.title')
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-6 md:py-10">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            <a href="{{ route('simo.services.index') }}" class="underline">@lang('simo-services::app.shop.nav.services')</a>
            /
            @lang('simo-services::app.shop.reservations.title')
        </p>

        <img src="{{ asset('vendor/simo-services/images/hero.jpg?v=20261223b') }}" alt="@lang('simo-services::app.shop.reservations.title')" class="simo-page-hero mt-6 w-full rounded-2xl object-cover" loading="lazy" />

        <h1 class="mt-6 text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.reservations.title')
        </h1>

        <p class="mt-3 text-base text-gray-600 dark:text-gray-300">
            @lang('simo-services::app.shop.reservations.subtitle')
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

        <form method="POST" action="{{ route('simo.reservations.store') }}" enctype="multipart/form-data" class="mt-8 space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            @csrf

            <div>
                <label for="service_id" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.reservations.form.service')
                </label>
                <select name="service_id" id="service_id" required class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" {{ $selectedService && $selectedService->id === $service->id ? 'selected' : '' }}>
                            {{ $service->nameFor() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label for="service_date" class="block text-sm font-medium text-gray-900 dark:text-white">
                        @lang('simo-services::app.shop.reservations.form.date')
                    </label>
                    <input type="date" name="service_date" id="service_date" required min="{{ now()->addDay()->toDateString() }}" value="{{ old('service_date') }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                </div>

                <div>
                    <label for="time_slot" class="block text-sm font-medium text-gray-900 dark:text-white">
                        @lang('simo-services::app.shop.reservations.form.time-slot')
                    </label>
                    <select name="time_slot" id="time_slot" required class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @foreach ($timeSlots as $slot)
                            <option value="{{ $slot }}" {{ old('time_slot') === $slot ? 'selected' : '' }}>{{ $slot }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="city" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.reservations.form.city')
                </label>
                <select name="city" id="city" required class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    @foreach ($cities as $city)
                        <option value="{{ $city->slug }}" {{ old('city', $selectedCity ?? null) === $city->slug ? 'selected' : '' }}>
                            {{ $city->nameFor() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label for="customer_name" class="block text-sm font-medium text-gray-900 dark:text-white">
                        @lang('simo-services::app.shop.reservations.form.name')
                    </label>
                    <input type="text" name="customer_name" id="customer_name" required maxlength="100" value="{{ old('customer_name') }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-900 dark:text-white">
                        @lang('simo-services::app.shop.reservations.form.phone')
                    </label>
                    <input type="tel" name="phone" id="phone" required placeholder="06XXXXXXXX" inputmode="tel" pattern="(\+212|0)(6|7)[0-9]{8}" maxlength="13" value="{{ old('phone') }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.reservations.form.notes')
                </label>
                <textarea name="notes" id="notes" rows="3" maxlength="1000" placeholder="@lang('simo-services::app.shop.reservations.form.notes-placeholder')" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('notes', $prefilledNotes ?? '') }}</textarea>
            </div>

            <div>
                <label for="design_files" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.reservations.form.design-files')
                </label>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    @lang('simo-services::app.shop.reservations.form.design-files-hint')
                </p>
                <input type="file" name="design_files[]" id="design_files" multiple accept=".jpg,.jpeg,.png,.webp,.pdf" class="mt-2 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 file:me-3 file:rounded-md file:border-0 file:bg-gray-900 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:file:bg-white dark:file:text-gray-900" />
            </div>

            <button type="submit" class="w-full rounded-md bg-amber-500 px-4 py-3 text-sm font-semibold text-white hover:bg-amber-600">
                @lang('simo-services::app.shop.reservations.form.submit')
            </button>

            <p class="text-center text-xs text-gray-500 dark:text-gray-400">
                @lang('simo-services::app.shop.common.no-payment')
            </p>
        </form>
    </div>
</x-shop::layouts>
