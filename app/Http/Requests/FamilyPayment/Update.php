<?php

namespace App\Http\Requests\FamilyPayment;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_id'        => ['sometimes', 'uuid', 'exists:families,id'],
            'family_ration_id' => ['sometimes', 'uuid', 'exists:family_rations,id'],
            'amount'           => ['sometimes', 'numeric', 'min:0'],
            'paid_at'          => ['nullable', 'date'],
            'method'           => ['sometimes', 'string', 'in:cash,card'],
        ];
    }
}
