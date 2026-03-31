<?php

namespace App\Http\Requests\FamilyPayment;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_id'        => ['required', 'uuid', 'exists:families,id'],
            'family_ration_id' => ['required', 'uuid', 'exists:family_rations,id'],
            'amount'           => ['required', 'numeric', 'min:0'],
            'paid_at'          => ['nullable', 'date'],
            'method'           => ['required', 'string', 'in:cash,card'],
        ];
    }
}
