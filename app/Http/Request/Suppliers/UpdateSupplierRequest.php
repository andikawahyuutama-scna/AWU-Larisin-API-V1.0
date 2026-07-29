<?php

namespace App\Http\Requests\Supplier;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name'   => 'required|string|max:150',
            'contact_person' => 'required|string|max:100',
            'phone'          => 'required|string|max:20',
            'email'          => 'nullable|email|max:100',
            'address'        => 'required|string|max:255',
            'city'           => 'required|string|max:100',
            'province'       => 'required|string|max:100',
            'postal_code'    => 'required|string|max:10',
            'status'         => 'required|in:active,inactive',
        ];
    }
}