<article class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
    <img src="{{ asset('vendor/simo-services/images/'.(\Simo\Services\Models\Service::CATALOGUE_IMAGES[$catalogue['pillar']] ?? $catalogue['pillar'].'.jpg')).'?v=20261223b' }}" alt="{{ $catalogue['name'] }}" class="simo-catalogue-img w-full object-cover" loading="lazy" decoding="async" />

    <div class="flex grow flex-col p-5">
        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $catalogue['name'] }}</h3>

        <p class="simo-clamp-2 mt-2 grow text-sm text-gray-600 dark:text-gray-300">{{ $catalogue['description'] }}</p>

        <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
            @lang('simo-services::app.shop.catalogues.services-count', ['count' => $catalogue['services_count']])
            @if ($catalogue['size'])
                · PDF {{ $catalogue['size'] }}
            @endif
        </p>

        <a href="{{ $catalogue['url'] }}" download target="_blank" rel="noopener" class="mt-4 block rounded-md bg-amber-500 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-amber-600">
            @lang('simo-services::app.shop.catalogues.download')
        </a>
    </div>
</article>
