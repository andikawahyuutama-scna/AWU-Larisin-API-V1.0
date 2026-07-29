<?php

namespace App\Services;

use App\Interfaces\CategoryRepositoryInterface;
use App\Models\Categories;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepository
    ) {}

    public function getAll(int $perPage = 10)
    {
        return $this->categoryRepository->getAll($perPage);
    }

    public function findById(int $id): Categories
    {
        $category = $this->categoryRepository->findById($id);

        if (!$category) {
            throw new ModelNotFoundException('Category not found.');
        }

        return $category;
    }

    public function create(array $data): Categories
    {
        return $this->categoryRepository->create($data);
    }

    public function update(int $id, array $data): Categories
    {
        $category = $this->findById($id);

        $this->categoryRepository->update($category, $data);

        return $category->fresh();
    }

    public function delete(int $id): void
    {
        $category = $this->findById($id);

        $this->categoryRepository->delete($category);
    }
}