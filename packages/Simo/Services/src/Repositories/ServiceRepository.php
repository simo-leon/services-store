<?php

namespace Simo\Services\Repositories;

use Simo\Services\Models\Service;
use Webkul\Core\Eloquent\Repository;

class ServiceRepository extends Repository
{
    public function model()
    {
        return Service::class;
    }

    public function findActiveBySlug(string $slug): ?Service
    {
        return $this->model->where('slug', $slug)->where('is_active', true)->first();
    }

    public function getActiveByCategory(string $category)
    {
        return $this->model->active()->ofCategory($category)->ordered()->get();
    }

    public function getAllActiveOrdered()
    {
        return $this->model->active()->ordered()->get();
    }
}
