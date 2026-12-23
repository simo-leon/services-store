@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.description')" />
    <link rel="canonical" href="{{ url()->full() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Squidlux" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.title')" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.description')" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_MA' : (app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US') }}" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/'.$category.'.jpg?v=20261223b') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.title')" />
    <meta name="twitter:description" content="@lang('simo-services::app.shop.seo.pillar.'.$category.'.description')" />
    <meta name="twitter:image" content="{{ asset('vendor/simo-services/images/'.$category.'.jpg?v=20261223b') }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('simo.services.pillar.'.$category) }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('simo.services.pillar.'.$category) }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('simo.services.pillar.'.$category) }}?locale=en" />

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => trans('simo-services::app.shop.nav.services'), 'item' => route('simo.services.index')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => trans('simo-services::app.shop.categories.'.$category), 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect([1, 2, 3, 4])->map(fn ($i) => [
                '@type' => 'Question',
                'name' => trans('simo-services::app.shop.pillar-faq.'.$category.'.q'.$i),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => trans('simo-services::app.shop.pillar-faq.'.$category.'.a'.$i)],
            ])->all(),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>

    @if ($reviews->count())
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@graph' => $reviews->map(fn ($review) => [
                    '@type' => 'Review',
                    'author' => ['@type' => 'Person', 'name' => $review->customer_name],
                    'reviewRating' => ['@type' => 'Rating', 'ratingValue' => $review->review_rating, 'bestRating' => 5],
                    'reviewBody' => $review->review_comment,
                    'datePublished' => $review->reviewed_at?->toDateString(),
                    'itemReviewed' => ['@type' => 'Service', 'name' => trans('simo-services::app.shop.categories.'.$category)],
                ])->all(),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endif
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.pillar.'.$category.'.title')
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-6 md:py-10">
        <section class="relative overflow-hidden rounded-2xl">
            <img src="{{ asset('vendor/simo-services/images/'.$category.'.jpg?v=20261223b') }}" alt="@lang('simo-services::app.shop.categories.'.$category)" class="absolute inset-0 h-full w-full object-cover" fetchpriority="high" decoding="async" />

            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-black/20"></div>

            <div class="relative px-6 py-12 md:px-10 md:py-16">
                <p class="text-sm text-gray-200">
                    <a href="{{ route('simo.services.index') }}" class="underline">@lang('simo-services::app.shop.nav.services')</a>
                    /
                    @lang('simo-services::app.shop.categories.'.$category)
                </p>

                <h1 class="mt-3 max-w-2xl text-3xl font-bold leading-tight text-white md:text-4xl">
                    @lang('simo-services::app.shop.categories.'.$category)
                </h1>

                <p class="mt-3 max-w-2xl text-base text-gray-100">
                    @lang('simo-services::app.shop.pillar.'.$category.'-intro')
                </p>

                <p class="mt-2 max-w-2xl text-sm text-gray-200">
                    @lang('simo-services::app.shop.categories.'.$category.'-desc')
                </p>

                <div class="mt-6">
                    <a href="{{ asset('vendor/simo-services/catalogues/catalogue-'.$category.'.pdf') }}" download target="_blank" rel="noopener" class="inline-block rounded-md bg-amber-500 px-5 py-3 text-sm font-semibold text-white hover:bg-amber-600">
                        @lang('simo-services::app.shop.catalogues.download-pillar', ['name' => trans('simo-services::app.shop.categories.'.$category)])
                    </a>
                </div>

                @php
                    $pillarGuide = [
                        'electricite' => 'prix-electricien-maroc',
                        'mdf' => 'prix-placard-dressing-maroc',
                        'salon' => 'prix-salon-marocain-maroc',
                        'climatisation' => 'prix-climatisation-maroc',
                        'design' => 'prix-design-maison-maroc',
                        'industrie' => 'prix-electricite-industrielle-maroc',
                        'maintenance' => 'prix-maintenance-maroc',
                        'piscines' => 'prix-piscine-maroc',
                        'puits' => 'prix-puits-maroc',
                    ][$category] ?? null;
                @endphp

                @if ($pillarGuide)
                    <p class="mt-4 text-sm">
                        <a href="{{ route('simo.guides.show', ['slug' => $pillarGuide]) }}" class="font-medium text-white underline">
                            @lang('simo-services::app.shop.guides.'.$pillarGuide.'.title')
                        </a>
                    </p>
                @endif
            </div>
        </section>

        @if ($category === 'design')
            <section class="mt-10">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.design.steps-title')
                </h2>

                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.design.step-1-title')</p>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.design.step-1-text')</p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.design.step-2-title')</p>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.design.step-2-text')</p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.design.step-3-title')</p>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.design.step-3-text')</p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-lg font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.design.step-4-title')</p>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.design.step-4-text')</p>
                    </div>
                </div>
            </section>
        @endif

        @if ($category === 'mdf')
            @include('simo-services::shop.partials.mdf-estimator')
        @endif

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                @include('simo-services::shop.partials.service-card', ['service' => $service])
            @endforeach
        </div>

        <section class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.services.faq.title')</h2>

            <div class="mt-4 space-y-4">
                @foreach ([1, 2, 3, 4] as $i)
                    <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                        <p class="font-semibold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pillar-faq.'.$category.'.q'.$i)</p>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.pillar-faq.'.$category.'.a'.$i)</p>
                    </div>
                @endforeach
            </div>
        </section>

        @if ($category === 'electricite')
            <section class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.quartiers.title')</h2>

                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.quartiers.note')</p>

                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach (trans('simo-services::app.shop.quartiers.list') as $quartierSlug => $quartier)
                        <a href="{{ route('simo.quartiers.show', ['slug' => $quartierSlug]) }}" class="rounded-full border border-gray-200 bg-white px-3 py-1 text-sm text-gray-700 underline dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ $quartier }}</a>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.nav.zones')</h2>

            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($cities as $city)
                    <a href="{{ route('simo.cities.show', ['slug' => $city->slug]) }}" class="rounded-full border border-gray-200 bg-white px-3 py-1 text-sm text-gray-700 underline dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ $city->nameFor() }}</a>
                @endforeach
            </div>
        </section>

        @if ($reviews->count())
            <section class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.pages.reviews.title')</h2>

                <div class="mt-4 space-y-4">
                    @foreach ($reviews as $review)
                        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                            <p class="text-sm font-semibold text-amber-500">{{ str_repeat('★', (int) $review->review_rating) }}</p>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $review->review_comment }}</p>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ $review->customer_name }} — {{ $review->service?->nameFor() ?? $review->service_label }}</p>
                        </div>
                    @endforeach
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
    </div>
</x-shop::layouts>
