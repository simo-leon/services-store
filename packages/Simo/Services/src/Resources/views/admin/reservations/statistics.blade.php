<x-admin::layouts>
    <x-slot:title>@lang('simo-services::app.admin.reservations.statistics.title')</x-slot>

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xl font-bold text-gray-800 dark:text-white">@lang('simo-services::app.admin.reservations.statistics.title')</p>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.admin.reservations.statistics.subtitle')</p>
        </div>
        <a href="{{ route('admin.simo.services.reservations.index') }}" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 dark:border-gray-600 dark:text-gray-200">@lang('simo-services::app.admin.reservations.statistics.all')</a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ([['total', $total, trans('simo-services::app.admin.reservations.statistics.total')], ['new', $new, trans('simo-services::app.admin.reservations.status.new')], ['confirmed', $confirmed, trans('simo-services::app.admin.reservations.status.confirmed')], ['done', $done, trans('simo-services::app.admin.reservations.status.done')], ['cancelled', $cancelled, trans('simo-services::app.admin.reservations.status.cancelled')]] as [$key, $value, $label])
            <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</p>
                <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.reservations.statistics.by-service')</h2>
            <div class="mt-4 space-y-3">
                @forelse ($byService as $row)
                    <div class="flex justify-between border-b border-gray-100 pb-2 text-sm dark:border-gray-700"><span class="text-gray-700 dark:text-gray-300">{{ $row->service_label }}</span><strong class="text-gray-900 dark:text-white">{{ $row->total }}</strong></div>
                @empty
                    <p class="text-sm text-gray-500">@lang('simo-services::app.admin.reservations.statistics.empty')</p>
                @endforelse
            </div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.reservations.statistics.by-city')</h2>
            <div class="mt-4 space-y-3">
                @forelse ($byCity as $row)
                    <div class="flex justify-between border-b border-gray-100 pb-2 text-sm dark:border-gray-700"><span class="text-gray-700 dark:text-gray-300">{{ $row->city }}</span><strong class="text-gray-900 dark:text-white">{{ $row->total }}</strong></div>
                @empty
                    <p class="text-sm text-gray-500">@lang('simo-services::app.admin.reservations.statistics.empty')</p>
                @endforelse
            </div>
        </div>
    </div>
</x-admin::layouts>
