<?php

namespace App\Interfaces\Repository;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    /**
     * Get all users with pagination.
     */
    public function getAll(int $perPage = 10): LengthAwarePaginator;

    /**
     * Find user by ID.
     */
    public function findById(int $id): ?User;

    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Find user by username.
     */
    public function findByUsername(string $username): ?User;

    /**
     * Create new user.
     */
    public function create(array $data): User;

    /**
     * Update user.
     */
    public function update(User $user, array $data): bool;

    /**
     * Delete user (Soft Delete).
     */
    public function delete(User $user): bool;
}