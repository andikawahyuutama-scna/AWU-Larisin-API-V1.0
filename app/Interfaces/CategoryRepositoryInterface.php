<?php

namespace App\Interfaces;

use App\Models\Categories;

interface CategoryRepositoryInterface
{
    //
     public function getAll(int $perPage = 10);

    public function findById(int $id): ?Categories;

    public function create(array $data): Categories;

    public function update(Categories $category, array $data): bool;

    public function delete(Categories $category): bool;
}
