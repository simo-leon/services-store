<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Shop\Http\Controllers\Controller;

class EstimatorController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository
    ) {}

    public function index()
    {
        $cities = $this->cityPageRepository->getAllActiveOrdered();
        $services = $this->serviceRepository->getAllActiveOrdered();

        $presets = [
            'electricite' => [
                'service_slug' => $services->firstWhere('category', 'electricite')?->slug ?? '',
                'min_unit' => 60,
                'max_unit' => 110,
                'base_min' => 150,
                'base_max' => 250,
                'default_qty' => 8,
                'min_qty' => 1,
                'max_qty' => 60,
            ],
            'mdf' => [
                'service_slug' => $services->firstWhere('category', 'mdf')?->slug ?? '',
                'min_unit' => 2200,
                'max_unit' => 3000,
                'base_min' => 0,
                'base_max' => 0,
                'default_qty' => 4,
                'min_qty' => 1,
                'max_qty' => 30,
            ],
            'climatisation' => [
                'service_slug' => $services->firstWhere('category', 'climatisation')?->slug ?? '',
                'min_unit' => 450,
                'max_unit' => 700,
                'base_min' => 0,
                'base_max' => 0,
                'default_qty' => 2,
                'min_qty' => 1,
                'max_qty' => 12,
            ],
            'salon' => [
                'service_slug' => $services->firstWhere('category', 'salon')?->slug ?? '',
                'min_unit' => 1800,
                'max_unit' => 2400,
                'base_min' => 3500,
                'base_max' => 5000,
                'default_qty' => 4,
                'min_qty' => 2,
                'max_qty' => 20,
            ],
        ];

        return view('simo-services::shop.estimator.index', [
            'cities' => $cities,
            'presets' => $presets,
        ]);
    }
}
