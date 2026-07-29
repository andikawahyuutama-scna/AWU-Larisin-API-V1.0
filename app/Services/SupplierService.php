<?php

namespace App\Services;

use App\Interfaces\SupplierRepositoryInterface;
use App\Models\Suppliers;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class SupplierService
{
    public function __construct(
        protected SupplierRepositoryInterface $supplierRepository
    ) {}

    public function getAll(int $perPage = 10)
    {
        return $this->supplierRepository->getAll($perPage);
    }

    public function findById(int $id): Suppliers
    {
        $supplier = $this->supplierRepository->findById($id);

        if (!$supplier) {
            throw new ModelNotFoundException('Supplier not found.');
        }

        return $supplier;
    }

    public function create(array $data): Suppliers
    {
        $data['supplier_code'] = 'SUP-' . strtoupper(Str::random(6));

        return $this->supplierRepository->create($data);
    }

    public function update(int $id, array $data): Suppliers
    {
        $supplier = $this->findById($id);

        $this->supplierRepository->update($supplier, $data);

        return $supplier->fresh();
    }

    public function delete(int $id): void
    {
        $supplier = $this->findById($id);

        $this->supplierRepository->delete($supplier);
    }
}