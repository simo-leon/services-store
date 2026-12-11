<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
    <img src="{{ $service->imageUrl() }}" alt="{{ $service->nameFor() }}" class="simo-card-img-sm w-full object-cover" loading="lazy" />

    <div class="p-5">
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
</div>
