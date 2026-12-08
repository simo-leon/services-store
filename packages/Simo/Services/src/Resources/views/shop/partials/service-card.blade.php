<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
        {{ $service->nameFor() }}
    </h3>

    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
        {{ $service->descriptionFor() }}
    </p>

    <p class="mt-3 text-base font-bold text-gray-900 dark:text-white">
        {{ $service->priceLabel() }}
    </p>

    <a
        href="{{ route('simo.services.show', ['slug' => $service->slug]) }}"
        class="mt-4 inline-block rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900"
    >
        @lang('simo-services::app.shop.services.view')
    </a>
</div>
