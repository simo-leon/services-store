<?php

namespace Simo\Services\Repositories;

use Simo\Services\Models\Reservation;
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

    public function getFiltered(?string $status = null, int $perPage = 20)
    {
        $query = $this->model->with('service')->orderByDesc('created_at');

        if ($status && in_array($status, Reservation::STATUSES, true)) {
            $query->where('status', $status);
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

    public function nextReference(): string
    {
        $date = now()->format('Ymd');

        $todayCount = $this->model->whereDate('created_at', now()->toDateString())->count();

        return sprintf('RES-%s-%04d', $date, $todayCount + 1);
    }
}
