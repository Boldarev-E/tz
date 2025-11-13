<?php

namespace App\Repositories\ParserSetting;

use App\Contracts\Repositories\ParserSettingRepositoryInterface;
use App\Models\ParserSetting;

class ParserSettingRepository implements ParserSettingRepositoryInterface
{
    public function __construct(
        private readonly ParserSetting $model,
    ) {}

    public function getFirst(): ?ParserSetting
    {
        return $this->model->first();
    }

    public function getOrCreate(): ParserSetting
    {
        $setting = $this->model->first();
        
        if (!$setting) {
            throw new \Exception('Настройки парсера не найдены. Создайте их через API.');
        }
        
        return $setting;
    }

    public function create(array $data): ParserSetting
    {
        return $this->model->create($data);
    }

    public function update(ParserSetting $setting, array $data): ParserSetting
    {
        $setting->update($data);
        return $setting->refresh();
    }
}

