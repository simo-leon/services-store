<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Shop\Http\Controllers\Controller;

class CityController extends Controller
{
    public function __construct(
        protected CityPageRepository $cityPageRepository,
        protected ServiceRepository $serviceRepository
    ) {}

    public function show(string $slug)
    {
        $city = $this->cityPageRepository->findActiveBySlug($slug);

        if (! $city) {
            abort(404);
        }

        return view('simo-services::shop.cities.show', [
            'city' => $city,
            'services' => $this->serviceRepository->getAllActiveOrdered(),
            'cities' => $this->cityPageRepository->getAllActiveOrdered(),
        ]);
    }
}
