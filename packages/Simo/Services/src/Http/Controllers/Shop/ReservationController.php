<?php

namespace Simo\Services\Http\Controllers\Shop;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Simo\Services\Http\Requests\ReservationRequest;
use Simo\Services\Models\Reservation;
use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ReservationFileRepository;
use Simo\Services\Repositories\ReservationRepository;
use Simo\Services\Repositories\ServiceRepository;
use Simo\Services\Support\AdminNotifier;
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

        $cities = $this->cityPageRepository->getAllActiveOrdered();
        $requestedCity = (string) $request->query('city', '');
        $selectedCity = $cities->contains('slug', $requestedCity) ? $requestedCity : null;
        $prefilledNotes = mb_substr(trim((string) $request->query('notes', '')), 0, 1000);

        return view('simo-services::shop.reservations.create', [
            'services' => $this->serviceRepository->getAllActiveOrdered(),
            'cities' => $cities,
            'timeSlots' => Reservation::TIME_SLOTS,
            'selectedService' => $selectedService,
            'selectedCity' => $selectedCity,
            'prefilledNotes' => $prefilledNotes,
        ]);
    }

    /**
     * Store a booking. The request validation already requires an active
     * service, but the service may have been deactivated or deleted
     * between validation and this point, so it is checked again here.
     * A duplicate reference (unique column) is retried with a fresh one
     * instead of failing the booking with a 500.
     */
    public function store(ReservationRequest $request)
    {
        $service = $this->serviceRepository->find($request->input('service_id'));

        if (! $service || ! $service->is_active) {
            return back()
                ->withErrors(['service_id' => __('validation.exists', ['attribute' => trans('simo-services::app.shop.reservations.form.service')])])
                ->withInput();
        }

        $phone = $this->normalizePhone($request->input('phone'));

        $attempts = 0;

        while (true) {
            try {
                $reservation = $this->createReservationWithFiles($request, $service, $phone);

                break;
            } catch (QueryException $e) {
                if ($e->getCode() !== '23000' || ++$attempts >= 3) {
                    throw $e;
                }
            }
        }

        AdminNotifier::notifyReservation($reservation);

        return redirect()
            ->route('simo.reservations.confirmation', ['reference' => $reservation->reference])
            ->with('success', trans('simo-services::app.shop.reservations.created'));
    }

    /**
     * Create the reservation and its design files atomically: the files
     * are stored first, then the reservation + file rows are written in
     * one transaction; any failure deletes the stored files again so no
     * half-created booking (or orphan file) is ever left behind.
     *
     * Design files live on the private disk — client plans and photos
     * are personal data and must not be world-readable. Only the admin
     * can download them (admin download route).
     */
    protected function createReservationWithFiles(ReservationRequest $request, $service, string $phone): Reservation
    {
        $reference = $this->reservationRepository->nextReference();

        $storedPaths = [];

        try {
            foreach ($request->file('design_files', []) as $file) {
                $storedPaths[] = $file->store('reservations/'.$reference, 'local');
            }

            return DB::transaction(function () use ($request, $service, $phone, $reference, $storedPaths) {
                $reservation = $this->reservationRepository->create([
                    'reference' => $reference,
                    'service_id' => $service->id,
                    'service_label' => $service->text('name'),
                    'customer_name' => $request->input('customer_name'),
                    'phone' => $phone,
                    'city' => $request->input('city'),
                    'service_date' => $request->input('service_date'),
                    'time_slot' => $request->input('time_slot'),
                    'notes' => $request->input('notes'),
                    'status' => 'new',
                ]);

                foreach ($request->file('design_files', []) as $index => $file) {
                    $this->reservationFileRepository->create([
                        'reservation_id' => $reservation->id,
                        'path' => $storedPaths[$index],
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                    ]);
                }

                return $reservation;
            });
        } catch (\Throwable $e) {
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }

            throw $e;
        }
    }

    /**
     * Moroccan numbers are stored in one form (+212…) whether the
     * customer typed 06… or +2126…, so the admin list, WhatsApp links
     * and any future dedup see one identity per customer.
     */
    protected function normalizePhone(string $phone): string
    {
        $phone = (string) preg_replace('/[\s\-]/', '', $phone);

        if (str_starts_with($phone, '0')) {
            return '+212'.substr($phone, 1);
        }

        return $phone;
    }

    public function confirmation(string $reference)
    {
        $reservation = $this->reservationRepository->findByReference($reference);

        if (! $reservation) {
            return redirect()
                ->route('simo.reservations.create')
                ->withErrors(['reference' => trans('simo-services::app.shop.reservations.confirmation.not-found')]);
        }

        $city = $this->cityPageRepository->findActiveBySlug((string) $reservation->city);

        return view('simo-services::shop.reservations.confirmation', [
            'reservation' => $reservation,
            'cityName' => $city ? $city->nameFor() : $reservation->city,
        ]);
    }

    public function review(string $reference)
    {
        $reservation = $this->reservationRepository->findByReference($reference);

        if (! $reservation) {
            return redirect()
                ->route('simo.reservations.create')
                ->withErrors(['reference' => trans('simo-services::app.shop.reservations.confirmation.not-found')]);
        }

        return view('simo-services::shop.reservations.review', [
            'reservation' => $reservation,
        ]);
    }

    public function storeReview(Request $request, string $reference)
    {
        $reservation = $this->reservationRepository->findByReference($reference);

        if (! $reservation) {
            return redirect()
                ->route('simo.reservations.create')
                ->withErrors(['reference' => trans('simo-services::app.shop.reservations.confirmation.not-found')]);
        }

        $request->validate([
            'review_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review_comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->reservationRepository->update([
            'review_rating' => (int) $request->input('review_rating'),
            'review_comment' => $request->input('review_comment'),
            'reviewed_at' => now(),
        ], $reservation->id);

        return redirect()
            ->route('simo.reservations.confirmation', ['reference' => $reservation->reference])
            ->with('success', trans('simo-services::app.shop.reservations.review.saved'));
    }

    public function track(Request $request)
    {
        $reference = trim((string) $request->input('reference', ''));
        $phone = trim((string) $request->input('phone', ''));
        $reservation = null;
        $searched = false;

        if ($reference !== '' || $phone !== '') {
            $searched = true;

            $request->validate([
                'reference' => ['required', 'string', 'max:40'],
                'phone' => ['required', 'string', 'max:30'],
            ]);

            $reservation = $this->reservationRepository->findByReferenceAndPhone($reference, $phone);
        }

        return view('simo-services::shop.reservations.track', [
            'reservation' => $reservation,
            'searched' => $searched,
            'referenceInput' => $reference,
            'phoneInput' => $phone,
        ]);
    }
}
