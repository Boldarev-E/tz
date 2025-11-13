<?php

namespace App\Actions\Parser;

use App\Contracts\Repositories\ParserSettingRepositoryInterface;
use App\DTOs\UpdateParserSettingDTO;
use App\Jobs\ParseYandexReviewsJob;
use App\Models\ParserSetting;
use Illuminate\Support\Facades\DB;

class UpdateParserSettingAction
{
    public function __construct(
        private readonly ParserSettingRepositoryInterface $parserSettingRepository,
    ) {}

    public function execute(UpdateParserSettingDTO $data): ParserSetting
    {
        return DB::transaction(function () use ($data) {
            // Получаем существующую или создаем новую
            $setting = $this->parserSettingRepository->getFirst();
            
            if (!$setting) {
                $setting = $this->parserSettingRepository->create([
                    'yandex_url' => $data->yandex_url,
                    'is_active' => true,
                ]);
            } else {
                $setting = $this->parserSettingRepository->update($setting, [
                    'yandex_url' => $data->yandex_url,
                    'is_active' => true,
                ]);
            }

            // Запускаем парсинг в очереди
            ParseYandexReviewsJob::dispatch($setting->id);

            return $setting;
        });
    }
}

