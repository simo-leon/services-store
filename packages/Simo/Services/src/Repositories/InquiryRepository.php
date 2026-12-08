<?php

namespace Simo\Services\Repositories;

use Simo\Services\Models\Inquiry;
use Webkul\Core\Eloquent\Repository;

class InquiryRepository extends Repository
{
    public function model()
    {
        return Inquiry::class;
    }

    public function getFiltered(?string $status = null, int $perPage = 20)
    {
        $query = $this->model->orderByDesc('created_at');

        if ($status && in_array($status, Inquiry::STATUSES, true)) {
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

        foreach (Inquiry::STATUSES as $status) {
            $result[$status] = (int) ($counts[$status] ?? 0);
        }

        return $result;
    }
}
