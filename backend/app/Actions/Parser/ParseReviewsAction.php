<?php

namespace App\Actions\Parser;

use App\Contracts\Repositories\ParserSettingRepositoryInterface;
use App\Contracts\Repositories\ReviewRepositoryInterface;
use App\Services\YandexMapsParserService;
use App\Models\ParserSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ParseReviewsAction
{
    public function __construct(
        private readonly YandexMapsParserService $parserService,
        private readonly ParserSettingRepositoryInterface $parserSettingRepository,
        private readonly ReviewRepositoryInterface $reviewRepository,
    ) {}

    public function execute(ParserSetting $setting): ParserSetting
    {
        try {
            return DB::transaction(function () use ($setting) {
                $parseResult = $this->parserService->parseReviews($setting->yandex_url);

                // Сохраняем информацию об организации
                $this->parserSettingRepository->update($setting, [
                    'organization_name' => $parseResult['organization_name'],
                    'average_rating' => $parseResult['average_rating'],
                    'total_reviews_count' => $parseResult['total_reviews_count'],
                    'last_parsed_at' => now(),
                ]);

                // Сохраняем отзывы
                foreach ($parseResult['reviews'] as $reviewDTO) {
                    $this->reviewRepository->findOrCreate(
                        ['yandex_review_hash' => $reviewDTO->hash],
                        [
                            'author_name' => $reviewDTO->authorName,
                            'rating' => $reviewDTO->rating,
                            'review_text' => $reviewDTO->reviewText,
                            'published_at' => $reviewDTO->publishedAt,
                        ]
                    );
                }

                return $setting->refresh();
            });
        } catch (\Exception $e) {
            Log::error('Parser action failed', [
                'parser_setting_id' => $setting->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}

