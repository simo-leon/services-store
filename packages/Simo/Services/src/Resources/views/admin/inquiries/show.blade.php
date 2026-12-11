<x-admin::layouts>
    <x-slot:title>
        @lang('simo-services::app.admin.inquiries.title')
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            {{ $inquiry->name }} — {{ $inquiry->phone }}
        </p>

        <a href="{{ route('admin.simo.services.inquiries.index') }}" class="text-sm font-medium text-gray-600 underline dark:text-gray-300">
            ← @lang('simo-services::app.admin.inquiries.title')
        </a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <dl class="space-y-4 text-sm">
                <div>
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.inquiries.table.name')</dt>
                    <dd class="mt-1 text-gray-900 dark:text-white">{{ $inquiry->name }}</dd>
                </div>

                <div>
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.inquiries.table.phone')</dt>
                    <dd class="mt-1 text-gray-900 dark:text-white">
                        <a href="tel:{{ $inquiry->phone }}" class="underline">{{ $inquiry->phone }}</a>
                        ·
                        <a href="https://wa.me/{{ \Simo\Services\Support\PhoneHelper::normalizeWhatsApp($inquiry->phone) }}" target="_blank" rel="noopener" class="underline">WhatsApp</a>
                    </dd>
                </div>

                <div>
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.inquiries.table.question')</dt>
                    <dd class="mt-1 whitespace-pre-line text-gray-900 dark:text-white">{{ $inquiry->question }}</dd>
                </div>

                <div>
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.inquiries.table.created')</dt>
                    <dd class="mt-1 text-gray-900 dark:text-white">{{ $inquiry->created_at->format('Y-m-d H:i') }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <form method="POST" action="{{ route('admin.simo.services.inquiries.update', ['id' => $inquiry->id]) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-900 dark:text-white">
                        @lang('simo-services::app.admin.inquiries.table.status')
                    </label>
                    <select name="status" id="status" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" {{ $inquiry->status === $status ? 'selected' : '' }}>
                                @lang('simo-services::app.admin.inquiries.status.'.$status)
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">
                    @lang('simo-services::app.admin.inquiries.mark-answered')
                </button>
            </form>
        </div>
    </div>
</x-admin::layouts>
