<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Models\Service;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Shop\Http\Controllers\Controller;

class CatalogueController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository
    ) {}

    public function index()
    {
        $catalogues = collect(Service::CATEGORIES)->map(function ($label, $pillar) {
            $name = trans('simo-services::app.shop.categories.'.$pillar);

            return [
                'pillar' => $pillar,
                'name' => $name,
                'description' => trans('simo-services::app.shop.hub.'.$pillar.'-desc'),
                'services_count' => $this->serviceRepository->getActiveByCategory($pillar)->count(),
                'url' => asset('vendor/simo-services/catalogues/catalogue-'.$pillar.'.pdf'),
                'size' => $this->catalogueSize($pillar),
                'meta_title' => trans('simo-services::app.shop.catalogues.meta-title', ['name' => $name]),
                'meta_description' => trans('simo-services::app.shop.catalogues.meta-description', ['name' => $name]),
            ];
        })->values();

        return view('simo-services::shop.catalogues.index', [
            'catalogues' => $catalogues,
        ]);
    }

    protected function catalogueSize(string $pillar): ?string
    {
        $path = public_path('vendor/simo-services/catalogues/catalogue-'.$pillar.'.pdf');

        if (! file_exists($path)) {
            return null;
        }

        $size = filesize($path);

        return $size >= 1048576
            ? round($size / 1048576, 1).' MB'
            : round($size / 1024).' KB';
    }
}
