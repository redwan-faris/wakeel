<?php

namespace App\Http\Requests\ProductExpense;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'ration_product_id' => ['sometimes', 'uuid', 'exists:ration_products,id'],
            'cost_per_unit'     => ['sometimes', 'numeric', 'min:0'],
            'total_cost'        => ['sometimes', 'numeric', 'min:0'],
            'paid_at'           => ['nullable', 'date'],
        ];
    }
}
