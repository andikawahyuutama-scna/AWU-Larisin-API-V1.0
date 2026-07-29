<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [

            'id' => $this->id,

            'inventory_code' => $this->inventory_code,

            'barcode' => $this->barcode,

            'name' => $this->name,

            'description' => $this->description,

            'purchase_price' => $this->purchase_price,

            'selling_price' => $this->selling_price,

            'stock' => $this->stock,

            'minimum_stock' => $this->minimum_stock,

            'unit' => $this->unit,

            'status' => $this->status,

            'category' => [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
            ],

            'supplier' => [
                'id' => $this->supplier?->id,
                'company_name' => $this->supplier?->company_name,
            ],

            'created_by' => [
                'id' => $this->creator?->id,
                'name' => $this->creator?->name,
            ],

            'updated_by' => [
                'id' => $this->updater?->id,
                'name' => $this->updater?->name,
            ],

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,

        ];
    }
}