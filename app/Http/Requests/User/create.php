<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'string', 'max:255', 'unique:users'],
            'phone'       => ['required', 'string', 'max:20'],
        ];
    }
}
