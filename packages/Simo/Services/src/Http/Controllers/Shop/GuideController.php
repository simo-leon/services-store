<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Shop\Http\Controllers\Controller;

class GuideController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository
    ) {}

    public function show(string $slug)
    {
        $guides = [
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
        ];

        if (! in_array($slug, $guides, true)) {
            abort(404);
        }

        $category = match ($slug) {
            'prix-electricien-maroc' => 'electricite',
            'prix-placard-dressing-maroc' => 'mdf',
            'prix-mdf-maroc' => 'mdf',
            'prix-cable-electrique-maroc' => 'electricite',
            'prix-spot-led-lustre-maroc' => 'electricite',
            'prix-tableau-electrique-maroc' => 'electricite',
            'prix-tissu-mousse-salon-maroc' => 'salon',
            'prix-salon-marocain-maroc' => 'salon',
            'prix-climatisation-maroc' => 'climatisation',
            'prix-design-maison-maroc' => 'design',
            'prix-electricite-industrielle-maroc' => 'industrie',
            'prix-maintenance-maroc' => 'maintenance',
            'prix-piscine-maroc' => 'piscines',
            'prix-puits-maroc' => 'puits',
            default => null,
        };

        $tableServices = $category
            ? $this->serviceRepository->getActiveByCategory($category)
            : collect();

        return view('simo-services::shop.guides.show', [
            'slug' => $slug,
            'tableServices' => $tableServices,
            'category' => $category,
            'allGuides' => $guides,
            'cities' => $this->cityPageRepository->getAllActiveOrdered(),
        ]);
    }
}
