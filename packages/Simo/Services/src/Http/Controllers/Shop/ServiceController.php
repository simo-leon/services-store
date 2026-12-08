<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Shop\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository
    ) {}

    public function index()
    {
        return view('simo-services::shop.services.index', [
            'electricite' => $this->serviceRepository->getActiveByCategory('electricite'),
            'mdf' => $this->serviceRepository->getActiveByCategory('mdf'),
            'salon' => $this->serviceRepository->getActiveByCategory('salon'),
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
