#!/bin/bash
set -e

echo "Подготовка приложения..."

# Ожидание готовности базы данных (если используется)
echo "Проверка базы данных MySQL..."

# Создание файла .env, если его нет
if [ ! -f .env ]; then
    echo "Создание файла .env из .env.example..."
    cp .env.example .env
fi

# Генерация ключа приложения, если его нет
if ! grep -q "APP_KEY=base64:" .env; then
    echo "Генерация ключа приложения..."
    php artisan key:generate --force
fi

# Ожидание доступности MySQL
if [ "$DB_CONNECTION" = "mysql" ] || [ "$DB_CONNECTION" = "mariadb" ]; then
    echo "Ожидание доступности MySQL на $DB_HOST:$DB_PORT..."
    for i in {1..30}; do
        if mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" -p"$DB_PASSWORD" -e "SELECT 1" &> /dev/null; then
            echo "✓ MySQL доступен!"
            break
        fi
        echo "Попытка $i/30 - ожидание MySQL..."
        sleep 2
    done
fi

# Выполнение миграций
echo "Запуск миграций..."
php artisan migrate --force

# Очистка кэша
echo "Очистка кэша..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Оптимизация (для production)
if [ "$APP_ENV" = "production" ]; then
    echo "Оптимизация для production..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "Приложение готово к работе!"

# Запуск supervisor
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf

