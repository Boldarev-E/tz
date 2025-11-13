<?php

namespace App\Listeners\Auth;

use App\Events\Auth\UserRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendWelcomeEmail implements ShouldQueue
{
    public function handle(UserRegistered $event): void
    {
        Log::info('Добро пожаловать!');
    }

    public function failed(UserRegistered $event, Throwable $exception): void
    {
        Log::error('Ошибка при отправке письма', ['event' => $event, 'exception' => $exception->getMessage()]);
    }
}
