<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ReservationRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Shop\Http\Controllers\Controller;

class PageController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository,
        protected ReservationRepository $reservationRepository
    ) {}

    public function howItWorks()
    {
        return view('simo-services::shop.pages.how-it-works');
    }

    public function realisations()
    {
        return view('simo-services::shop.pages.realisations');
    }

    public function reviews()
    {
        return view('simo-services::shop.pages.reviews', [
            'reviews' => $this->reservationRepository->getReviewed(),
        ]);
    }

    public function zones()
    {
        return view('simo-services::shop.pages.zones', [
            'cities' => $this->cityPageRepository->getAllActiveOrdered(),
            'services' => $this->serviceRepository->getAllActiveOrdered(),
        ]);
    }
}
