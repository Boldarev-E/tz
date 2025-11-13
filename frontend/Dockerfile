FROM node:20-alpine

# Установка системных зависимостей
RUN apk add --no-cache \
    git \
    curl

# Создание рабочей директории
WORKDIR /var/www/frontend

# Копирование файлов package.json
COPY package*.json ./

# Установка зависимостей
RUN npm ci

# Копирование остальных файлов приложения
COPY . .

# Сборка приложения (для production)
# RUN npm run build

# Создание пользователя для запуска приложения
RUN addgroup -g 1000 node && \
    adduser -D -u 1000 -G node node || true && \
    chown -R node:node /var/www/frontend

USER node

EXPOSE 3000

# Запуск в dev режиме (для production используйте npm run start)
CMD ["npm", "run", "dev"]

