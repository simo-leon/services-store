<?php

namespace Simo\Services\Repositories;

use Simo\Services\Models\CityPage;
use Webkul\Core\Eloquent\Repository;

class CityPageRepository extends Repository
{
    public function model()
    {
        return CityPage::class;
    }

    public function findActiveBySlug(string $slug): ?CityPage
    {
        return $this->model->where('slug', $slug)->where('is_active', true)->first();
    }

    public function getAllActiveOrdered()
    {
        return $this->model->where('is_active', true)->orderBy('id')->get();
    }
}
