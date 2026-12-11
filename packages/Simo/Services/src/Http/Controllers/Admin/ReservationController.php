<?php

namespace Simo\Services\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Simo\Services\Models\Reservation;
use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ReservationFileRepository;
use Simo\Services\Repositories\ReservationRepository;
use Webkul\Admin\Http\Controllers\Controller;

class ReservationController extends Controller
{
    public function __construct(
        protected ReservationRepository $reservationRepository,
        protected ReservationFileRepository $reservationFileRepository,
        protected CityPageRepository $cityPageRepository
    ) {}

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $date = trim((string) $request->query('date', ''));

        return view('simo-services::admin.reservations.index', [
            'reservations' => $this->reservationRepository->getFiltered($request->query('status'), 20, $search ?: null, $date ?: null),
            'counts' => $this->reservationRepository->countByStatus(),
            'statuses' => Reservation::STATUSES,
            'currentStatus' => $request->query('status'),
            'search' => $search,
            'date' => $date,
        ]);
    }

    public function calendar(Request $request)
    {
        $month = trim((string) $request->query('month', ''));

        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        return view('simo-services::admin.reservations.calendar', [
            'month' => $month,
            'reservations' => $this->reservationRepository->getForMonth($month),
        ]);
    }

    public function statistics()
    {
        $counts = $this->reservationRepository->countByStatus();

        return view('simo-services::admin.reservations.statistics', [
            'total' => array_sum($counts),
            'new' => $counts[Reservation::STATUS_NEW],
            'confirmed' => $counts[Reservation::STATUS_CONFIRMED],
            'done' => $counts[Reservation::STATUS_DONE],
            'cancelled' => $counts[Reservation::STATUS_CANCELLED],
            'byService' => $this->reservationRepository->countByService(),
            'byCity' => $this->reservationRepository->countByCity(),
        ]);
    }

    public function show(int $id)
    {
        $reservation = $this->reservationRepository->find($id);

        if (! $reservation) {
            abort(404);
        }

        $reservation->load(['files', 'service']);

        $city = $this->cityPageRepository->findActiveBySlug((string) $reservation->city);

        return view('simo-services::admin.reservations.show', [
            'reservation' => $reservation,
            'statuses' => Reservation::STATUSES,
            'cityName' => $city ? $city->nameFor() : $reservation->city,
        ]);
    }

    /**
     * Download a client's design file. Files live on the private disk,
     * so they are served here — behind the admin middleware — instead
     * of from a public URL. Files uploaded before the private-disk
     * change still sit on the public disk; those are served too until
     * they are moved.
     */
    public function file(int $file)
    {
        $file = $this->reservationFileRepository->find($file);

        if (! $file) {
            abort(404);
        }

        if (Storage::disk('local')->exists($file->path)) {
            return Storage::disk('local')->download($file->path, $file->original_name);
        }

        if (Storage::disk('public')->exists($file->path)) {
            return Storage::disk('public')->download($file->path, $file->original_name);
        }

        abort(404);
    }

    public function update(Request $request, int $id)
    {
        $reservation = $this->reservationRepository->find($id);

        if (! $reservation) {
            abort(404);
        }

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
