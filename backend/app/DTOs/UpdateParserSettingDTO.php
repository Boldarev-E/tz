<?php

namespace App\DTOs;

use App\Http\Requests\UpdateParserSettingRequest;

class UpdateParserSettingDTO
{
    public function __construct(
        public readonly string $yandex_url,
    ) {}

    public static function fromRequest(UpdateParserSettingRequest $request): self
    {
        return new self(
            yandex_url: $request->validated('yandex_url'),
        );
    }
}

