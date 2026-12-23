<a href="{{ route('simo.services.pillar.'.$category) }}" class="simo-reveal group overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
    <img src="{{ asset('vendor/simo-services/images/'.$category.'.jpg?v=20261223b') }}" alt="@lang('simo-services::app.shop.categories.'.$category)" class="simo-card-img w-full object-cover transition group-hover:scale-105" loading="lazy" decoding="async" />

    <div class="p-5">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.categories.'.$category)
        </h3>

        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
            @lang('simo-services::app.shop.hub.'.$category.'-desc')
        </p>

        <p class="mt-3 text-sm font-medium text-amber-600 dark:text-amber-400">
            {{ $services->count() }} @lang('simo-services::app.shop.nav.services') →
        </p>
    </div>
</a>
