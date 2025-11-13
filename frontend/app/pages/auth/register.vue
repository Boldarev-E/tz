<script setup lang="ts">
definePageMeta({
  layout: 'default',
  middleware: 'guest',
})
</script>

<template>
  <div class="flex items-center justify-center min-h-screen">
  <div class="w-full max-w-md mx-auto">
    <h1 class="text-2xl font-bold text-center mb-6">
      Создание аккаунта
    </h1>
    <RegisterForm />
  </div>
  </div>
</template>

