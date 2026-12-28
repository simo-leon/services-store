@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.description')" />
    <link rel="canonical" href="{{ route('simo.guides.show', ['slug' => $slug]) }}?locale={{ app()->getLocale() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Squidlux" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.title')" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.description')" />
    <meta property="og:url" content="{{ route('simo.guides.show', ['slug' => $slug]) }}?locale={{ app()->getLocale() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/'.($category ? $category.'.jpg' : 'hero.jpg')).'?v=20261223b' }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.title')" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.seo.guide.'.$slug.'.description')" />
    <meta name="twitter:image" content="{{ asset('vendor/simo-services/images/'.($category ? $category.'.jpg' : 'hero.jpg')).'?v=20261223b' }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.guides.show', ['slug' => $slug]) }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.guides.show', ['slug' => $slug]) }}?locale=ar" />
    <link rel="alternate" hreflang="x-default" href="{{ route('simo.guides.show', ['slug' => $slug]) }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.guides.show', ['slug' => $slug]) }}?locale=en" />

    @php
        $guideFaq = trans('simo-services::app.shop.guides.'.$slug.'.faq');
    @endphp

    @if (is_array($guideFaq))
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => collect($guideFaq)->map(fn ($item) => [
                    '@type' => 'Question',
                    'name' => $item['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                ])->all(),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endif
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

        @php
            $priceTable = trans('simo-services::app.shop.guides.'.$slug.'.price-table');
            $priceNote = trans('simo-services::app.shop.guides.'.$slug.'.price-note');
        @endphp

        @if (is_array($priceTable))
            <section class="mt-10">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $priceTable['title'] }}</h2>

                <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 text-left dark:border-gray-700">
                                @foreach ($priceTable['headers'] as $header)
                                    <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($priceTable['rows'] as $row)
                                <tr class="border-b border-gray-100 last:border-0 dark:border-gray-700">
                                    @foreach ($row as $cell)
                                        <td class="px-4 py-3 {{ $loop->last ? 'whitespace-nowrap font-bold text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-300' }}">{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if (is_string($priceNote) && ! str_contains($priceNote, 'simo-services::'))
                    <p class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-400">{{ $priceNote }}</p>
                @endif
            </section>
        @endif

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

            @include('simo-services::shop.partials.whatsapp-button', [
                'message' => is_string($whatsappMessage = trans('simo-services::app.shop.guides.'.$slug.'.whatsapp-message')) && ! str_contains($whatsappMessage, 'simo-services::') ? $whatsappMessage : null,
            ])

            <a href="{{ route('simo.estimator.index') }}" class="rounded-md border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:text-white dark:hover:bg-gray-800">
                @lang('simo-services::app.shop.nav.estimator')
            </a>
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

        @php
            $guideFaqItems = trans('simo-services::app.shop.guides.'.$slug.'.faq');
            $citiesTitle = trans('simo-services::app.shop.guides.'.$slug.'.cities-title');
            $citiesText = trans('simo-services::app.shop.guides.'.$slug.'.cities-text');
        @endphp

        @if (is_array($guideFaqItems))
            <section class="mt-10">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.services.faq.title')</h2>

                <div class="mt-4 space-y-5">
                    @foreach ($guideFaqItems as $item)
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $item['q'] }}</p>
                            <p class="mt-1 text-base leading-relaxed text-gray-700 dark:text-gray-300">{{ $item['a'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if (is_string($citiesTitle) && ! str_contains($citiesTitle, 'simo-services::'))
            <section class="mt-10">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $citiesTitle }}</h2>
                <p class="mt-2 text-base leading-relaxed text-gray-700 dark:text-gray-300">{{ $citiesText }}</p>

                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($cities as $city)
                        <a href="{{ route('simo.cities.show', ['slug' => $city->slug]) }}" class="rounded-full border border-gray-200 bg-white px-3 py-1 text-sm text-gray-700 underline dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ $city->nameFor() }}</a>
                    @endforeach
                </div>
            </section>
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
