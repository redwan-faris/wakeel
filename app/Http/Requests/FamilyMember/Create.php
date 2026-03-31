<?php

namespace App\Http\Requests\FamilyMember;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_id'  => ['required', 'uuid', 'exists:families,id'],
            'user_id'    => ['required', 'uuid', 'exists:users,id'],
            'relation'   => ['required', 'string', 'in:father,mother,child'],
            'birth_date' => ['nullable', 'date'],
            'is_head'    => ['boolean'],
        ];
    }
}
