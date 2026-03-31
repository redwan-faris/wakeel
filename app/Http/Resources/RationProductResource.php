<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RationProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'ration_id'        => $this->ration_id,
            'product_id'       => $this->product_id,
            'default_quantity' => $this->default_quantity,
            'price_per_unit'   => $this->price_per_unit,
            'created_at'       => $this->created_at,
            'updated_at'       => $this->updated_at,
        ];
    }
}
