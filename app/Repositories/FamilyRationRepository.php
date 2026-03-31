<?php

namespace App\Repositories;

use App\Models\FamilyRation;
use App\Repositories\Contracts\FamilyRationRepositoryInterface;

class FamilyRationRepository extends BaseRepository implements FamilyRationRepositoryInterface
{
    protected function model(): string
    {
        return FamilyRation::class;
    }
}
