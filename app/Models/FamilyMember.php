<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyMember extends Model
{
    use HasFactory, HasUuids;

    public array $allowedFilters = ['relation', 'is_head', 'family_id'];

    public array $allowedSorts = ['birth_date', 'created_at'];

    public array $allowedIncludes = ['family', 'user'];

    protected $fillable = ['family_id', 'user_id', 'relation', 'birth_date', 'is_head'];

    protected $casts = ['birth_date' => 'date', 'is_head' => 'boolean'];

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
