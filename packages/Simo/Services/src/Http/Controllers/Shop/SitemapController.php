<?php

namespace Simo\Services\Http\Controllers\Shop;

use Carbon\Carbon;
use Illuminate\Http\Response;
use Simo\Services\Models\Service;
use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

class SitemapController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository,
        protected CategoryRepository $categoryRepository,
        protected ProductRepository $productRepository
    ) {}

    public function sitemapIndex(): Response
    {
        return response()
            ->view('simo-services::shop.sitemap-index', [
                'sitemaps' => [
                    [
                        'loc' => route('simo.sitemap'),
                        'lastmod' => now()->toDateString(),
                    ],
                ],
            ])
            ->header('Content-Type', 'application/xml');
    }

    public function index(): Response
    {
        $services = collect($this->serviceRepository->getAllActiveOrdered());

        $cities = collect($this->cityPageRepository->getAllActiveOrdered());

        $categories = collect($this->categoryRepository->getAll(['status' => 1, 'only_children' => true, 'locale' => 'fr', 'limit' => 100])->items());

        $products = collect();

        $page = 1;

        do {
            request()->merge(['page' => $page]);

            $result = $this->productRepository->getAll(['status' => 1, 'limit' => 48]);

            $products = $products->merge($result->items());

            $page++;
        } while ($result->hasMorePages());

        $contentLastmod = collect([$services, $cities, $categories, $products])
            ->flatten(1)
            ->map(fn ($item) => $item->updated_at)
            ->filter()
            ->max();

        $contentLastmod = $contentLastmod ? Carbon::parse($contentLastmod)->toDateString() : now()->toDateString();

        $pages = [
            ['route' => 'shop.home.index'],
            ['route' => 'simo.services.index'],
            ['route' => 'simo.estimator.index'],
            ['route' => 'simo.services.pillar.electricite'],
            ['route' => 'simo.services.pillar.mdf'],
            ['route' => 'simo.services.pillar.salon'],
            ['route' => 'simo.services.pillar.climatisation'],
            ['route' => 'simo.services.pillar.design'],
            ['route' => 'simo.services.pillar.industrie'],
            ['route' => 'simo.services.pillar.maintenance'],
            ['route' => 'simo.services.pillar.piscines'],
            ['route' => 'simo.services.pillar.puits'],
            ['route' => 'simo.pages.how-it-works'],
            ['route' => 'simo.pages.realisations'],
            ['route' => 'simo.pages.reviews'],
            ['route' => 'simo.pages.zones'],
            ['route' => 'simo.catalogues.index'],
            ['route' => 'simo.reservations.create'],
        ];

        foreach (['prix-electricien-maroc', 'prix-placard-dressing-maroc', 'prix-salon-marocain-maroc', 'comment-lire-un-devis', 'prix-climatisation-maroc', 'prix-design-maison-maroc', 'prix-electricite-industrielle-maroc', 'prix-maintenance-maroc', 'prix-piscine-maroc', 'prix-puits-maroc', 'prix-mdf-maroc', 'prix-cable-electrique-maroc', 'prix-spot-led-lustre-maroc', 'prix-tableau-electrique-maroc', 'prix-tissu-mousse-salon-maroc'] as $guide) {
            $pages[] = ['route' => 'simo.guides.show', 'params' => ['slug' => $guide]];
        }

        foreach (array_keys((array) trans('simo-services::app.shop.quartiers.list')) as $quartier) {
            $pages[] = ['route' => 'simo.quartiers.show', 'params' => ['slug' => $quartier]];
        }

        $urls = [];

        foreach ($pages as $page) {
            $alternates = [];

            foreach (['fr', 'ar', 'en'] as $locale) {
                $alternates[$locale] = $this->localizedUrl($page['route'], $locale, $page['params'] ?? []);
            }

            $urls = array_merge($urls, $this->localizedEntries($alternates, $contentLastmod));
        }

        foreach ($services as $service) {
            $alternates = [];

            foreach (['fr', 'ar', 'en'] as $locale) {
                $alternates[$locale] = $this->localizedUrl('simo.services.show', $locale, ['slug' => $service->slug]);
            }

            $urls = array_merge($urls, $this->localizedEntries($alternates, $this->lastmod($service->updated_at, $contentLastmod)));
        }

        foreach ($cities as $city) {
            $alternates = [];

            foreach (['fr', 'ar', 'en'] as $locale) {
                $alternates[$locale] = $this->localizedUrl('simo.cities.show', $locale, ['slug' => $city->slug]);
            }

            $urls = array_merge($urls, $this->localizedEntries($alternates, $this->lastmod($city->updated_at, $contentLastmod)));
        }

        foreach (array_keys(Service::CATEGORIES) as $pillar) {
            $path = public_path('vendor/simo-services/catalogues/catalogue-'.$pillar.'.pdf');

            $urls[] = [
                'loc' => asset('vendor/simo-services/catalogues/catalogue-'.$pillar.'.pdf'),
                'lastmod' => file_exists($path) ? date('Y-m-d', filemtime($path)) : $contentLastmod,
            ];
        }

        foreach ($categories as $category) {
            if (! $category->slug) {
                continue;
            }

            $alternates = [];

            foreach (['fr', 'ar', 'en'] as $locale) {
                $alternates[$locale] = url($category->slug).'?locale='.$locale;
            }

            $urls = array_merge($urls, $this->localizedEntries($alternates, $this->lastmod($category->updated_at, $contentLastmod)));
        }

        foreach ($products as $product) {
            if (! $product->url_key) {
                continue;
            }

            $alternates = [];

            foreach (['fr', 'ar', 'en'] as $locale) {
                $alternates[$locale] = url($product->url_key).'?locale='.$locale;
            }

            $urls = array_merge($urls, $this->localizedEntries($alternates, $this->lastmod($product->updated_at, $contentLastmod)));
        }

        return response()
            ->view('simo-services::shop.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }

    private function localizedEntries(array $alternates, string $lastmod): array
    {
        $alternates['x-default'] = $alternates['ar'];

        $entries = [];

        foreach (['fr', 'ar', 'en'] as $locale) {
            $entries[] = [
                'loc' => $alternates[$locale],
                'alternates' => $alternates,
                'lastmod' => $lastmod,
            ];
        }

        return $entries;
    }

    private function lastmod($updatedAt, string $fallback): string
    {
        return $updatedAt ? Carbon::parse($updatedAt)->toDateString() : $fallback;
    }

    private function localizedUrl(string $route, string $locale, array $params = []): string
    {
        return route($route, $params).'?locale='.$locale;
    }
}
