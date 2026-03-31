<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FamilyRation extends Model
{
    use HasFactory, HasUuids;

    public array $allowedFilters = ['family_id', 'ration_id', 'received'];

    public array $allowedSorts = ['assigned_at', 'total_cost', 'created_at'];

    public array $allowedIncludes = ['family', 'ration', 'products', 'payments', 'buybacks'];

    protected $fillable = [
        'family_id', 'ration_id', 'assigned_at',
        'received', 'total_cost', 'amount_paid', 'due_amount',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'received' => 'boolean',
    ];

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function ration(): BelongsTo
    {
        return $this->belongsTo(Ration::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(FamilyRationProduct::class);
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
