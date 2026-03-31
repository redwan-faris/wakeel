<?php

namespace App\Http\Requests\FamilyRationProduct;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_ration_id' => ['sometimes', 'uuid', 'exists:family_rations,id'],
            'product_id'       => ['sometimes', 'uuid', 'exists:products,id'],
            'quantity'         => ['sometimes', 'numeric', 'min:0'],
        ];
    }
}
