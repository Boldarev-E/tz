<script setup lang="ts">
definePageMeta({
  middleware: 'auth',
  layout: 'default',
})

const authStore = useAuth()
const user = computed(() => authStore.user.value)

const formatDate = (date: string | null) => {
  if (!date) return 'Не проверена'
  return new Date(date).toLocaleDateString('ru-RU', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}
</script>

<template>
  <div class="p-8">
    <h1 class="text-3xl font-bold mb-8">Дашборд</h1>

    <div v-if="user" class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Основная информация пользователя -->
      <div class="card p-6">
        <h2 class="text-xl font-semibold mb-4">Информация профиля</h2>
        <div class="space-y-4">
          <div>
            <p class="text-sm text-gray-500 mb-1">Имя</p>
            <p class="text-lg font-medium">{{ user.name }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500 mb-1">Email</p>
            <p class="text-lg font-medium">{{ user.email }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500 mb-1">Email подтвержден</p>
            <p class="text-lg font-medium">
              {{ user.email_verified_at ? '✓ Да' : '✗ Нет' }}
            </p>
          </div>
        </div>
      </div>

      <!-- Даты -->
      <div class="card p-6">
        <h2 class="text-xl font-semibold mb-4">История аккаунта</h2>
        <div class="space-y-4">
          <div>
            <p class="text-sm text-gray-500 mb-1">Дата создания</p>
            <p class="text-lg font-medium">{{ formatDate(user.created_at) }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500 mb-1">Последнее обновление</p>
            <p class="text-lg font-medium">{{ formatDate(user.updated_at) }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500 mb-1">Email проверена</p>
            <p class="text-lg font-medium">{{ formatDate(user.email_verified_at) }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>