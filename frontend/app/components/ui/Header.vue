<script setup lang="ts">
const authStore = useAuth()
const handleLogout = async () => {
  await authStore.logout()
  await navigateTo('/auth/login')
}
</script>

<template>
  <header class="flex justify-end items-center">
    <AppButton
        variant="default"
        size="sm"
        @click="handleLogout"
    >
      <img src="~/assets/img/logout.svg" alt="Logout">
    </AppButton>
  </header>
</template>

<style scoped>
header {
  height: 75px;
  border-bottom: 2px solid rgba(220, 228, 234, 1);
}
</style>