<a href="{{ route('shop.product_or_category.index', $product->url_key) }}" class="group overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
    @if ($product->base_image_url)
        <img src="{{ $product->base_image_url }}" alt="{{ $product->name }}" class="aspect-square w-full object-cover transition group-hover:scale-105" />
    @endif

    <div class="p-4">
        <h3 class="text-sm font-semibold leading-snug text-gray-900 dark:text-white">
            {{ $product->name }}
        </h3>

        <p class="mt-2 text-base font-bold text-gray-900 dark:text-white">
            {{ number_format($product->price, 0, ',', ' ') }} DH
        </p>

        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            @lang('simo-services::app.shop.common.no-payment')
        </p>
    </div>
</a>
