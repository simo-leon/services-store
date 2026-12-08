<x-admin::layouts>
    <x-slot:title>
        @lang('simo-services::app.admin.inquiries.title')
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('simo-services::app.admin.inquiries.title')
        </p>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-700 dark:bg-green-900/30 dark:text-green-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.simo.services.inquiries.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ $currentStatus ? 'bg-white text-gray-800 border border-gray-300 dark:bg-gray-800 dark:text-white' : 'bg-gray-900 text-white dark:bg-white dark:text-gray-900' }}">
            @lang('simo-services::app.admin.reservations.filter-all') ({{ array_sum($counts) }})
        </a>

        @foreach ($statuses as $status)
            <a href="{{ route('admin.simo.services.inquiries.index', ['status' => $status]) }}" class="rounded-md px-3 py-2 text-sm font-medium {{ $currentStatus === $status ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900' : 'bg-white text-gray-800 border border-gray-300 dark:bg-gray-800 dark:text-white' }}">
                @lang('simo-services::app.admin.inquiries.status.'.$status) ({{ $counts[$status] ?? 0 }})
            </a>
        @endforeach
    </div>

    <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
        @if ($inquiries->count())
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left dark:border-gray-700">
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.inquiries.table.name')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.inquiries.table.phone')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.inquiries.table.question')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.inquiries.table.status')</th>
                        <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.admin.inquiries.table.created')</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inquiries as $inquiry)
                        <tr class="border-b border-gray-100 last:border-0 dark:border-gray-700">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $inquiry->name }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                <a href="tel:{{ $inquiry->phone }}" class="underline">{{ $inquiry->phone }}</a>
                            </td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ \Illuminate\Support\Str::limit($inquiry->question, 80) }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">@lang('simo-services::app.admin.inquiries.status.'.$inquiry->status)</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $inquiry->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.simo.services.inquiries.show', ['id' => $inquiry->id]) }}" class="rounded-md bg-gray-900 px-3 py-1.5 text-xs font-medium text-white dark:bg-white dark:text-gray-900">
                                    →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-4 py-3">
                {{ $inquiries->links() }}
            </div>
        @else
            <p class="px-4 py-6 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-services::app.admin.inquiries.empty')
            </p>
        @endif
    </div>
</x-admin::layouts>
