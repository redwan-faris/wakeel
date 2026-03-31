<?php

namespace App\Http\Requests\RationProduct;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'ration_id'        => ['sometimes', 'uuid', 'exists:rations,id'],
            'product_id'       => ['sometimes', 'uuid', 'exists:products,id'],
            'default_quantity' => ['sometimes', 'numeric', 'min:0'],
            'price_per_unit'   => ['sometimes', 'numeric', 'min:0'],
        ];
    }
}
