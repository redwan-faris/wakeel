<?php

namespace App\Http\Requests\FamilyMember;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_id'   => ['required', 'uuid', 'exists:families,id'],
            'name'        => ['required', 'string', 'max:255'],
            'national_id' => ['nullable', 'string', 'max:50'],
            'phone'       => ['nullable', 'string', 'max:20'],
            'gender'      => ['nullable', 'string', 'in:male,female'],
            'relation'    => ['required', 'string', 'in:father,mother,child'],
            'birth_date'  => ['nullable', 'date'],
            'is_head'     => ['boolean'],
        ];
    }
}
