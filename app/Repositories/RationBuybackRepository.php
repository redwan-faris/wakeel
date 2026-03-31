<?php

namespace App\Repositories;

use App\Models\RationBuyback;
use App\Repositories\Contracts\RationBuybackRepositoryInterface;

class RationBuybackRepository extends BaseRepository implements RationBuybackRepositoryInterface
{
    protected function model(): string
    {
        return RationBuyback::class;
    }
}
