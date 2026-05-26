<?php

namespace App\Http\Requests\Family;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'ration_card_number' => ['nullable', 'string', 'max:50', 'unique:families,ration_card_number'],
            'name'               => ['required', 'string', 'max:255'],
            'head_profession'    => ['nullable', 'string', 'max:255'],
            'address'            => ['required', 'string'],
            'province'           => ['required', 'string', 'max:255'],
            'district'           => ['required', 'string', 'max:255'],
            'neighborhood'       => ['nullable', 'string', 'max:255'],
            'alley'              => ['nullable', 'string', 'max:100'],
            'house_number'       => ['nullable', 'string', 'max:50'],
            'agent_name'         => ['nullable', 'string', 'max:255'],
            'registered_at'      => ['nullable', 'date'],
        ];
    }
}
