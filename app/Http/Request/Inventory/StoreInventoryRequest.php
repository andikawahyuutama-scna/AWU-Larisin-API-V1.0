<?php
    namespace App\Http\Request\Inventory;

    use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryRequest extends FormRequest
{
     public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return[
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|gte:purchase_price',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'status' => 'required|in:active,inactive,out_of_stock'
        ];
    }
}