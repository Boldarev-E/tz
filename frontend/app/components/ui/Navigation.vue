<template>
  <ClientOnly>
    <div v-if="authStore.isAuthenticated.value">
      <div class="nav-title">Отзывы</div>
      <nav class="nav-menu">
        <div class="nav-title__item">
          <NuxtLink
              to="/reviews/list"
              activeClass="nav-title__item--active"
          >
            Отзывы
          </NuxtLink>
        </div>
        <div class="nav-title__item">
          <NuxtLink
              to="/settings/parser"
              activeClass="nav-title__item--active"
          >
            Настройки
          </NuxtLink>
        </div>
      </nav>
    </div>
  </ClientOnly>
</template>

<script setup lang="ts">
const authStore = useAuth()
</script>

<style scoped>
.nav-menu {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.nav-title {
  padding: 15px 15px 15px 50px;
  background: #fff url("~/assets/img/key.svg") no-repeat 10px center;
  border-radius: 12px;
  box-shadow: 0px 2px 1px 0px rgba(0, 0, 0, 0.02);
  margin-bottom: 10px;
}

.nav-title__item a {
  padding: 5px 50px;
  display: block;
}

.nav-title__item--active {
  border-radius: 12px;
  box-shadow: 0px 2px 1px 0px rgba(0, 0, 0, 0.02);
  background: #fff;

}
</style>