<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    use HasFactory, HasUuids;

    public array $allowedFilters = ['name', 'province', 'district', 'ration_card_number', 'neighborhood', 'agent_name'];

    public array $allowedSorts = ['name', 'registered_at', 'created_at', 'ration_card_number'];

    public array $allowedIncludes = ['members', 'rations', 'payments'];

    protected $fillable = [
        'ration_card_number',
        'name',
        'head_profession',
        'address',
        'province',
        'district',
        'neighborhood',
        'alley',
        'house_number',
        'agent_name',
        'registered_at',
    ];

    protected $casts = ['registered_at' => 'datetime'];

    public function members(): HasMany
    {
        return $this->hasMany(FamilyMember::class);
    }

    public function rations(): HasMany
    {
        return $this->hasMany(FamilyRation::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(FamilyPayment::class);
    }

    public function buybacks(): HasMany
    {
        return $this->hasMany(RationBuyback::class);
    }
}
