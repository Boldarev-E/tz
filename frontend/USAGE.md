# Руководство по использованию

## 🎯 Быстрый старт

### Аутентификация

#### Вход в систему

```vue
<script setup lang="ts">
const { login } = useAuth()

const handleLogin = async () => {
  const result = await login({
    email: 'user@example.com',
    password: 'Password123'
  })
  
  if (result.success) {
    console.log('Пользователь:', result.data)
    // Автоматический редирект на /dashboard
  } else {
    console.error('Ошибка:', result.error)
  }
}
</script>
```

#### Регистрация

```vue
<script setup lang="ts">
const { register } = useAuth()

const handleRegister = async () => {
  const result = await register({
    name: 'Иван Иванов',
    email: 'ivan@example.com',
    password: 'Password123',
    password_confirmation: 'Password123'
  })
  
  if (result.success) {
    // Автоматический вход и редирект
  }
}
</script>
```

#### Выход из системы

```vue
<script setup lang="ts">
const { logout } = useAuth()

const handleLogout = async () => {
  await logout()
  // Автоматический редирект на /auth/login
}
</script>
```

#### Проверка авторизации

```vue
<script setup lang="ts">
const { isAuthenticated, user } = useAuth()
</script>

<template>
  <div v-if="isAuthenticated">
    Привет, {{ user?.name }}!
  </div>
  <div v-else>
    Пожалуйста, войдите в систему
  </div>
</template>
```

## 📝 Работа с формами

### Простая форма

```vue
<script setup lang="ts">
import { z } from 'zod'

const schema = z.object({
  email: z.string().email(),
  message: z.string().min(10)
})

const form = useForm({
  initialValues: {
    email: '',
    message: ''
  },
  schema,
  onSubmit: async (values) => {
    console.log('Отправка:', values)
    // API call here
  }
})
</script>

<template>
  <form @submit.prevent="form.handleSubmit">
    <AppInput
      :model-value="form.values.email.value"
      label="Email"
      :error="form.errors.value.email"
      @update:model-value="form.setFieldValue('email', $event)"
    />
    
    <AppButton
      type="submit"
      :loading="form.isSubmitting.value"
      :disabled="!form.isValid.value"
    >
      Отправить
    </AppButton>
  </form>
</template>
```

### Форма с кастомной валидацией

```vue
<script setup lang="ts">
const form = useForm({
  initialValues: { username: '' },
  schema: usernameSchema,
  onSubmit: async (values) => {
    // Проверка на уникальность username
    const exists = await checkUsernameExists(values.username)
    
    if (exists) {
      form.setFieldError('username', 'Имя пользователя занято')
      return
    }
    
    // Продолжить с сохранением
  }
})
</script>
```

### Работа с ошибками от API

```vue
<script setup lang="ts">
const form = useForm({
  initialValues: { email: '', password: '' },
  schema: loginSchema,
  onSubmit: async (values) => {
    try {
      await api.login(values)
    } catch (error) {
      const apiError = parseApiError(error)
      
      // Установить ошибки для конкретных полей
      if (apiError.errors) {
        form.setErrors(apiError.errors)
      }
      
      // Или показать общую ошибку
      generalError.value = apiError.message
    }
  }
})
</script>
```

## 🎨 UI Компоненты

### AppInput

```vue
<AppInput
  v-model="email"
  label="Email адрес"
  type="email"
  placeholder="example@mail.com"
  :error="errors.email"
  required
  autocomplete="email"
/>
```

### AppButton

```vue
<!-- Primary кнопка -->
<AppButton variant="primary">
  Сохранить
</AppButton>

<!-- Secondary кнопка -->
<AppButton variant="secondary">
  Отмена
</AppButton>

<!-- Destructive кнопка -->
<AppButton variant="destructive">
  Удалить
</AppButton>

<!-- Кнопка с loading -->
<AppButton
  variant="primary"
  :loading="isLoading"
  :disabled="isDisabled"
>
  Загрузка...
</AppButton>

<!-- Размеры -->
<AppButton size="sm">Маленькая</AppButton>
<AppButton size="md">Средняя</AppButton>
<AppButton size="lg">Большая</AppButton>

<!-- На всю ширину -->
<AppButton full-width>
  Во всю ширину
</AppButton>
```

### AppAlert

```vue
<!-- Success alert -->
<AppAlert variant="success">
  Операция выполнена успешно!
</AppAlert>

<!-- Error alert -->
<AppAlert variant="destructive">
  Произошла ошибка при выполнении операции
</AppAlert>

<!-- Warning alert -->
<AppAlert variant="warning">
  Внимание! Это действие необратимо
</AppAlert>

<!-- С заголовком -->
<AppAlert variant="success" title="Успех!">
  Ваш профиль обновлен
</AppAlert>

<!-- С возможностью закрыть -->
<AppAlert 
  variant="destructive" 
  dismissible
  @dismiss="handleDismiss"
>
  Это уведомление можно закрыть
</AppAlert>
```

### PasswordRequirements

```vue
<script setup lang="ts">
import { getPasswordRequirements } from '~/schemas/auth.schema'

const password = ref('')
const requirements = computed(() => getPasswordRequirements(password.value))
</script>

<template>
  <AppInput
    v-model="password"
    type="password"
    label="Пароль"
  />
  
  <PasswordRequirements 
    v-if="password"
    :requirements="requirements"
  />
</template>
```

## 🛣️ Роутинг и Middleware

### Защищенная страница

```vue
<script setup lang="ts">
definePageMeta({
  middleware: 'auth' // Только для авторизованных
})
</script>

<template>
  <div>
    Эта страница доступна только авторизованным пользователям
  </div>
</template>
```

### Гостевая страница

```vue
<script setup lang="ts">
definePageMeta({
  middleware: 'guest' // Только для неавторизованных
})
</script>

<template>
  <div>
    Если вы авторизованы, будет редирект
  </div>
</template>
```

### Кастомный layout

```vue
<script setup lang="ts">
definePageMeta({
  layout: 'auth' // Использовать layouts/auth.vue
})
</script>
```

### Программный роутинг

```vue
<script setup lang="ts">
const router = useRouter()

// Переход на другую страницу
const goToDashboard = () => {
  router.push('/dashboard')
}

// Переход с параметрами
const goToProfile = (userId: number) => {
  router.push({
    path: '/profile',
    query: { id: userId }
  })
}

// Переход назад
const goBack = () => {
  router.back()
}
</script>
```

## 🔧 Валидация

### Создание схемы

```typescript
import { z } from 'zod'

export const contactSchema = z.object({
  name: z.string()
    .min(2, 'Минимум 2 символа')
    .max(50, 'Максимум 50 символов'),
  
  email: z.string()
    .email('Некорректный email'),
  
  phone: z.string()
    .regex(/^\+?\d{10,15}$/, 'Некорректный номер телефона')
    .optional(),
  
  age: z.number()
    .min(18, 'Минимальный возраст 18 лет')
    .max(120, 'Некорректный возраст'),
  
  terms: z.boolean()
    .refine(val => val === true, 'Необходимо принять условия')
})

export type ContactFormData = z.infer<typeof contactSchema>
```

### Проверка паролей

```typescript
const passwordSchema = z.object({
  password: z.string()
    .min(8)
    .regex(/[a-z]/, 'Нужна строчная буква')
    .regex(/[A-Z]/, 'Нужна заглавная буква')
    .regex(/\d/, 'Нужна цифра'),
  
  confirmPassword: z.string()
}).refine(
  data => data.password === data.confirmPassword,
  {
    message: 'Пароли не совпадают',
    path: ['confirmPassword']
  }
)
```

### Асинхронная валидация

```typescript
const emailSchema = z.string()
  .email()
  .refine(
    async (email) => {
      const available = await checkEmailAvailable(email)
      return available
    },
    { message: 'Email уже используется' }
  )
```

## 🎭 Composables

### Создание собственного composable

```typescript
// composables/useCounter.ts
export const useCounter = (initialValue = 0) => {
  const count = ref(initialValue)
  
  const increment = () => {
    count.value++
  }
  
  const decrement = () => {
    count.value--
  }
  
  const reset = () => {
    count.value = initialValue
  }
  
  return {
    count: readonly(count),
    increment,
    decrement,
    reset
  }
}
```

Использование:

```vue
<script setup lang="ts">
const { count, increment, decrement } = useCounter(10)
</script>

<template>
  <div>
    <p>Счетчик: {{ count }}</p>
    <AppButton @click="increment">+</AppButton>
    <AppButton @click="decrement">-</AppButton>
  </div>
</template>
```

### Composable с API запросами

```typescript
// composables/useUsers.ts
export const useUsers = () => {
  const users = ref<User[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)
  
  const fetchUsers = async () => {
    loading.value = true
    error.value = null
    
    try {
      const client = useSanctumClient()
      const data = await client('/api/users')
      users.value = data
    } catch (err) {
      error.value = parseApiError(err).message
    } finally {
      loading.value = false
    }
  }
  
  // Загрузить при создании
  onMounted(() => {
    fetchUsers()
  })
  
  return {
    users: readonly(users),
    loading: readonly(loading),
    error: readonly(error),
    refetch: fetchUsers
  }
}
```

## 🌐 API Запросы

### Использование Sanctum клиента

```typescript
const client = useSanctumClient()

// GET запрос
const users = await client('/api/users')

// POST запрос
const newUser = await client('/api/users', {
  method: 'POST',
  body: {
    name: 'John Doe',
    email: 'john@example.com'
  }
})

// PUT запрос
const updated = await client(`/api/users/${id}`, {
  method: 'PUT',
  body: userData
})

// DELETE запрос
await client(`/api/users/${id}`, {
  method: 'DELETE'
})
```

### Обработка ошибок

```typescript
try {
  const data = await client('/api/endpoint')
} catch (error) {
  const apiError = parseApiError(error)
  
  // Показать ошибку пользователю
  if (apiError.errors) {
    // Ошибки валидации
    Object.entries(apiError.errors).forEach(([field, messages]) => {
      console.error(`${field}: ${messages.join(', ')}`)
    })
  } else {
    // Общая ошибка
    console.error(apiError.message)
  }
}
```

## 💾 Работа с LocalStorage

```typescript
// Сохранение
const savePreferences = (prefs: Preferences) => {
  localStorage.setItem('preferences', JSON.stringify(prefs))
}

// Чтение
const loadPreferences = (): Preferences | null => {
  const data = localStorage.getItem('preferences')
  return data ? JSON.parse(data) : null
}

// В composable
export const usePreferences = () => {
  const preferences = ref<Preferences>(
    loadPreferences() || defaultPreferences
  )
  
  watch(preferences, (newPrefs) => {
    savePreferences(newPrefs)
  }, { deep: true })
  
  return { preferences }
}
```

## 🎨 Стилизация

### Использование Tailwind классов

```vue
<template>
  <div class="max-w-md mx-auto p-6 bg-white rounded-lg shadow-md">
    <h1 class="text-2xl font-bold text-gray-900 mb-4">
      Заголовок
    </h1>
    <p class="text-gray-600">
      Описание
    </p>
  </div>
</template>
```

### Кастомные цвета

```vue
<template>
  <!-- Primary color -->
  <div class="bg-primary text-primary-foreground">
    Primary
  </div>
  
  <!-- Destructive color -->
  <div class="bg-destructive text-destructive-foreground">
    Error
  </div>
  
  <!-- Muted -->
  <div class="text-muted-foreground">
    Secondary text
  </div>
</template>
```

### Responsive дизайн

```vue
<template>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <!-- 1 колонка на mobile, 2 на tablet, 3 на desktop -->
  </div>
</template>
```

## 🔍 Дебаг и разработка

### Vue DevTools

Используйте Vue DevTools для просмотра:
- Состояния компонентов
- Reactive данных
- Events
- Performance

### Console логирование

```typescript
// Development only
if (process.dev) {
  console.log('Debug info:', data)
}
```

### Проверка типов

```bash
# Запуск проверки типов
npm run typecheck
```

## 📚 Полезные паттерны

### Loading состояние

```vue
<script setup lang="ts">
const loading = ref(false)

const loadData = async () => {
  loading.value = true
  try {
    await fetchData()
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div v-if="loading">Загрузка...</div>
  <div v-else>Данные загружены</div>
</template>
```

### Debounce для поиска

```vue
<script setup lang="ts">
import { useDebounceFn } from '@vueuse/core'

const searchQuery = ref('')
const results = ref([])

const search = useDebounceFn(async (query: string) => {
  results.value = await api.search(query)
}, 300) // 300ms задержка

watch(searchQuery, (newQuery) => {
  search(newQuery)
})
</script>
```

### Infinite scroll

```vue
<script setup lang="ts">
import { useInfiniteScroll } from '@vueuse/core'

const items = ref([])
const page = ref(1)

const loadMore = async () => {
  const newItems = await api.getItems(page.value)
  items.value.push(...newItems)
  page.value++
}

const el = ref<HTMLElement>()
useInfiniteScroll(el, loadMore, { distance: 10 })
</script>

<template>
  <div ref="el" class="overflow-auto h-96">
    <div v-for="item in items" :key="item.id">
      {{ item.name }}
    </div>
  </div>
</template>
```

