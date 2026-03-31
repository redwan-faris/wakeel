<?php

namespace App\Repositories;

use App\Models\Ration;
use App\Repositories\Contracts\RationRepositoryInterface;

class RationRepository extends BaseRepository implements RationRepositoryInterface
{
    protected function model(): string
    {
        return Ration::class;
    }
}
