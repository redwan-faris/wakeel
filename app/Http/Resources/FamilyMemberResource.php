<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FamilyMemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'family_id'   => $this->family_id,
            'name'        => $this->name,
            'national_id' => $this->national_id,
            'phone'       => $this->phone,
            'gender'      => $this->gender,
            'relation'    => $this->relation,
            'birth_date'  => $this->birth_date,
            'is_head'     => $this->is_head,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}
