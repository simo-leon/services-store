<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Shop\Http\Controllers\Controller;

class QuartierController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository
    ) {}

    public function show(string $slug)
    {
        $quartiers = trans('simo-services::app.shop.quartiers.list');

        if (! is_array($quartiers) || ! array_key_exists($slug, $quartiers)) {
            abort(404);
        }

        return view('simo-services::shop.quartiers.show', [
            'slug' => $slug,
            'quartier' => $quartiers[$slug],
            'quartiers' => $quartiers,
            'services' => $this->serviceRepository->getAllActiveOrdered(),
            'cities' => $this->cityPageRepository->getAllActiveOrdered(),
            'guides' => [
                'prix-electricien-maroc',
                'prix-cable-electrique-maroc',
                'prix-spot-led-lustre-maroc',
                'prix-tableau-electrique-maroc',
                'prix-mdf-maroc',
                'prix-placard-dressing-maroc',
                'prix-tissu-mousse-salon-maroc',
                'prix-salon-marocain-maroc',
                'prix-climatisation-maroc',
            ],
        ]);
    }
}
