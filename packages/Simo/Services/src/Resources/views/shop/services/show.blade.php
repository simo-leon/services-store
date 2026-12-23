@php
    $serviceSchema = [
        '@type' => 'Service',
        'name' => $service->nameFor(),
        'description' => $service->descriptionFor(),
        'areaServed' => $cities->map(fn ($city) => $city->nameFor())->all(),
        'provider' => [
            '@type' => 'LocalBusiness',
            'name' => 'Squidlux',
            'telephone' => '+212645174924',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => trans('simo-services::app.shop.common.address'),
                'addressLocality' => 'Casablanca',
                'addressCountry' => 'MA',
            ],
        ],
    ];

    if ($service->price_from) {
        $serviceSchema['offers'] = [
            '@type' => 'Offer',
            'price' => $service->price_from,
            'priceCurrency' => 'MAD',
            'priceSpecification' => [
                '@type' => 'PriceSpecification',
                'price' => $service->price_from,
                'priceCurrency' => 'MAD',
            ],
        ];
    }
@endphp

@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.service.title', ['name' => $service->nameFor(), 'price' => $service->price_from])" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.service.description', ['name' => $service->nameFor(), 'description' => $service->descriptionFor()])" />
    <link rel="canonical" href="{{ url()->full() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Squidlux" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.service.title', ['name' => $service->nameFor(), 'price' => $service->price_from])" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.service.description', ['name' => $service->nameFor(), 'description' => $service->descriptionFor()])" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ $service->imageUrl() }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.seo.service.title', ['name' => $service->nameFor(), 'price' => $service->price_from])" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.seo.service.description', ['name' => $service->nameFor(), 'description' => $service->descriptionFor()])" />
    <meta name="twitter:image" content="{{ $service->imageUrl() }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.services.show', ['slug' => $service->slug]) }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.services.show', ['slug' => $service->slug]) }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.services.show', ['slug' => $service->slug]) }}?locale=en" />

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                $serviceSchema,
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        ['@type' => 'Question', 'name' => trans('simo-services::app.shop.services.faq.q1'), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trans('simo-services::app.shop.services.faq.a1')]],
                        ['@type' => 'Question', 'name' => trans('simo-services::app.shop.services.faq.q2'), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trans('simo-services::app.shop.services.faq.a2')]],
                        ['@type' => 'Question', 'name' => trans('simo-services::app.shop.services.faq.q3'), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trans('simo-services::app.shop.services.faq.a3')]],
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => trans('simo-services::app.shop.nav.services'), 'item' => route('simo.services.index')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => trans('simo-services::app.shop.categories.'.$service->category), 'item' => route('simo.services.pillar.'.$service->category)],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $service->nameFor(), 'item' => url()->current()],
                    ],
                ],
                ...$reviews->map(fn ($review) => [
                    '@type' => 'Review',
                    'author' => ['@type' => 'Person', 'name' => $review->customer_name],
                    'reviewRating' => ['@type' => 'Rating', 'ratingValue' => $review->review_rating, 'bestRating' => 5],
                    'reviewBody' => $review->review_comment,
                    'datePublished' => $review->reviewed_at?->toDateString(),
                    'itemReviewed' => ['@type' => 'Service', 'name' => $service->nameFor()],
                ])->all(),
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.service.title', ['name' => $service->nameFor(), 'price' => $service->price_from])
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-10">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            <a href="{{ route('simo.services.index') }}" class="underline">@lang('simo-services::app.shop.nav.services')</a>
            /
            <a href="{{ route('simo.services.pillar.'.$service->category) }}" class="underline">@lang('simo-services::app.shop.categories.'.$service->category)</a>
            /
            {{ $service->nameFor() }}
        </p>

        <div class="mt-6 grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <img src="{{ $service->imageUrl() }}" alt="{{ $service->nameFor() }}" class="h-64 w-full rounded-xl object-cover md:h-80" loading="lazy" />

                <h1 class="mt-6 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $service->nameFor() }}
                </h1>

                <p class="mt-4 text-base leading-relaxed text-gray-700 dark:text-gray-300">
                    {{ $service->descriptionFor() }}
                </p>

                @if ($service->noteFor())
                    <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-700 dark:bg-amber-900/30">
                        <p class="text-sm font-semibold text-amber-900 dark:text-amber-200">
                            @lang('simo-services::app.shop.services.note')
                        </p>
                        <p class="mt-1 text-sm text-amber-800 dark:text-amber-100">
                            {{ $service->noteFor() }}
                        </p>
                    </div>
                @endif

                <div class="mt-8 overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 text-start dark:border-gray-700">
                                <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.nav.services')</th>
                                <th class="px-4 py-3 font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.services.from')</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $service->nameFor() }}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-bold text-gray-900 dark:text-white">{{ $service->priceLabel() }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                    @lang('simo-services::app.shop.common.devis-24h') · @lang('simo-services::app.shop.common.no-payment')
                </p>

                @if (in_array($service->slug, ['habillage-mural-mdf', 'placard-sur-mesure', 'dressing-sur-mesure', 'meuble-tv-sur-mesure']))
                    @include('simo-services::shop.partials.mdf-estimator', ['mdfEstDefault' => $service->slug])
                @endif

                <section class="mt-10">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.services.faq.title')</h2>

                    <div class="mt-4 space-y-4">
                        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                            <p class="font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.services.faq.q1')</p>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.services.faq.a1')</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                            <p class="font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.services.faq.q2')</p>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.services.faq.a2')</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                            <p class="font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.services.faq.q3')</p>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.services.faq.a3')</p>
                        </div>
                    </div>
                </section>

                @php
                    $serviceGuide = [
                        'electricite' => 'prix-electricien-maroc',
                        'mdf' => 'prix-placard-dressing-maroc',
                        'salon' => 'prix-salon-marocain-maroc',
                        'climatisation' => 'prix-climatisation-maroc',
                        'design' => 'prix-design-maison-maroc',
                        'industrie' => 'prix-electricite-industrielle-maroc',
                        'maintenance' => 'prix-maintenance-maroc',
                        'piscines' => 'prix-piscine-maroc',
                        'puits' => 'prix-puits-maroc',
                    ][$service->category] ?? null;
                @endphp

                @if ($serviceGuide)
                    <section class="mt-10">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.hub.guides-title')</h2>

                        <p class="mt-2 text-base">
                            <a href="{{ route('simo.guides.show', ['slug' => $serviceGuide]) }}" class="font-medium text-gray-900 underline dark:text-white">
                                @lang('simo-services::app.shop.guides.'.$serviceGuide.'.title')
                            </a>
                        </p>
                    </section>
                @endif

                <section class="mt-10">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.nav.zones')</h2>

                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($cities as $city)
                            <a href="{{ route('simo.cities.show', ['slug' => $city->slug]) }}" class="rounded-full border border-gray-200 bg-white px-3 py-1 text-sm text-gray-700 underline dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ $city->nameFor() }}</a>
                        @endforeach
                    </div>
                </section>

                @if ($reviews->count())
                    <section class="mt-10">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pages.reviews.title')</h2>

                        <div class="mt-4 space-y-4">
                            @foreach ($reviews as $review)
                                <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                                    <p class="text-sm font-semibold text-amber-500">{{ str_repeat('★', (int) $review->review_rating) }}</p>
                                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $review->review_comment }}</p>
                                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ $review->customer_name }}</p>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <div>
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ $service->priceLabel() }}
                    </p>

                    <a
                        href="{{ route('simo.reservations.create', ['service' => $service->slug]) }}"
                        class="mt-4 block rounded-md bg-gray-900 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900"
                    >
                        @lang('simo-services::app.shop.services.book')
                    </a>

                    <div class="mt-3">
                        @include('simo-services::shop.partials.whatsapp-button')
                    </div>

                    <a href="{{ asset('vendor/simo-services/catalogues/catalogue-'.$service->category.'.pdf') }}" download target="_blank" rel="noopener" class="mt-3 block rounded-md bg-amber-500 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-amber-600">
                        @lang('simo-services::app.shop.catalogues.download-pillar', ['name' => trans('simo-services::app.shop.categories.'.$service->category)])
                    </a>

                    <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                        @lang('simo-services::app.shop.common.no-payment')
                    </p>
                </div>
            </div>
        </div>

        @include('simo-services::shop.partials.inquiry-form')

        @if ($related->count())
            <section class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.services.related-title', ['category' => trans('simo-services::app.shop.categories.'.$service->category)])
                </h2>

                <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related->take(6) as $relatedService)
                        @include('simo-services::shop.partials.service-card', ['service' => $relatedService])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-shop::layouts>
