<?php

namespace App\Http\Requests\RationBuyback;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_id'        => ['sometimes', 'uuid', 'exists:families,id'],
            'family_ration_id' => ['sometimes', 'uuid', 'exists:family_rations,id'],
            'product_id'       => ['sometimes', 'uuid', 'exists:products,id'],
            'quantity'         => ['sometimes', 'numeric', 'min:0'],
            'price_per_unit'   => ['sometimes', 'numeric', 'min:0'],
            'total_received'   => ['sometimes', 'numeric', 'min:0'],
            'sold_at'          => ['nullable', 'date'],
        ];
    }
}
