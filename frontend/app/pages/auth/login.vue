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
      Вход в аккаунт
    </h1>
    <LoginForm />
  </div>
  </div>
</template>

