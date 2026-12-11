@php
    $clientWhatsapp = \Simo\Services\Support\PhoneHelper::normalizeWhatsApp($reservation->phone);
    $confirmMessage = trans('simo-services::app.admin.reservations.whatsapp-confirm-message', [
        'name' => $reservation->customer_name,
        'reference' => $reservation->reference,
        'service' => $reservation->service_label,
        'date' => $reservation->service_date->format('Y-m-d'),
        'slot' => $reservation->time_slot,
    ]);
@endphp

<x-admin::layouts>
    <x-slot:title>
        {{ $reservation->reference }}
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            {{ $reservation->reference }}
        </p>

        <div class="flex flex-wrap items-center gap-3">
            @if ($clientWhatsapp !== '')
                <a
                    href="https://wa.me/{{ $clientWhatsapp }}?text={{ urlencode($confirmMessage) }}"
                    target="_blank"
                    rel="noopener"
                    class="rounded-md bg-green-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-green-700"
                >
                    @lang('simo-services::app.admin.reservations.whatsapp-confirm')
                </a>
            @endif

            <a href="{{ route('admin.simo.services.reservations.index') }}" class="text-sm font-medium text-gray-700 underline dark:text-gray-300">
                ← @lang('simo-services::app.admin.reservations.title')
            </a>
        </div>
    </div>

    <div class="mt-4 grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between border-b border-gray-100 pb-2 dark:border-gray-700">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.reservations.table.service')</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $reservation->service_label }}</dd>
                </div>
                <div class="flex justify-between border-b border-gray-100 pb-2 dark:border-gray-700">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.reservations.table.customer')</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $reservation->customer_name }}</dd>
                </div>
                <div class="flex justify-between border-b border-gray-100 pb-2 dark:border-gray-700">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.reservations.table.phone')</dt>
                    <dd class="text-gray-900 dark:text-white">
                        <a href="tel:{{ $reservation->phone }}" class="underline">{{ $reservation->phone }}</a>
                    </dd>
                </div>
                <div class="flex justify-between border-b border-gray-100 pb-2 dark:border-gray-700">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.reservations.table.city')</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $cityName }}</dd>
                </div>
                <div class="flex justify-between border-b border-gray-100 pb-2 dark:border-gray-700">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.reservations.table.date')</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $reservation->service_date->format('Y-m-d') }} · {{ $reservation->time_slot }}</dd>
                </div>
                <div class="flex justify-between border-b border-gray-100 pb-2 dark:border-gray-700">
                    <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.reservations.table.created')</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $reservation->created_at->format('Y-m-d H:i') }}</dd>
                </div>
                @if ($reservation->notes)
                    <div>
                        <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.reservations.notes')</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $reservation->notes }}</dd>
                    </div>
                @endif
                @if ($reservation->review_rating)
                    <div>
                        <dt class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.reservations.review')</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $reservation->review_rating }} / 5
                            @if ($reservation->reviewed_at)
                                · {{ $reservation->reviewed_at->format('Y-m-d') }}
                            @endif
                        </dd>
                        @if ($reservation->review_comment)
                            <dd class="mt-1 text-gray-900 dark:text-white">{{ $reservation->review_comment }}</dd>
                        @endif
                    </div>
                @endif
            </dl>

            @if ($reservation->files->count())
                <div class="mt-6 border-t border-gray-100 pt-4 dark:border-gray-700">
                    <p class="font-medium text-gray-500 dark:text-gray-400">@lang('simo-services::app.admin.reservations.files')</p>

                    <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($reservation->files as $file)
                            <a href="{{ $file->url() }}" target="_blank" class="group overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                                @if ($file->isImage())
                                    <img src="{{ $file->url() }}" alt="{{ $file->original_name }}" class="aspect-square w-full object-cover transition group-hover:scale-105" />
                                @else
                                    <span class="flex aspect-square w-full items-center justify-center bg-gray-100 text-sm font-bold text-gray-600 dark:bg-gray-700 dark:text-gray-300">PDF</span>
                                @endif
                                <span class="block truncate px-2 py-1.5 text-xs text-gray-700 dark:text-gray-300">{{ $file->original_name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <form method="POST" action="{{ route('admin.simo.services.reservations.update', ['id' => $reservation->id]) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-900 dark:text-white">
                        @lang('simo-services::app.admin.reservations.table.status')
                    </label>
                    <select name="status" id="status" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" {{ $reservation->status === $status ? 'selected' : '' }}>
                                @lang('simo-services::app.admin.reservations.status.'.$status)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="admin_note" class="block text-sm font-medium text-gray-900 dark:text-white">
                        @lang('simo-services::app.admin.reservations.admin-note')
                    </label>
                    <textarea name="admin_note" id="admin_note" rows="4" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('admin_note', $reservation->admin_note) }}</textarea>
                </div>

                <button type="submit" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-gray-900">
                    @lang('simo-services::app.admin.reservations.save')
                </button>
            </form>
        </div>
    </div>
</x-admin::layouts>
