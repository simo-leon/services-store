<?php

namespace Simo\Services\Http\Controllers\Shop;

use Illuminate\Http\Response;
use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Shop\Http\Controllers\Controller;

class SitemapController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository
    ) {}

    public function index(): Response
    {
        $pages = [
            ['route' => 'simo.services.index'],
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
            ['route' => 'simo.pages.zones'],
        ];

        foreach (['prix-electricien-maroc', 'prix-placard-dressing-maroc', 'prix-salon-marocain-maroc', 'comment-lire-un-devis'] as $guide) {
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

        return response()
            ->view('simo-services::shop.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }

    private function localizedUrl(string $route, string $locale, array $params = []): string
    {
        return route($route, $params).'?locale='.$locale;
    }
}
