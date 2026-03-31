<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RationBuyback extends Model
{
    use HasFactory, HasUuids;

    public array $allowedFilters = ['family_id', 'family_ration_id', 'product_id'];

    public array $allowedSorts = ['sold_at', 'total_received', 'created_at'];

    public array $allowedIncludes = ['family', 'familyRation', 'product'];

    protected $fillable = [
        'family_id', 'family_ration_id', 'product_id',
        'quantity', 'price_per_unit', 'total_received', 'sold_at',
    ];

    protected $casts = ['sold_at' => 'datetime'];

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function familyRation(): BelongsTo
    {
        return $this->belongsTo(FamilyRation::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
