<?php

namespace Simo\Services\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Simo\Services\Models\Reservation;
use Simo\Services\Repositories\ReservationRepository;
use Webkul\Admin\Http\Controllers\Controller;

class ReservationController extends Controller
{
    public function __construct(
        protected ReservationRepository $reservationRepository
    ) {}

    public function index(Request $request)
    {
        return view('simo-services::admin.reservations.index', [
            'reservations' => $this->reservationRepository->getFiltered($request->query('status')),
            'counts' => $this->reservationRepository->countByStatus(),
            'statuses' => Reservation::STATUSES,
            'currentStatus' => $request->query('status'),
        ]);
    }

    public function show(int $id)
    {
        $reservation = $this->reservationRepository->find($id);

        if (! $reservation) {
            abort(404);
        }

        return view('simo-services::admin.reservations.show', [
            'reservation' => $reservation,
            'statuses' => Reservation::STATUSES,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'status' => ['required', 'in:'.implode(',', Reservation::STATUSES)],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->reservationRepository->update([
            'status' => $request->input('status'),
            'admin_note' => $request->input('admin_note'),
        ], $id);

        return redirect()
            ->route('admin.simo.services.reservations.index')
            ->with('success', trans('simo-services::app.admin.reservations.updated'));
    }
}
