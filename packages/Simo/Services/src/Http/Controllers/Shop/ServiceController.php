<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Models\Service;
use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ReservationRepository;
use Simo\Services\Repositories\ServiceRepository;
use Simo\Services\Support\CatalogueList;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository,
        protected ProductRepository $productRepository,
        protected CategoryRepository $categoryRepository,
        protected CatalogueList $catalogueList,
        protected ReservationRepository $reservationRepository
    ) {}

    public function index()
    {
        $prices = Service::query()
            ->where('is_active', true)
            ->whereNotNull('price_from')
            ->selectRaw('MIN(price_from) as min_price, MAX(price_from) as max_price')
            ->first();

        $priceRange = null;

        if ($prices && $prices->min_price !== null) {
            $priceRange = number_format((float) $prices->min_price, 0, '.', ',').' DH - '.number_format((float) $prices->max_price, 0, '.', ',').' DH';
        }

        return view('simo-services::shop.services.index', [
            'pillars' => collect(Service::CATEGORIES)->mapWithKeys(fn ($label, $category) => [
                $category => $this->serviceRepository->getActiveByCategory($category),
            ]),
            'shopCategories' => $this->getShopCategories(),
            'cities' => $this->cityPageRepository->getAllActiveOrdered(),
            'catalogues' => $this->catalogueList->all(),
            'priceRange' => $priceRange,
            'guides' => [
                'prix-electricien-maroc',
                'prix-placard-dressing-maroc',
                'prix-salon-marocain-maroc',
                'comment-lire-un-devis',
                'prix-climatisation-maroc',
                'prix-design-maison-maroc',
                'prix-electricite-industrielle-maroc',
                'prix-maintenance-maroc',
                'prix-piscine-maroc',
                'prix-puits-maroc',
                'prix-mdf-maroc',
                'prix-cable-electrique-maroc',
                'prix-spot-led-lustre-maroc',
                'prix-tableau-electrique-maroc',
                'prix-tissu-mousse-salon-maroc',
            ],
        ]);
    }

    /**
     * Visible shop categories with their product count and a showcase image
     * taken from the newest product of each category.
     */
    protected function getShopCategories(): array
    {
        $channelId = core()->getCurrentChannel()->id;

        return $this->categoryRepository->getChildCategories(1)
            ->where('status', 1)
            ->sortBy('position')
            ->values()
            ->map(function ($category) use ($channelId) {
                $page = $this->productRepository->getAll([
                    'channel_id' => $channelId,
                    'category_id' => $category->id,
                    'status' => 1,
                    'visible_individually' => 1,
                    'limit' => 1,
                    'sort' => 'created_at',
                    'order' => 'desc',
                ]);

                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'url' => $category->url,
                    'count' => $page->total(),
                    'image' => $page->items()[0]->base_image_url ?? null,
                ];
            })
            ->filter(fn ($category) => $category['count'] > 0)
            ->values()
            ->all();
    }

    public function pillarElectricite()
    {
        return $this->pillarView('electricite');
    }

    public function pillarMdf()
    {
        return $this->pillarView('mdf');
    }

    public function pillarSalon()
    {
        return $this->pillarView('salon');
    }

    public function pillarClimatisation()
    {
        return $this->pillarView('climatisation');
    }

    public function pillarDesign()
    {
        return $this->pillarView('design');
    }

    public function pillarIndustrie()
    {
        return $this->pillarView('industrie');
    }

    public function pillarMaintenance()
    {
        return $this->pillarView('maintenance');
    }

    public function pillarPiscines()
    {
        return $this->pillarView('piscines');
    }

    public function pillarPuits()
    {
        return $this->pillarView('puits');
    }

    public function show(string $slug)
    {
        $service = $this->serviceRepository->findActiveBySlug($slug);

        if (! $service) {
            abort(404);
        }

        return view('simo-services::shop.services.show', [
            'service' => $service,
            'related' => $this->serviceRepository->getActiveByCategory($service->category)
                ->where('id', '!=', $service->id),
            'cities' => $this->cityPageRepository->getAllActiveOrdered(),
            'reviews' => $this->reservationRepository->getReviewedForService($service->id),
        ]);
    }

    private function pillarView(string $category)
    {
        return view('simo-services::shop.services.pillar', [
            'category' => $category,
            'services' => $this->serviceRepository->getActiveByCategory($category),
            'cities' => $this->cityPageRepository->getAllActiveOrdered(),
            'reviews' => $this->reservationRepository->getReviewedForCategory($category),
        ]);
    }
}
