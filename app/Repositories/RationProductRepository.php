<?php

namespace App\Repositories;

use App\Models\RationProduct;
use App\Repositories\Contracts\RationProductRepositoryInterface;

class RationProductRepository extends BaseRepository implements RationProductRepositoryInterface
{
    protected function model(): string
    {
        return RationProduct::class;
    }
}
