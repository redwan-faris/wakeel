<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FamilyRationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'family_id'   => $this->family_id,
            'ration_id'   => $this->ration_id,
            'assigned_at' => $this->assigned_at,
            'received'    => $this->received,
            'total_cost'  => $this->total_cost,
            'amount_paid' => $this->amount_paid,
            'due_amount'  => $this->due_amount,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}
