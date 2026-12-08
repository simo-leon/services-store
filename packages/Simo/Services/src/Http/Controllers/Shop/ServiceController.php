<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Models\Service;
use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository,
        protected ProductRepository $productRepository
    ) {}

    public function index()
    {
        return view('simo-services::shop.services.index', [
            'pillars' => collect(Service::CATEGORIES)->mapWithKeys(fn ($label, $category) => [
                $category => $this->serviceRepository->getActiveByCategory($category),
            ]),
            'products' => $this->productRepository->getAll([
                'channel_id' => core()->getCurrentChannel()->id,
                'status' => 1,
                'visible_individually' => 1,
                'limit' => 8,
                'sort' => 'created_at',
                'order' => 'desc',
            ]),
            'cities' => $this->cityPageRepository->getAllActiveOrdered(),
        ]);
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
        ]);
    }

    private function pillarView(string $category)
    {
        return view('simo-services::shop.services.pillar', [
            'category' => $category,
            'services' => $this->serviceRepository->getActiveByCategory($category),
            'cities' => $this->cityPageRepository->getAllActiveOrdered(),
        ]);
    }
}
