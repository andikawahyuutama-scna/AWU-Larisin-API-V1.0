<?php

namespace App\Repositories;

use App\interfaces\SupplierRepositoryInterface;
use App\Models\Suppliers;

class SupplierRepository implements SupplierRepositoryInterface
{
    public function getAll(int $perPage = 10)
    {
        return Suppliers::latest()->paginate($perPage);
    }

    public function findById(int $id): ?Suppliers
    {
        return Suppliers::find($id);
    }

    public function findBySupplierCode(string $supplierCode): ?Suppliers
    {
        return Suppliers::where('supplier_code', $supplierCode)->first();
    }

    public function create(array $data): Suppliers
    {
        return Suppliers::create($data);
    }

    public function update(Suppliers $supplier, array $data): bool
    {
        return $supplier->update($data);
    }

    public function delete(Suppliers $supplier): bool
    {
        return $supplier->delete();
    }
}