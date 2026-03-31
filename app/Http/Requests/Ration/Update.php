<?php

namespace App\Http\Requests\Ration;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'  => ['sometimes', 'string', 'max:255'],
            'month' => ['sometimes', 'integer', 'between:1,12'],
            'year'  => ['sometimes', 'integer', 'min:2000'],
        ];
    }
}
