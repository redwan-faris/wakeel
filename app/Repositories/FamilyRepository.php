<?php

namespace App\Repositories;

use App\Models\Family;
use App\Repositories\Contracts\FamilyRepositoryInterface;

class FamilyRepository extends BaseRepository implements FamilyRepositoryInterface
{
    protected function model(): string
    {
        return Family::class;
    }
}
