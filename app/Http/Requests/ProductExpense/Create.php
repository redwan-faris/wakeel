<?php

namespace App\Http\Requests\ProductExpense;

use Illuminate\Foundation\Http\FormRequest;

class Create extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'ration_product_id' => ['required', 'uuid', 'exists:ration_products,id'],
            'cost_per_unit'     => ['required', 'numeric', 'min:0'],
            'total_cost'        => ['required', 'numeric', 'min:0'],
            'paid_at'           => ['nullable', 'date'],
        ];
    }
}
