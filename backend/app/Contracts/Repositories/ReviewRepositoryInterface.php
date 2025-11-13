<?php

namespace App\Contracts\Repositories;

use App\Models\Review;

interface ReviewRepositoryInterface
{
    public function findByHash(string $hash): ?Review;
    public function create(array $data): Review;
    public function findOrCreate(array $attributes, array $values): Review;
}

