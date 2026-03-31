<?php

namespace App\Http\Requests\FamilyRation;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_id'   => ['required', 'uuid', 'exists:families,id'],
            'ration_id'   => ['required', 'uuid', 'exists:rations,id'],
            'assigned_at' => ['nullable', 'date'],
            'received'    => ['boolean'],
            'total_cost'  => ['nullable', 'numeric', 'min:0'],
            'amount_paid' => ['nullable', 'numeric', 'min:0'],
            'due_amount'  => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
