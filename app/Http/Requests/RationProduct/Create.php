<?php

namespace App\Http\Requests\RationProduct;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'ration_id'        => ['required', 'uuid', 'exists:rations,id'],
            'product_id'       => ['required', 'uuid', 'exists:products,id'],
            'default_quantity' => ['required', 'numeric', 'min:0'],
            'price_per_unit'   => ['required', 'numeric', 'min:0'],
        ];
    }
}
