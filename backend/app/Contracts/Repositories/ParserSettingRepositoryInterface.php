<?php

namespace App\Contracts\Repositories;

use App\Models\ParserSetting;

interface ParserSettingRepositoryInterface
{
    public function getFirst(): ?ParserSetting;
    public function getOrCreate(): ParserSetting;
    public function create(array $data): ParserSetting;
    public function update(ParserSetting $setting, array $data): ParserSetting;
}

