<?php

namespace App\Http\Requests\FamilyMember;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_id'  => ['sometimes', 'uuid', 'exists:families,id'],
            'user_id'    => ['sometimes', 'uuid', 'exists:users,id'],
            'relation'   => ['sometimes', 'string', 'in:father,mother,child'],
            'birth_date' => ['nullable', 'date'],
            'is_head'    => ['boolean'],
        ];
    }
}
