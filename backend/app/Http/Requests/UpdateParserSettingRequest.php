<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateParserSettingRequest extends FormRequest
{
    /**
     * Определяет, авторизирован ли пользователь для этого запроса.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации для запроса.
     */
    public function rules(): array
    {
        return [
            'yandex_url' => 'required|url',
        ];
    }

    /**
     * Пользовательские сообщения об ошибках.
     */
    public function messages(): array
    {
        return [
            'yandex_url.required' => 'URL Яндекса обязателен',
            'yandex_url.url' => 'Некорректный формат URL',
        ];
    }
}

