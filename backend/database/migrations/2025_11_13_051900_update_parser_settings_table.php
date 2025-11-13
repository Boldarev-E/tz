<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Эта миграция нужна только если таблица уже была создана с nullable yandex_url
        // Если таблица создается с нуля, используется первая миграция
        Schema::table('parser_settings', function (Blueprint $table) {
            // Здесь можно добавить необходимые изменения
            // Пример: $table->string('yandex_url')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parser_settings', function (Blueprint $table) {
            //
        });
    }
};

