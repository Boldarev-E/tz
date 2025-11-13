<?php

namespace App\Contracts\Repositories;

use App\Models\User;

interface UserRepositoryInterface
{
    public function create(array $data): User;
    public function findById(int $id): ?User;
    public function findByEmail(string $email): ?User;
    public function existsByEmail(string $email): bool;
    public function update(User $user, array $data): User;
    public function delete(User $user): bool;
}
