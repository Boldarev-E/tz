FROM php:8.2-fpm

# Установка системных зависимостей
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libicu-dev \
    zip \
    unzip \
    sqlite3 \
    libsqlite3-dev \
    supervisor \
    mariadb-client \
    && rm -rf /var/lib/apt/lists/*

# Установка PHP расширений (включая pdo_mysql с использованием native driver)
RUN docker-php-ext-configure pdo_mysql --with-pdo-mysql=mysqlnd && \
    docker-php-ext-install pdo pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd zip intl

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Установка Node.js и npm (для Vite)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# Создание рабочей директории
WORKDIR /var/www/backend

# Копирование файлов composer
COPY composer.json composer.lock ./

# Установка PHP зависимостей без выполнения скриптов (т.к. artisan еще не скопирован)
RUN composer install --no-interaction --prefer-dist --no-scripts --no-autoloader

# Копирование файлов package.json для Node.js зависимостей
COPY package*.json ./

# Установка Node.js зависимостей
RUN npm ci

# Копирование остальных файлов приложения
COPY . .

# Завершение установки composer (генерация autoloader и выполнение скриптов)
RUN composer dump-autoload --optimize && \
    php artisan package:discover --ansi

# Создание директорий и установка прав
RUN mkdir -p storage/logs storage/framework/sessions storage/framework/views storage/framework/cache \
    && chown -R www-data:www-data /var/www/backend \
    && chmod -R 775 storage bootstrap/cache

# Копирование конфигурации supervisor
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Создание entrypoint скрипта
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 8000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

