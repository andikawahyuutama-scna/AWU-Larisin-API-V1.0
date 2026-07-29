<?php

namespace App\Interfaces\Repository;

use App\Models\Inventories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface InventoryRepositoryInterface
{
    public function getAll(int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ?Inventories;

    public function create(array $data): Inventories;

    public function update(Inventories $inventory,array $data): bool;

    public function delete(Inventories $inventory): bool;

    public function findByBarcode(string $barcode): ?Inventories;

    public function findByInventoryCode(string $inventoryCode): ?Inventories;
}