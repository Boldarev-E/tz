<?php

/**
 * Скрипт для миграции данных из SQLite в MySQL
 * 
 * Использование:
 * php scripts/migrate-sqlite-to-mysql.php
 */

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as DB;

// Инициализация Laravel приложения
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$db = app('db');

echo "╔════════════════════════════════════════════╗\n";
echo "║   Миграция данных: SQLite → MySQL          ║\n";
echo "╚════════════════════════════════════════════╝\n\n";

try {
    // Таблицы для миграции в порядке зависимостей
    $tables = [
        'users',
        'personal_access_tokens',
        'parser_settings',
        'reviews',
    ];

    foreach ($tables as $table) {
        echo "📋 Обработка таблицы: {$table}...\n";
        
        // Получаем данные из SQLite
        $rows = $db->connection('sqlite')->table($table)->get();
        
        if ($rows->isEmpty()) {
            echo "   └─ Таблица пуста, пропускаем\n";
            continue;
        }

        // Переносим в MySQL
        $count = 0;
        foreach ($rows->chunk(100) as $chunk) {
            $db->connection('mysql')->table($table)->insertOrIgnore(
                $chunk->toArray()
            );
            $count += $chunk->count();
        }

        echo "   └─ ✓ Перенесено {$count} записей\n";
    }

    echo "\n✅ Миграция завершена успешно!\n\n";
    
    // Вывод статистики
    echo "📊 Статистика:\n";
    foreach ($tables as $table) {
        $count = $db->connection('mysql')->table($table)->count();
        echo "   • {$table}: {$count} записей\n";
    }

} catch (Exception $e) {
    echo "\n❌ Ошибка миграции:\n";
    echo "   {$e->getMessage()}\n\n";
    exit(1);
}

