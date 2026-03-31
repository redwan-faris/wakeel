<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ration extends Model
{
    use HasFactory, HasUuids;

    public array $allowedFilters = ['name', 'month', 'year'];

    public array $allowedSorts = ['year', 'month', 'created_at'];

    public array $allowedIncludes = ['products', 'familyRations'];

    protected $fillable = ['name', 'month', 'year'];

    public function products(): HasMany
    {
        return $this->hasMany(RationProduct::class);
    }

    public function familyRations(): HasMany
    {
        return $this->hasMany(FamilyRation::class);
    }
}
