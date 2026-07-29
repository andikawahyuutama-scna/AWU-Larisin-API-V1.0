<?php

namespace App\Repositories;

use App\Interfaces\Repository\InventoryRepositoryInterface;
use App\Models\Inventories;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class InventoryRepository implements InventoryRepositoryInterface
{

    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        return Inventories::with(['category','supplier'])
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): ?Inventories
    {
        return Inventories::find($id);
    }

    public function create(array $data): Inventories
    {
        return Inventories::create($data);
    }

    public function update(Inventories $inventory,array $data): bool
    {
        return $inventory->update($data);
    }

    public function delete(Inventories $inventory): bool
    {
        return $inventory->delete();
    }

    public function findByBarcode(string $barcode): ?Inventories
    {
        return Inventories::where('barcode',$barcode)->first();
    }

    public function findByInventoryCode(string $inventoryCode): ?Inventories
    {
        return Inventories::where('inventory_code',$inventoryCode)->first();
    }

}