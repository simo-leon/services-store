<?php

namespace Simo\Services\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Simo\Services\Http\Requests\ReservationRequest;
use Simo\Services\Models\Reservation;
use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ReservationFileRepository;
use Simo\Services\Repositories\ReservationRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Shop\Http\Controllers\Controller;

class ReservationController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository,
        protected ReservationRepository $reservationRepository,
        protected ReservationFileRepository $reservationFileRepository
    ) {}

    public function create(Request $request)
    {
        $selectedService = null;

        if ($request->query('service')) {
            $selectedService = $this->serviceRepository->findActiveBySlug($request->query('service'));
        }

        return view('simo-services::shop.reservations.create', [
            'services' => $this->serviceRepository->getAllActiveOrdered(),
            'cities' => $this->cityPageRepository->getAllActiveOrdered(),
            'timeSlots' => Reservation::TIME_SLOTS,
            'selectedService' => $selectedService,
        ]);
    }

    public function store(ReservationRequest $request)
    {
        $service = $this->serviceRepository->find($request->input('service_id'));

        $reservation = $this->reservationRepository->create([
            'reference' => $this->reservationRepository->nextReference(),
            'service_id' => $service->id,
            'service_label' => $service->text('name'),
            'customer_name' => $request->input('customer_name'),
            'phone' => $request->input('phone'),
            'city' => $request->input('city'),
            'service_date' => $request->input('service_date'),
            'time_slot' => $request->input('time_slot'),
            'notes' => $request->input('notes'),
            'status' => 'new',
        ]);

        foreach ($request->file('design_files', []) as $file) {
            $this->reservationFileRepository->create([
                'reservation_id' => $reservation->id,
                'path' => $file->store('reservations/'.$reservation->reference, 'public'),
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        return redirect()
            ->route('simo.reservations.confirmation', ['reference' => $reservation->reference])
            ->with('success', trans('simo-services::app.shop.reservations.created'));
    }

    public function confirmation(string $reference)
    {
        $reservation = $this->reservationRepository->findByReference($reference);

        if (! $reservation) {
            abort(404);
        }

        return view('simo-services::shop.reservations.confirmation', [
            'reservation' => $reservation,
        ]);
    }
}
