<?php

namespace App\Http\Requests\FamilyRationProduct;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_ration_id' => ['required', 'uuid', 'exists:family_rations,id'],
            'product_id'       => ['required', 'uuid', 'exists:products,id'],
            'quantity'         => ['required', 'numeric', 'min:0'],
        ];
    }
}
