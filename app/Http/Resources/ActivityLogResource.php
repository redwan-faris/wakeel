<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'user_id'       => $this->user_id,
            'action'        => $this->action,
            'subject_type'  => $this->subject_type,
            'subject_id'    => $this->subject_id,
            'subject_label' => $this->subject_label,
            'changes'       => $this->changes,
            'ip_address'    => $this->ip_address,
            'created_at'    => $this->created_at,
        ];
    }
}
