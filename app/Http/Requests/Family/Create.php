<?php

namespace App\Http\Requests\Family;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255'],
            'address'       => ['required', 'string'],
            'province'      => ['required', 'string', 'max:255'],
            'district'      => ['required', 'string', 'max:255'],
            'registered_at' => ['nullable', 'date'],
        ];
    }
}
