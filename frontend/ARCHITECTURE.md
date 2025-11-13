# Архитектура приложения

## 🏛️ Принципы архитектуры

### 1. Separation of Concerns (Разделение ответственности)

Каждый слой приложения отвечает за свою функциональность:

- **Types** - Определение типов данных
- **Schemas** - Валидация данных
- **Utils** - Вспомогательные функции
- **Composables** - Логика состояния и бизнес-логика
- **Components** - UI компоненты
- **Pages** - Роутинг и композиция компонентов
- **Layouts** - Общая структура страниц

### 2. Single Responsibility Principle (Принцип единственной ответственности)

Каждый файл/функция отвечает только за одну задачу:

```typescript
// ❌ Плохо - слишком много ответственности
function handleLogin(email, password) {
  validate(email, password)
  sendRequest()
  updateUI()
  redirectUser()
}

// ✅ Хорошо - разделение ответственности
function validateCredentials(credentials) { ... }
function loginUser(credentials) { ... }
function updateAuthState(user) { ... }
```

### 3. DRY (Don't Repeat Yourself)

Переиспользование кода через:

- Composables для логики
- UI компоненты для интерфейса
- Utility функции для общих операций
- Schemas для валидации

### 4. Type Safety (Типобезопасность)

Строгая типизация на всех уровнях:

```typescript
// Типы данных
interface User { ... }

// Типы API ответов
type ApiResult<T> = ...

// Типы форм
interface FormState<T> { ... }
```

## 📊 Слои приложения

### Layer 1: Types & Schemas

**Назначение**: Определение структуры данных и правил валидации

```
types/
├── auth.ts       # User, LoginCredentials, RegisterCredentials
├── api.ts        # ApiError, ApiResponse, ApiResult
└── form.ts       # FormState, UseFormOptions

schemas/
└── auth.schema.ts  # Zod схемы для валидации
```

**Принцип**: Это foundation слой - все остальные слои опираются на него.

### Layer 2: Utils

**Назначение**: Чистые функции без побочных эффектов

```
utils/
├── errors.ts       # parseApiError, flattenValidationErrors
└── validation.ts   # validateField, zodErrorToFieldErrors
```

**Характеристики**:
- Нет зависимостей от Vue
- Легко тестируются
- Переиспользуемые

### Layer 3: Composables

**Назначение**: Бизнес-логика и управление состоянием

```
composables/
├── useAuth.ts    # Аутентификация
└── useForm.ts    # Управление формами
```

**Принципы**:
- Используют Composition API
- Возвращают reactive состояние
- Инкапсулируют сложную логику

**Пример структуры**:

```typescript
export const useAuth = () => {
  // State
  const user = ref<User | null>(null)
  const loading = ref(false)
  
  // Computed
  const isAuthenticated = computed(() => !!user.value)
  
  // Actions
  const login = async (credentials) => { ... }
  
  // Return API
  return {
    user: readonly(user),
    loading: readonly(loading),
    isAuthenticated,
    login,
  }
}
```

### Layer 4: Components

**Назначение**: Переиспользуемые UI элементы

```
components/
├── ui/                    # Базовые UI компоненты
│   ├── AppInput.vue      # Generic, reusable
│   ├── AppButton.vue
│   └── AppAlert.vue
└── auth/                  # Доменные компоненты
    ├── LoginForm.vue      # Specific to domain
    └── RegisterForm.vue
```

**Принципы**:

#### UI компоненты:
- Без бизнес-логики
- Только props и events
- Полностью переиспользуемые

```vue
<script setup lang="ts">
interface Props {
  modelValue: string
  error?: string | null
}

const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void
}>()
</script>
```

#### Доменные компоненты:
- Содержат бизнес-логику
- Используют composables
- Специфичны для конкретной функции

```vue
<script setup lang="ts">
const authStore = useAuth()
const form = useForm({ ... })
</script>
```

### Layer 5: Pages & Layouts

**Назначение**: Композиция компонентов и роутинг

```
pages/
├── index.vue           # Главная
├── auth/
│   ├── login.vue
│   └── register.vue
└── dashboard.vue

layouts/
├── default.vue         # Основной layout
└── auth.vue           # Layout для аутентификации
```

**Принципы**:
- Минимум логики
- Композиция компонентов
- Определение middleware

## 🔄 Поток данных

### 1. Аутентификация

```
User Input (Form)
    ↓
Component validates (Zod)
    ↓
Composable (useAuth)
    ↓
API Request (Sanctum)
    ↓
Update State
    ↓
Reactive UI Update
```

### 2. Обработка ошибок

```
API Error
    ↓
parseApiError (utils)
    ↓
Set form errors
    ↓
Display in UI
```

## 🎯 Паттерны и практики

### 1. Composition over Inheritance

Вместо наследования используем композицию:

```typescript
// ✅ Хорошо
const form = useForm({ ... })
const auth = useAuth()

// ❌ Избегать
class FormComponent extends BaseForm { ... }
```

### 2. Explicit over Implicit

Явные зависимости и поведение:

```typescript
// ✅ Хорошо - явные параметры
const login = async (credentials: LoginCredentials) => { ... }

// ❌ Плохо - неявные зависимости
const login = async () => {
  const credentials = getFromGlobalState()
  ...
}
```

### 3. Immutability

Использование readonly где возможно:

```typescript
return {
  user: readonly(user),
  loading: readonly(loading),
}
```

### 4. Error Boundaries

Централизованная обработка ошибок:

```typescript
try {
  await someOperation()
} catch (error) {
  const apiError = parseApiError(error)
  handleError(apiError)
}
```

## 🧩 Расширяемость

### Добавление новой функции

1. **Определите типы** (`types/`)
2. **Создайте схему валидации** (`schemas/`)
3. **Добавьте утилиты** (`utils/`)
4. **Создайте composable** (`composables/`)
5. **Создайте UI компоненты** (`components/`)
6. **Создайте страницу** (`pages/`)

### Пример: Добавление профиля пользователя

```typescript
// 1. types/profile.ts
export interface Profile {
  bio: string
  avatar: string
}

// 2. schemas/profile.schema.ts
export const profileSchema = z.object({
  bio: z.string().max(500),
  avatar: z.string().url(),
})

// 3. composables/useProfile.ts
export const useProfile = () => {
  // ...логика профиля
}

// 4. components/profile/ProfileForm.vue
// 5. pages/profile.vue
```

## 📈 Масштабирование

### Малое приложение (текущее)
```
app/
├── components/
├── composables/
├── pages/
└── types/
```

### Среднее приложение
```
app/
├── features/           # Feature-based organization
│   ├── auth/
│   ├── profile/
│   └── dashboard/
└── shared/            # Shared code
    ├── components/
    ├── composables/
    └── utils/
```

### Крупное приложение
```
app/
├── modules/           # Module-based architecture
│   ├── auth/
│   │   ├── api/
│   │   ├── components/
│   │   ├── composables/
│   │   ├── pages/
│   │   └── types/
│   └── users/
└── core/             # Core functionality
```

## 🎓 Ключевые концепции

### 1. Reactivity
Vue 3 Composition API обеспечивает реактивность:

```typescript
const count = ref(0)           // Reactive primitive
const user = reactive({ ... }) // Reactive object
const double = computed(() => count.value * 2) // Computed
```

### 2. Composables
Переиспользуемая логика:

```typescript
export function useCounter() {
  const count = ref(0)
  const increment = () => count.value++
  return { count, increment }
}
```

### 3. Middleware
Защита роутов:

```typescript
export default defineNuxtRouteMiddleware((to, from) => {
  if (!isAuthenticated()) {
    return navigateTo('/login')
  }
})
```

## 🔒 Безопасность

1. **CSRF Protection** - Автоматически через Sanctum
2. **XSS Prevention** - Vue автоматически экранирует
3. **Type Safety** - TypeScript предотвращает ошибки
4. **Validation** - Zod валидация на клиенте и сервере
5. **Secure Cookies** - HttpOnly, Secure, SameSite

## 🚀 Производительность

1. **Code Splitting** - Автоматически Nuxt
2. **Lazy Loading** - Компоненты и роуты
3. **SSR** - Server-side rendering
4. **Caching** - HTTP кэширование
5. **Minification** - Автоматическая оптимизация

## 📚 Дальнейшее чтение

- [Vue 3 Composition API](https://vuejs.org/guide/extras/composition-api-faq.html)
- [Nuxt 3 Architecture](https://nuxt.com/docs/guide/concepts/auto-imports)
- [Clean Architecture](https://blog.cleancoder.com/uncle-bob/2012/08/13/the-clean-architecture.html)
- [TypeScript Best Practices](https://www.typescriptlang.org/docs/handbook/declaration-files/do-s-and-don-ts.html)

