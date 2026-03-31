<?php

namespace App\Http\Requests\RationBuyback;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'family_id'        => ['required', 'uuid', 'exists:families,id'],
            'family_ration_id' => ['required', 'uuid', 'exists:family_rations,id'],
            'product_id'       => ['required', 'uuid', 'exists:products,id'],
            'quantity'         => ['required', 'numeric', 'min:0'],
            'price_per_unit'   => ['required', 'numeric', 'min:0'],
            'total_received'   => ['required', 'numeric', 'min:0'],
            'sold_at'          => ['nullable', 'date'],
        ];
    }
}
