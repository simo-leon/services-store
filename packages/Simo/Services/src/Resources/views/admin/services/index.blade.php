<x-admin::layouts>
    <x-slot:title>
        @lang('simo-services::app.admin.services.title')
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('simo-services::app.admin.services.title')
        </p>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-700 dark:bg-green-900/30 dark:text-green-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-200 text-left dark:border-gray-700">
                    <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.services.table.name')</th>
                    <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.services.table.category')</th>
                    <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.services.table.price')</th>
                    <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.services.table.active')</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr class="border-b border-gray-100 last:border-0 dark:border-gray-700">
                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $service->nameFor('fr') }}</td>
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300">@lang('simo-services::app.shop.categories.'.$service->category)</td>
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $service->priceLabel('fr') }}</td>
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $service->is_active ? '✓' : '—' }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.simo.services.services.edit', ['id' => $service->id]) }}" class="rounded-md bg-gray-900 px-3 py-1.5 text-xs font-medium text-white dark:bg-white dark:text-gray-900">
                                →
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin::layouts>
