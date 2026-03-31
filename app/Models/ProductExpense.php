<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductExpense extends Model
{
    use HasFactory, HasUuids;

    public array $allowedFilters = ['ration_product_id'];

    public array $allowedSorts = ['paid_at', 'total_cost', 'created_at'];

    public array $allowedIncludes = ['rationProduct'];

    protected $fillable = ['ration_product_id', 'cost_per_unit', 'total_cost', 'paid_at'];

    protected $casts = ['paid_at' => 'datetime'];

    public function rationProduct(): BelongsTo
    {
        return $this->belongsTo(RationProduct::class);
    }
}
