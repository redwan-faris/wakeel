<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FamilyPaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'family_id'        => $this->family_id,
            'family_ration_id' => $this->family_ration_id,
            'amount'           => $this->amount,
            'paid_at'          => $this->paid_at,
            'method'           => $this->method,
            'created_at'       => $this->created_at,
            'updated_at'       => $this->updated_at,
        ];
    }
}
