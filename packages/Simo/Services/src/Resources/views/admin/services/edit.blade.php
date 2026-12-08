<x-admin::layouts>
    <x-slot:title>
        {{ $service->nameFor('fr') }}
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            {{ $service->nameFor('fr') }}
        </p>

        <a href="{{ route('admin.simo.services.services.index') }}" class="text-sm font-medium text-gray-700 underline dark:text-gray-300">
            ← @lang('simo-services::app.admin.services.title')
        </a>
    </div>

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-700 dark:bg-red-900/30 dark:text-red-200">
            <ul class="list-disc ps-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.simo.services.services.update', ['id' => $service->id]) }}" class="mt-4 space-y-6 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
        @csrf
        @method('PUT')

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="price_from" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.admin.services.table.price')
                </label>
                <input type="number" name="price_from" id="price_from" min="0" value="{{ old('price_from', $service->price_from) }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            </div>

            <div class="flex items-end gap-2 pb-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }} class="h-4 w-4" />
                <label for="is_active" class="text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.admin.services.table.active')
                </label>
            </div>
        </div>

        @foreach (['fr' => 'Français', 'ar' => 'العربية', 'en' => 'English'] as $locale => $label)
            <fieldset class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                <legend class="px-2 text-sm font-semibold text-gray-900 dark:text-white">{{ $label }}</legend>

                <div class="space-y-4">
                    <div>
                        <label for="name-{{ $locale }}" class="block text-sm font-medium text-gray-900 dark:text-white">
                            @lang('simo-services::app.admin.services.table.name')
                        </label>
                        <input type="text" name="name[{{ $locale }}]" id="name-{{ $locale }}" required maxlength="255" value="{{ old('name.'.$locale, $service->text('name', $locale)) }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                    </div>

                    <div>
                        <label for="description-{{ $locale }}" class="block text-sm font-medium text-gray-900 dark:text-white">
                            @lang('simo-services::app.admin.services.description')
                        </label>
                        <textarea name="description[{{ $locale }}]" id="description-{{ $locale }}" rows="3" required class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('description.'.$locale, $service->text('description', $locale)) }}</textarea>
                    </div>

                    <div>
                        <label for="note-{{ $locale }}" class="block text-sm font-medium text-gray-900 dark:text-white">
                            @lang('simo-services::app.shop.services.note')
                        </label>
                        <textarea name="note[{{ $locale }}]" id="note-{{ $locale }}" rows="2" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('note.'.$locale, $service->text('note', $locale)) }}</textarea>
                    </div>
                </div>
            </fieldset>
        @endforeach

        <button type="submit" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-gray-900">
            @lang('simo-services::app.admin.services.save')
        </button>
    </form>
</x-admin::layouts>
