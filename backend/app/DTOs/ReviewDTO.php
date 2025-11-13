<?php

namespace App\DTOs;

class ReviewDTO
{
    public function __construct(
        public string $authorName,
        public int $rating,
        public string $reviewText,
        public string $publishedAt,
        public string $hash,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            authorName: $data['author_name'],
            rating: $data['rating'],
            reviewText: $data['review_text'],
            publishedAt: $data['published_at'],
            hash: $data['hash'],
        );
    }

    public function toArray(): array
    {
        return [
            'author_name' => $this->authorName,
            'rating' => $this->rating,
            'review_text' => $this->reviewText,
            'published_at' => $this->publishedAt,
            'yandex_review_hash' => $this->hash,
        ];
    }
}

