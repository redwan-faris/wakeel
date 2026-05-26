<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Permission\Traits\HasRoles;

class User extends Model
{
    use HasFactory, HasUuids, HasRoles;

    public array $allowedFilters = ['name', 'national_id', 'phone'];

    public array $allowedSorts = ['name', 'created_at'];

    public array $allowedIncludes = [];

    protected $fillable = ['name', 'national_id', 'phone'];
}
