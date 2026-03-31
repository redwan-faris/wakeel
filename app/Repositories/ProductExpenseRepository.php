<?php

namespace App\Repositories;

use App\Models\ProductExpense;
use App\Repositories\Contracts\ProductExpenseRepositoryInterface;

class ProductExpenseRepository extends BaseRepository implements ProductExpenseRepositoryInterface
{
    protected function model(): string
    {
        return ProductExpense::class;
    }
}
