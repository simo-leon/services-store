<?php

namespace Simo\Services\Repositories;

use Illuminate\Support\Str;
use Simo\Services\Models\Reservation;
use Simo\Services\Support\PhoneHelper;
use Webkul\Core\Eloquent\Repository;

class ReservationRepository extends Repository
{
    public function model()
    {
        return Reservation::class;
    }

    public function findByReference(string $reference): ?Reservation
    {
        return $this->model->where('reference', $reference)->first();
    }

    public function findByReferenceAndPhone(string $reference, string $phone): ?Reservation
    {
        $reservation = $this->model
            ->with(['service', 'files'])
            ->where('reference', strtoupper(trim($reference)))
            ->first();

        if (! $reservation) {
            return null;
        }

        $inputPhone = PhoneHelper::normalizeComparable($phone);
        $storedPhone = PhoneHelper::normalizeComparable($reservation->phone);

        if ($inputPhone === '' || $inputPhone !== $storedPhone) {
            return null;
        }

        return $reservation;
    }

    public function getFiltered(?string $status = null, int $perPage = 20, ?string $search = null, ?string $date = null)
    {
        $query = $this->model->with('service')->orderByDesc('created_at');

        if ($status && in_array($status, Reservation::STATUSES, true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', '%'.$search.'%')
                    ->orWhere('customer_name', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('service_label', 'like', '%'.$search.'%');
            });
        }

        if ($date) {
            $query->whereDate('service_date', $date);
        }

        return $query->paginate($perPage);
    }

    public function countByStatus(): array
    {
        $counts = $this->model
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $result = [];

        foreach (Reservation::STATUSES as $status) {
            $result[$status] = (int) ($counts[$status] ?? 0);
        }

        return $result;
    }

    public function getForMonth(string $month)
    {
        return $this->model
            ->whereIn('status', [Reservation::STATUS_NEW, Reservation::STATUS_CONFIRMED])
            ->where('service_date', '>=', $month.'-01')
            ->where('service_date', '<', date('Y-m-d', strtotime($month.'-01 +1 month')))
            ->orderBy('service_date')
            ->orderBy('time_slot')
            ->get();
    }

    public function getReviewed()
    {
        return $this->model
            ->with('service')
            ->whereNotNull('review_rating')
            ->orderByDesc('reviewed_at')
            ->get();
    }

    public function getReviewedForService(int $serviceId)
    {
        return $this->model
            ->where('service_id', $serviceId)
            ->whereNotNull('review_rating')
            ->orderByDesc('reviewed_at')
            ->get();
    }

    public function getReviewedForCategory(string $category)
    {
        return $this->model
            ->with('service')
            ->whereNotNull('review_rating')
            ->whereHas('service', fn ($query) => $query->where('category', $category))
            ->orderByDesc('reviewed_at')
            ->get();
    }

    public function countByService()
    {
        return $this->model
            ->selectRaw('service_label, COUNT(*) as total')
            ->groupBy('service_label')
            ->orderByDesc('total')
            ->get();
    }

    public function countByCity()
    {
        return $this->model
            ->selectRaw('city, COUNT(*) as total')
            ->groupBy('city')
            ->orderByDesc('total')
            ->get();
    }

    /**
     * Next reference: RES-YYYYMMDD-NNNN-XXXX.
     *
     * The trailing random suffix makes the reference unguessable: the
     * confirmation page is public, so a purely sequential reference
     * would let anyone walk RES-…-0001, 0002… and read every customer's
     * name and phone. The loop also closes the race where two bookings
     * in the same second computed the same reference (unique column)
     * and the second one died with a 500.
     */
    public function nextReference(): string
    {
        $date = now()->format('Ymd');

        $todayCount = $this->model->whereDate('created_at', now()->toDateString())->count();

        do {
            $reference = sprintf('RES-%s-%04d-%s', $date, $todayCount + 1, strtoupper(Str::random(4)));
        } while ($this->model->where('reference', $reference)->exists());

        return $reference;
    }
}
