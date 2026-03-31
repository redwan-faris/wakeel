<?php

namespace App\Repositories;

use App\Models\FamilyMember;
use App\Repositories\Contracts\FamilyMemberRepositoryInterface;

class FamilyMemberRepository extends BaseRepository implements FamilyMemberRepositoryInterface
{
    protected function model(): string
    {
        return FamilyMember::class;
    }
}
