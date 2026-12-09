<?php

namespace Simo\Services\Support;

use Illuminate\Support\Collection;
use Simo\Services\Models\Service;
use Simo\Services\Repositories\ServiceRepository;

/**
 * Builds the list of downloadable PDF catalogues, one per service pillar,
 * shared by the catalogues page and the homepage catalogues section.
 */
class CatalogueList
{
    public function __construct(
        protected ServiceRepository $serviceRepository
    ) {}

    public function all(): Collection
    {
        return collect(Service::CATEGORIES)->map(function ($label, $pillar) {
            $name = trans('simo-services::app.shop.categories.'.$pillar);

            return [
                'pillar' => $pillar,
                'name' => $name,
                'description' => trans('simo-services::app.shop.categories.'.$pillar.'-desc'),
                'services_count' => $this->serviceRepository->getActiveByCategory($pillar)->count(),
                'url' => asset('vendor/simo-services/catalogues/catalogue-'.$pillar.'.pdf'),
                'size' => $this->catalogueSize($pillar),
                'meta_title' => trans('simo-services::app.shop.catalogues.meta-title', ['name' => $name]),
                'meta_description' => trans('simo-services::app.shop.catalogues.meta-description', ['name' => $name]),
            ];
        })->values();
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
