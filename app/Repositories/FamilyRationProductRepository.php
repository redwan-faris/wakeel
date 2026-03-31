<?php

namespace App\Repositories;

use App\Models\FamilyRationProduct;
use App\Repositories\Contracts\FamilyRationProductRepositoryInterface;

class FamilyRationProductRepository extends BaseRepository implements FamilyRationProductRepositoryInterface
{
    protected function model(): string
    {
        return FamilyRationProduct::class;
    }
}
