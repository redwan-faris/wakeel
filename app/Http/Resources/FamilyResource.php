<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FamilyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'ration_card_number' => $this->ration_card_number,
            'name'               => $this->name,
            'head_profession'    => $this->head_profession,
            'address'            => $this->address,
            'province'           => $this->province,
            'district'           => $this->district,
            'neighborhood'       => $this->neighborhood,
            'alley'              => $this->alley,
            'house_number'       => $this->house_number,
            'agent_name'         => $this->agent_name,
            'registered_at'      => $this->registered_at,
            'created_at'         => $this->created_at,
            'updated_at'         => $this->updated_at,
        ];
    }
}
