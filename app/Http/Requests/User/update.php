<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Update extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['sometimes', 'string', 'max:255'],
            'national_id' => ['sometimes', 'string', 'max:255', Rule::unique('users')->ignore($this->route('user'))],
            'phone'       => ['sometimes', 'string', 'max:20'],
        ];
    }
}
