# Frontend - Nuxt 4 Application

Профессиональное фронтенд приложение на Nuxt 4 с аутентификацией через Laravel Sanctum.

## 🚀 Технологии

- **Nuxt 4** - Modern Vue framework
- **Vue 3** - Composition API
- **TypeScript** - Strict type safety
- **Tailwind CSS** - Utility-first CSS
- **Zod** - Schema validation
- **VueUse** - Collection of Vue Composition Utilities
- **nuxt-auth-sanctum** - Laravel Sanctum authentication

## 📁 Архитектура проекта

```
app/
├── assets/
│   └── css/
│       └── main.css              # Global styles & Tailwind
├── components/
│   ├── auth/
│   │   ├── LoginForm.vue         # Форма входа
│   │   └── RegisterForm.vue      # Форма регистрации
│   └── ui/
│       ├── AppAlert.vue          # Компонент уведомлений
│       ├── AppButton.vue         # Кнопка
│       ├── AppInput.vue          # Поле ввода
│       └── PasswordRequirements.vue  # Индикатор требований к паролю
├── composables/
│   ├── useAuth.ts                # Composable для аутентификации
│   └── useForm.ts                # Универсальный composable для форм
├── layouts/
│   ├── auth.vue                  # Layout для страниц аутентификации
│   └── default.vue               # Основной layout
├── middleware/
│   ├── auth.ts                   # Middleware для защищенных роутов
│   └── guest.ts                  # Middleware для гостевых роутов
├── pages/
│   ├── auth/
│   │   ├── login.vue             # Страница входа
│   │   └── register.vue          # Страница регистрации
│   ├── dashboard.vue             # Dashboard пользователя
│   └── index.vue                 # Главная страница
├── schemas/
│   └── auth.schema.ts            # Zod схемы валидации
├── types/
│   ├── api.ts                    # API типы
│   ├── auth.ts                   # Auth типы
│   └── form.ts                   # Form типы
└── utils/
    ├── errors.ts                 # Обработка ошибок
    └── validation.ts             # Утилиты валидации
```

## 🏗️ Ключевые особенности

### 1. **Schema-based валидация**
Использование Zod для типобезопасной валидации форм:

```typescript
import { registerSchema } from '~/schemas/auth.schema'

const form = useForm({
  initialValues,
  schema: registerSchema,
  onSubmit: async (values) => {
    // Валидация выполняется автоматически
  }
})
```

### 2. **Переиспользуемые компоненты**
Все UI компоненты следуют единому стилю и доступности:

```vue
<AppInput
  v-model="email"
  label="Email"
  type="email"
  :error="errors.email"
/>
```

### 3. **Централизованная аутентификация**
Composable `useAuth` управляет всем состоянием аутентификации:

```typescript
const { user, login, register, logout, isAuthenticated } = useAuth()
```

### 4. **Строгая типизация**
TypeScript с strict mode для предотвращения ошибок:

```typescript
interface User {
  id: number
  name: string
  email: string
  // ...
}
```

## 🔧 Установка и запуск

### 1. Установка зависимостей

```bash
npm install
```

### 2. Настройка переменных окружения

Создайте файл `.env`:

```env
NUXT_PUBLIC_API_BASE_URL=http://localhost:8000
NUXT_PUBLIC_APP_URL=http://localhost:3000
```

### 3. Запуск dev сервера

```bash
npm run dev
```

Приложение будет доступно по адресу: http://localhost:3000

## 📝 Основные команды

```bash
# Development
npm run dev              # Запуск dev сервера

# Build
npm run build           # Сборка для продакшена
npm run preview         # Просмотр production сборки

# Generate
npm run generate        # Генерация статического сайта
```

## 🎨 Стилизация

Проект использует Tailwind CSS с кастомной цветовой схемой:

- **Primary**: Зеленый (#22c55e)
- **Destructive**: Красный (#ef4444)
- **Muted**: Серый для второстепенных элементов

Все компоненты поддерживают темную тему (готово к расширению).

## 🔐 Аутентификация

### Процесс логина

1. Пользователь вводит credentials
2. Форма валидируется через Zod
3. Отправка запроса через Sanctum
4. Получение CSRF cookie
5. Автоматический редирект на dashboard

### Процесс регистрации

1. Валидация в реальном времени
2. Проверка требований к паролю
3. Регистрация на backend
4. Автоматический вход после регистрации

## 🛡️ Middleware

### auth.ts
Защищает роуты от неавторизованных пользователей:

```typescript
definePageMeta({
  middleware: 'auth'
})
```

### guest.ts
Перенаправляет авторизованных пользователей:

```typescript
definePageMeta({
  middleware: 'guest'
})
```

## 📦 Composables

### useAuth
Управление аутентификацией:

```typescript
const { 
  user,           // Текущий пользователь
  login,          // Функция входа
  register,       // Функция регистрации
  logout,         // Функция выхода
  isAuthenticated // Статус авторизации
} = useAuth()
```

### useForm
Универсальное управление формами:

```typescript
const form = useForm({
  initialValues: { email: '', password: '' },
  schema: loginSchema,
  onSubmit: async (values) => {
    // Handle submit
  }
})
```

## 🧪 Лучшие практики

1. ✅ **Строгая типизация** - TypeScript strict mode
2. ✅ **Schema validation** - Zod для валидации
3. ✅ **Composition API** - Современный подход Vue 3
4. ✅ **Auto-imports** - Nuxt 4 conventions
5. ✅ **Accessibility** - ARIA атрибуты, semantic HTML
6. ✅ **Error handling** - Унифицированная обработка ошибок
7. ✅ **Code splitting** - Автоматическая оптимизация
8. ✅ **SSR ready** - Server-side rendering support

## 🔄 Взаимодействие с Backend

Приложение использует `nuxt-auth-sanctum` для:

- **CSRF protection** - Автоматическое управление токенами
- **Cookie-based auth** - Безопасная аутентификация
- **API requests** - Встроенный клиент с credentials

### Endpoints

```typescript
{
  csrf: '/sanctum/csrf-cookie',
  login: '/api/auth/login',
  logout: '/api/auth/logout',
  user: '/api/auth/me',
  register: '/api/auth/register'
}
```

## 📚 Полезные ссылки

- [Nuxt 4 Documentation](https://nuxt.com)
- [Vue 3 Documentation](https://vuejs.org)
- [Tailwind CSS](https://tailwindcss.com)
- [Zod Documentation](https://zod.dev)
- [nuxt-auth-sanctum](https://nuxt.com/modules/nuxt-auth-sanctum)

## 🤝 Contributing

При добавлении новых функций:

1. Создайте типы в `types/`
2. Добавьте схемы валидации в `schemas/`
3. Создайте переиспользуемые компоненты
4. Следуйте существующим паттернам

## 📄 License

MIT
