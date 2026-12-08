<?php

namespace Simo\Services\Repositories;

use Simo\Services\Models\ReservationFile;
use Webkul\Core\Eloquent\Repository;

class ReservationFileRepository extends Repository
{
    public function model()
    {
        return ReservationFile::class;
    }
}
