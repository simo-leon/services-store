<?php

namespace Simo\Services\Http\Controllers\Shop;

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

    public function index(): Response
    {
        $pages = [
            ['route' => 'shop.home.index'],
            ['route' => 'simo.services.index'],
            ['route' => 'simo.estimator.index'],
            ['route' => 'simo.reservations.track'],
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

        foreach (['prix-electricien-maroc', 'prix-placard-dressing-maroc', 'prix-salon-marocain-maroc', 'comment-lire-un-devis', 'prix-climatisation-maroc', 'prix-design-maison-maroc', 'prix-electricite-industrielle-maroc', 'prix-maintenance-maroc', 'prix-piscine-maroc', 'prix-puits-maroc'] as $guide) {
            $pages[] = ['route' => 'simo.guides.show', 'params' => ['slug' => $guide]];
        }

        foreach ($this->serviceRepository->getAllActiveOrdered() as $service) {
            $pages[] = ['route' => 'simo.services.show', 'params' => ['slug' => $service->slug]];
        }

        foreach ($this->cityPageRepository->getAllActiveOrdered() as $city) {
            $pages[] = ['route' => 'simo.cities.show', 'params' => ['slug' => $city->slug]];
        }

        $urls = [];

        foreach ($pages as $page) {
            $alternates = [];

            foreach (['fr', 'ar', 'en'] as $locale) {
                $alternates[$locale] = $this->localizedUrl($page['route'], $locale, $page['params'] ?? []);
            }

            $urls[] = [
                'loc' => $alternates['fr'],
                'alternates' => $alternates,
            ];
        }

        foreach (array_keys(Service::CATEGORIES) as $pillar) {
            $urls[] = [
                'loc' => asset('vendor/simo-services/catalogues/catalogue-'.$pillar.'.pdf'),
            ];
        }

        foreach ($this->categoryRepository->getAll(['status' => 1, 'only_children' => true, 'locale' => 'fr', 'limit' => 100]) as $category) {
            if (! $category->slug) {
                continue;
            }

            $alternates = [];

            foreach (['fr', 'ar', 'en'] as $locale) {
                $alternates[$locale] = url($category->slug).'?locale='.$locale;
            }

            $urls[] = [
                'loc' => $alternates['fr'],
                'alternates' => $alternates,
            ];
        }

        $page = 1;

        do {
            request()->merge(['page' => $page]);

            $products = $this->productRepository->getAll(['status' => 1, 'limit' => 48]);

            foreach ($products->items() as $product) {
                if (! $product->url_key) {
                    continue;
                }

                $alternates = [];

                foreach (['fr', 'ar', 'en'] as $locale) {
                    $alternates[$locale] = url($product->url_key).'?locale='.$locale;
                }

                $urls[] = [
                    'loc' => $alternates['fr'],
                    'alternates' => $alternates,
                ];
            }

            $page++;
        } while ($products->hasMorePages());

        return response()
            ->view('simo-services::shop.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }

    private function localizedUrl(string $route, string $locale, array $params = []): string
    {
        return route($route, $params).'?locale='.$locale;
    }
}
