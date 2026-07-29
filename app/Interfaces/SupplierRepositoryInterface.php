<?php

namespace App\Interfaces;

use App\Models\Suppliers;

interface SupplierRepositoryInterface
{
    public function getAll(int $perPage = 10);

    public function findById(int $id): ?Suppliers;

    public function create(array $data): Suppliers;

    public function update(Suppliers $supplier, array $data): bool;

    public function delete(Suppliers $supplier): bool;

    public function findBySupplierCode(string $supplierCode): ?Suppliers;
}

