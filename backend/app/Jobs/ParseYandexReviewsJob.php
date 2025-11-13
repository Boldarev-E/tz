<?php

namespace App\Jobs;

use App\Models\ParserSetting;
use App\Services\Parser\ParserService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ParseYandexReviewsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private int $parserSettingId
    ) {}

    /**
     * Execute the job.
     */
    public function handle(ParserService $parserService): void
    {
        $setting = ParserSetting::findOrFail($this->parserSettingId);

        try {
            Log::info('Starting parsing', ['url' => $setting->yandex_url]);

            $parserService->parseReviews($setting);

            Log::info("Parsing completed", [
                'parser_setting_id' => $setting->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Parsing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}
