<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInventoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [

            'category_id' => [
                'required',
                'exists:categories,id'
            ],

            'supplier_id' => [
                'required',
                'exists:suppliers,id'
            ],

            'name' => [
                'required',
                'string',
                'max:150'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'purchase_price' => [
                'required',
                'numeric',
                'min:0'
            ],

            'selling_price' => [
                'required',
                'numeric',
                'gte:purchase_price'
            ],

            'stock' => [
                'required',
                'integer',
                'min:0'
            ],

            'minimum_stock' => [
                'required',
                'integer',
                'min:0'
            ],

            'unit' => [
                'required',
                'string',
                'max:20'
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                    'out_of_stock'
                ])
            ],

        ];
    }
}