<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RationBuybackResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'family_id'        => $this->family_id,
            'family_ration_id' => $this->family_ration_id,
            'product_id'       => $this->product_id,
            'quantity'         => $this->quantity,
            'price_per_unit'   => $this->price_per_unit,
            'total_received'   => $this->total_received,
            'sold_at'          => $this->sold_at,
            'created_at'       => $this->created_at,
            'updated_at'       => $this->updated_at,
        ];
    }
}
