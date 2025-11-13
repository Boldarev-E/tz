<?php

namespace App\Http\Controllers;

use App\DTOs\UpdateParserSettingDTO;
use App\Http\Requests\UpdateParserSettingRequest;
use App\Services\Parser\ParserService;
use Illuminate\Http\JsonResponse;

class ParserSettingController extends Controller
{
    public function __construct(
        private readonly ParserService $parserService,
    ) {}

    public function show(): JsonResponse
    {
        $setting = $this->parserService->getSettings();
        return response()->json($setting);
    }

    public function update(UpdateParserSettingRequest $request): JsonResponse
    {
        $data = UpdateParserSettingDTO::fromRequest($request);
        $setting = $this->parserService->updateSettings($data);

        return response()->json([
            'message' => 'Настройки сохранены. Парсинг запущен.',
            'data' => $setting,
        ]);
    }

    public function status(): JsonResponse
    {
        $status = $this->parserService->getParsingStatus();
        
        return response()->json($status);
    }
}
