<?php

namespace App\Http\Requests\Family;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'          => ['sometimes', 'string', 'max:255'],
            'address'       => ['sometimes', 'string'],
            'province'      => ['sometimes', 'string', 'max:255'],
            'district'      => ['sometimes', 'string', 'max:255'],
            'registered_at' => ['nullable', 'date'],
        ];
    }
}
