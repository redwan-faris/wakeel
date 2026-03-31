<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyRationProduct extends Model
{
    use HasFactory, HasUuids;

    public array $allowedFilters = ['family_ration_id', 'product_id'];

    public array $allowedSorts = ['quantity', 'created_at'];

    public array $allowedIncludes = ['familyRation', 'product'];

    protected $fillable = ['family_ration_id', 'product_id', 'quantity'];

    public function familyRation(): BelongsTo
    {
        return $this->belongsTo(FamilyRation::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
