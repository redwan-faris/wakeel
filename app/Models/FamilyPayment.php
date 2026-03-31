<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyPayment extends Model
{
    use HasFactory, HasUuids;

    public array $allowedFilters = ['family_id', 'family_ration_id', 'method'];

    public array $allowedSorts = ['amount', 'paid_at', 'created_at'];

    public array $allowedIncludes = ['family', 'familyRation'];

    protected $fillable = ['family_id', 'family_ration_id', 'amount', 'paid_at', 'method'];

    protected $casts = ['paid_at' => 'datetime'];

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function familyRation(): BelongsTo
    {
        return $this->belongsTo(FamilyRation::class);
    }
}
