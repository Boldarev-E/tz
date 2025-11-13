<?php

namespace App\Repositories\Review;

use App\Contracts\Repositories\ReviewRepositoryInterface;
use App\Models\Review;

class ReviewRepository implements ReviewRepositoryInterface
{
    public function __construct(
        private readonly Review $model,
    ) {}

    public function findByHash(string $hash): ?Review
    {
        return $this->model->where('yandex_review_hash', $hash)->first();
    }

    public function create(array $data): Review
    {
        return $this->model->create($data);
    }

    public function findOrCreate(array $attributes, array $values): Review
    {
        return $this->model->firstOrCreate($attributes, $values);
    }
}

