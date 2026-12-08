<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Repositories\ServiceRepository;
use Webkul\Shop\Http\Controllers\Controller;

class GuideController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository
    ) {}

    public function show(string $slug)
    {
        $guides = [
            'prix-electricien-maroc',
            'prix-placard-dressing-maroc',
            'prix-salon-marocain-maroc',
            'comment-lire-un-devis',
        ];

        if (! in_array($slug, $guides, true)) {
            abort(404);
        }

        $tableServices = match ($slug) {
            'prix-electricien-maroc' => $this->serviceRepository->getActiveByCategory('electricite'),
            'prix-placard-dressing-maroc' => $this->serviceRepository->getActiveByCategory('mdf'),
            'prix-salon-marocain-maroc' => $this->serviceRepository->getActiveByCategory('salon'),
            default => collect(),
        };

        return view('simo-services::shop.guides.show', [
            'slug' => $slug,
            'tableServices' => $tableServices,
        ]);
    }
}
