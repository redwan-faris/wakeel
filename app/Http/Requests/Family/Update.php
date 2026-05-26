<?php

namespace App\Http\Requests\Family;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Update extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('family');

        return [
            'ration_card_number' => ['nullable', 'string', 'max:50', Rule::unique('families', 'ration_card_number')->ignore($id)],
            'name'               => ['sometimes', 'string', 'max:255'],
            'head_profession'    => ['nullable', 'string', 'max:255'],
            'address'            => ['sometimes', 'string'],
            'province'           => ['sometimes', 'string', 'max:255'],
            'district'           => ['sometimes', 'string', 'max:255'],
            'neighborhood'       => ['nullable', 'string', 'max:255'],
            'alley'              => ['nullable', 'string', 'max:100'],
            'house_number'       => ['nullable', 'string', 'max:50'],
            'agent_name'         => ['nullable', 'string', 'max:255'],
            'registered_at'      => ['nullable', 'date'],
        ];
    }
}
