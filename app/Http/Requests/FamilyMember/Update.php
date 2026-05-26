<?php

namespace App\Http\Requests\FamilyMember;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_id'   => ['sometimes', 'uuid', 'exists:families,id'],
            'name'        => ['sometimes', 'string', 'max:255'],
            'national_id' => ['nullable', 'string', 'max:50'],
            'phone'       => ['nullable', 'string', 'max:20'],
            'gender'      => ['nullable', 'string', 'in:male,female'],
            'relation'    => ['sometimes', 'string', 'in:father,mother,child'],
            'birth_date'  => ['nullable', 'date'],
            'is_head'     => ['boolean'],
        ];
    }
}
