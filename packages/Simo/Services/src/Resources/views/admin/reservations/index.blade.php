<x-admin::layouts>
    <x-slot:title>
        @lang('simo-services::app.admin.reservations.title')
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('simo-services::app.admin.reservations.title')
        </p>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-700 dark:bg-green-900/30 dark:text-green-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.simo.services.reservations.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ $currentStatus ? 'bg-white text-gray-800 border border-gray-300 dark:bg-gray-800 dark:text-white' : 'bg-gray-900 text-white dark:bg-white dark:text-gray-900' }}">
            @lang('simo-services::app.admin.reservations.filter-all') ({{ array_sum($counts) }})
        </a>

        @foreach ($statuses as $status)
            <a href="{{ route('admin.simo.services.reservations.index', ['status' => $status]) }}" class="rounded-md px-3 py-2 text-sm font-medium {{ $currentStatus === $status ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900' : 'bg-white text-gray-800 border border-gray-300 dark:bg-gray-800 dark:text-white' }}">
                @lang('simo-services::app.admin.reservations.status.'.$status) ({{ $counts[$status] ?? 0 }})
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.simo.services.reservations.index') }}" class="mt-4 flex flex-wrap gap-2">
        <input type="hidden" name="status" value="{{ $currentStatus }}">

        <input type="text" name="search" value="{{ $search }}" placeholder="@lang('simo-services::app.admin.reservations.search-placeholder')" class="w-64 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">

        <input type="date" name="date" value="{{ $date }}" class="rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">

        <button type="submit" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-gray-900">
            @lang('simo-services::app.admin.reservations.search')
        </button>

        @if ($search || $date)
            <a href="{{ route('admin.simo.services.reservations.index', ['status' => $currentStatus]) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-900 dark:border-gray-600 dark:text-white">
                @lang('simo-services::app.admin.reservations.search-clear')
            </a>
        @endif
    </form>

    <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
        @if ($reservations->count())
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left dark:border-gray-700">
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.reservations.table.reference')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.reservations.table.service')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.reservations.table.customer')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.reservations.table.phone')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.reservations.table.city')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.reservations.table.date')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.reservations.table.status')</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservations as $reservation)
                        <tr class="border-b border-gray-100 last:border-0 dark:border-gray-700">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $reservation->reference }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $reservation->service_label }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $reservation->customer_name }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                <a href="tel:{{ $reservation->phone }}" class="underline">{{ $reservation->phone }}</a>
                            </td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $reservation->city }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $reservation->service_date->format('Y-m-d') }} · {{ $reservation->time_slot }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $reservation->statusLabel() }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.simo.services.reservations.show', ['id' => $reservation->id]) }}" class="rounded-md bg-gray-900 px-3 py-1.5 text-xs font-medium text-white dark:bg-white dark:text-gray-900">
                                    →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-4 py-3">
                {{ $reservations->appends(request()->query())->links() }}
            </div>
        @else
            <p class="px-4 py-6 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-services::app.admin.reservations.empty')
            </p>
        @endif
    </div>
</x-admin::layouts>
