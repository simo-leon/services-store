@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.description')" />
    <link rel="canonical" href="{{ url()->full() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Squidlux" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.title')" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.description')" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/hero.jpg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.title')" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.description')" />
    <meta name="twitter:image" content="{{ asset('vendor/simo-services/images/hero.jpg') }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.guides.show', ['slug' => $slug]) }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.guides.show', ['slug' => $slug]) }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.guides.show', ['slug' => $slug]) }}?locale=en" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.guide.'.$slug.'.title')
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.guides.'.$slug.'.title')
        </h1>

        <p class="mt-3 text-base leading-relaxed text-gray-700 dark:text-gray-300">
            @lang('simo-services::app.shop.guides.'.$slug.'.intro')
        </p>

        @foreach (trans('simo-services::app.shop.guides.'.$slug.'.sections') as $section)
            <section class="mt-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $section['title'] }}</h2>
                <p class="mt-2 text-base leading-relaxed text-gray-700 dark:text-gray-300">{{ $section['text'] }}</p>
            </section>
        @endforeach

        @if ($tableServices->count())
            <section class="mt-10">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.nav.services')
                </h2>

                <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 text-left dark:border-gray-700">
                                <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.nav.services')</th>
                                <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.services.from')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tableServices as $service)
                                <tr class="border-b border-gray-100 last:border-0 dark:border-gray-700">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('simo.services.show', ['slug' => $service->slug]) }}" class="font-medium text-gray-900 underline dark:text-white">
                                            {{ $service->nameFor() }}
                                        </a>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 font-bold text-gray-900 dark:text-white">{{ $service->priceLabel() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('simo.reservations.create') }}" class="rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900">
                @lang('simo-services::app.shop.hub.cta')
            </a>

            @include('simo-services::shop.partials.whatsapp-button')
        </div>

        <p class="mt-6 text-sm text-gray-500 dark:text-gray-400">
            @lang('simo-services::app.shop.common.no-payment')
        </p>

        @if ($category)
            <p class="mt-6 text-base">
                <a href="{{ route('simo.services.pillar.'.$category) }}" class="font-medium text-gray-900 underline dark:text-white">
                    @lang('simo-services::app.shop.categories.'.$category)
                </a>
            </p>
        @endif

        <section class="mt-10">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.hub.guides-title')</h2>

            <div class="mt-4 space-y-2">
                @foreach ($allGuides as $guide)
                    @if ($guide !== $slug)
                        <p class="text-base">
                            <a href="{{ route('simo.guides.show', ['slug' => $guide]) }}" class="font-medium text-gray-900 underline dark:text-white">
                                @lang('simo-services::app.shop.guides.'.$guide.'.title')
                            </a>
                        </p>
                    @endif
                @endforeach
            </div>
        </section>
    </div>
</x-shop::layouts>
