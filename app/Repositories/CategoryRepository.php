<?php

namespace App\Repositories;

use App\Interfaces\CategoryRepositoryInterface;
use App\Models\Categories;


class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAll(int $perPage = 10)
    {
        return Categories::latest()->paginate($perPage);
    }

    public function findById(int $id): ?Categories
    {
        return Categories::find($id);
    }

    public function create(array $data): Categories
    {
        return Categories::create($data);
    }

    public function update(Categories $category, array $data): bool
    {
        return $category->update($data);
    }

    public function delete(Categories $category): bool
    {
        return $category->delete();
    }
}