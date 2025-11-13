<script setup lang="ts">
import Logo from "~/components/ui/Logo.vue";
import Navigation from "~/components/ui/Navigation.vue";
import Header from "~/components/ui/Header.vue";

const authStore = useAuth()
</script>

<template>
  <div class="min-h-screen bg-background">
    <div class="flex h-screen justify-between">

      <div class="fixed left-0 top-0 bottom-0 w-[280px] sidebar overflow-y-auto z-10 sidebar">
        <Logo/>
        <Navigation />
      </div>

      <div class="ml-[280px] h-screen w-full">
        <Header v-if="authStore.isAuthenticated.value"/>
        <main>
          <slot/>
        </main>
      </div>

    </div>
  </div>
</template>

<style scoped>
.sidebar {
  background: #F6F8FA;
  padding: 16px;
}
</style>

