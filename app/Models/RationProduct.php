<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RationProduct extends Model
{
    use HasFactory, HasUuids;

    public array $allowedFilters = ['ration_id', 'product_id'];

    public array $allowedSorts = ['created_at'];

    public array $allowedIncludes = ['ration', 'product', 'expenses'];

    protected $fillable = ['ration_id', 'product_id', 'default_quantity', 'price_per_unit'];

    public function ration(): BelongsTo
    {
        return $this->belongsTo(Ration::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(ProductExpense::class);
    }
}
