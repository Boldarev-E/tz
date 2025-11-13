<?php

namespace App\Services;

use App\DTOs\ReviewDTO;
use DiDom\Document;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class YandexMapsParserService
{
    public function parseReviews(string $url): array
    {
        // Получаем HTML
        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
            'Accept-Language' => 'ru-RU,ru;q=0.9,en-US;q=0.8,en;q=0.7',
        ])->timeout(30)->get($url);

        if (!$response->successful()) {
            throw new \Exception('Failed to fetch URL: ' . $response->status());
        }

        $html = $response->body();
        $document = new Document($html);

        // Парсим общую информацию
        $organizationName = $this->parseOrganizationName($document);
        $stats = $this->parseStats($document);

        // Парсим отзывы
        $reviews = $this->parseReviewsList($document);

        return [
            'organization_name' => $organizationName,
            'average_rating' => $stats['average_rating'],
            'total_reviews_count' => $stats['total_count'],
            'reviews' => $reviews,
        ];
    }

    private function parseOrganizationName(Document $document): ?string
    {
        $nameElement = $document->first('h1.orgpage-header-view__header');
        if (!$nameElement) {
            $nameElement = $document->first('h1');
        }
        return $nameElement ? trim($nameElement->text()) : null;
    }

    private function parseStats(Document $document): array
    {
        // Средний рейтинг
        $ratingMeta = $document->first('meta[itemprop="ratingValue"]');
        $averageRating = $ratingMeta ? (float) $ratingMeta->getAttribute('content') : null;

        // Общее количество отзывов
        $countMeta = $document->first('meta[itemprop="ratingCount"]');
        $totalCount = $countMeta ? (int) $countMeta->getAttribute('content') : 0;

        return [
            'average_rating' => $averageRating,
            'total_count' => $totalCount,
        ];
    }

    private function parseReviewsList(Document $document): array
    {
        $reviewElements = $document->find('.business-reviews-card-view__review');
        $reviews = [];

        foreach ($reviewElements as $element) {
            try {
                $review = $this->parseReviewElement($element);
                if ($review) {
                    $reviews[] = $review;
                }
            } catch (\Exception $e) {
                // Логируем ошибку и продолжаем
                Log::warning('Failed to parse review', ['error' => $e->getMessage()]);
            }
        }

        return $reviews;
    }

    private function parseReviewElement($element): ?ReviewDTO
    {
        // Автор
        $authorElement = $element->first('span[itemprop="name"]');
        $authorName = $authorElement ? trim($authorElement->text()) : 'Аноним';

        // Рейтинг
        $ratingMeta = $element->first('meta[itemprop="ratingValue"]');
        $rating = $ratingMeta ? (int) floatval($ratingMeta->getAttribute('content')) : 0;

        // Дата
        $dateMeta = $element->first('meta[itemprop="datePublished"]');
        $publishedAt = $dateMeta ? $dateMeta->getAttribute('content') : now()->toIso8601String();

        // Текст отзыва
        $textElement = $element->first('[itemprop="reviewBody"] .spoiler-view__text-container');
        if (!$textElement) {
            $textElement = $element->first('[itemprop="reviewBody"]');
        }
        
        if (!$textElement) {
            return null;
        }

        $reviewText = trim($textElement->text());

        if (empty($reviewText)) {
            return null;
        }

        // Создаем уникальный hash
        $hash = md5($authorName . $publishedAt . substr($reviewText, 0, 100));

        return new ReviewDTO(
            authorName: $authorName,
            rating: $rating,
            reviewText: $reviewText,
            publishedAt: $publishedAt,
            hash: $hash,
        );
    }
}

