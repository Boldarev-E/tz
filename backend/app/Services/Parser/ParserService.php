<?php

namespace App\Services\Parser;

use App\Actions\Parser\ParseReviewsAction;
use App\Actions\Parser\UpdateParserSettingAction;
use App\Contracts\Repositories\ParserSettingRepositoryInterface;
use App\DTOs\UpdateParserSettingDTO;
use App\Models\ParserSetting;

class ParserService
{
    public function __construct(
        private readonly ParserSettingRepositoryInterface $parserSettingRepository,
        private readonly UpdateParserSettingAction $updateParserSettingAction,
        private readonly ParseReviewsAction $parseReviewsAction,
    ) {}

    /**
     * Получить текущие настройки парсера
     */
    public function getSettings(): ?ParserSetting
    {
        return $this->parserSettingRepository->getFirst();
    }

    /**
     * Обновить настройки парсера и запустить парсинг
     */
    public function updateSettings(UpdateParserSettingDTO $data): ParserSetting
    {
        return $this->updateParserSettingAction->execute($data);
    }

    /**
     * Получить статус парсинга
     */
    public function getParsingStatus(): array
    {
        $setting = $this->parserSettingRepository->getFirst();

        return [
            'last_parsed_at' => $setting?->last_parsed_at,
            'organization_name' => $setting?->organization_name,
            'average_rating' => $setting?->average_rating,
            'total_reviews_count' => $setting?->total_reviews_count,
        ];
    }

    /**
     * Выполнить парсинг отзывов
     */
    public function parseReviews(ParserSetting $setting): ParserSetting
    {
        return $this->parseReviewsAction->execute($setting);
    }
}

