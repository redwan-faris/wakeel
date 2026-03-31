<?php

namespace App\Repositories;

use App\Models\FamilyPayment;
use App\Repositories\Contracts\FamilyPaymentRepositoryInterface;

class FamilyPaymentRepository extends BaseRepository implements FamilyPaymentRepositoryInterface
{
    protected function model(): string
    {
        return FamilyPayment::class;
    }
}
