<script setup lang="ts">
definePageMeta({
  layout: 'default',
  middleware: 'auth',
})

const { isAuthenticated } = useSanctumAuth()
</script>

<template>
<!--  <div class="max-w-4xl mx-auto">-->
<!--    <div class="text-center py-20">-->
<!--      <h1 class="text-5xl font-bold text-foreground mb-4">-->
<!--        Добро пожаловать!-->
<!--      </h1>-->
<!--      <p class="text-xl text-muted-foreground mb-8">-->
<!--        Современное приложение с аутентификацией-->
<!--      </p>-->

<!--      <div v-if="!isAuthenticated" class="flex gap-4 justify-center">-->
<!--        <NuxtLink to="/auth/login">-->
<!--          <AppButton variant="outline" size="lg">-->
<!--            Войти-->
<!--          </AppButton>-->
<!--        </NuxtLink>-->
<!--        <NuxtLink to="/auth/register">-->
<!--          <AppButton variant="primary" size="lg">-->
<!--            Начать-->
<!--          </AppButton>-->
<!--        </NuxtLink>-->
<!--      </div>-->

<!--      <div v-else>-->
<!--        <NuxtLink to="/dashboard">-->
<!--          <AppButton variant="primary" size="lg">-->
<!--            Перейти в Dashboard-->
<!--          </AppButton>-->
<!--        </NuxtLink>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
</template>
