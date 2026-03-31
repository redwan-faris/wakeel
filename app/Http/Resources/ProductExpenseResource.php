<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductExpenseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'ration_product_id' => $this->ration_product_id,
            'cost_per_unit'     => $this->cost_per_unit,
            'total_cost'        => $this->total_cost,
            'paid_at'           => $this->paid_at,
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
        ];
    }
}
