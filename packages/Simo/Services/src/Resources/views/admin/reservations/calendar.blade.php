<x-admin::layouts>
    <x-slot:title>@lang('simo-services::app.admin.reservations.calendar.title')</x-slot>

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xl font-bold text-gray-800 dark:text-white">@lang('simo-services::app.admin.reservations.calendar.title')</p>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.admin.reservations.calendar.subtitle')</p>
        </div>
        <a href="{{ route('admin.simo.services.reservations.index') }}" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 dark:border-gray-600 dark:text-gray-200">@lang('simo-services::app.admin.reservations.calendar.all')</a>
    </div>

    <form method="GET" class="mt-6 flex flex-wrap items-end gap-3">
        <div>
            <label for="month" class="block text-sm font-medium text-gray-700 dark:text-gray-300">@lang('simo-services::app.admin.reservations.calendar.month')</label>
            <input type="month" name="month" id="month" value="{{ $month }}" class="mt-1 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-white">
        </div>
        <button type="submit" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-gray-900">@lang('simo-services::app.admin.reservations.calendar.show')</button>
    </form>

    <div class="mt-6 space-y-3">
        @forelse ($reservations as $reservation)
            <a href="{{ route('admin.simo.services.reservations.show', ['id' => $reservation->id]) }}" class="block rounded-lg border border-gray-200 bg-white p-4 shadow-sm transition hover:border-amber-400 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $reservation->service_date->format('Y-m-d') }} · {{ $reservation->time_slot }}</p>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $reservation->service_label }} · {{ $reservation->city }}</p>
                    </div>
                    <div class="text-sm text-gray-600 dark:text-gray-300">{{ $reservation->customer_name }} · {{ $reservation->reference }}</div>
                </div>
            </a>
        @empty
            <div class="rounded-lg border border-dashed border-gray-300 p-8 text-center text-sm text-gray-600 dark:border-gray-600 dark:text-gray-300">@lang('simo-services::app.admin.reservations.calendar.empty')</div>
        @endforelse
    </div>
</x-admin::layouts>
