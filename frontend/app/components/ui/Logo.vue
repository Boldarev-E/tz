<script setup lang="ts">

</script>

<template>
  <div class="logo">
    <img src="~/assets/img/logo.svg" alt="Logo">
    <span class="acc-name">Название аккаунта </span>
  </div>
</template>

<style scoped>
.logo {
  margin-bottom: 20px;
  padding: 20px;
}

.logo img {
  width: 160px;
  display: block;
  object-fit: contain;
  margin-bottom: 15px;
}

.acc-name {
  color: rgba(108, 117, 125, 1);
  font-size: 16px;
  font-weight: 700;
  line-height: 20px;
  letter-spacing: 0.2px;
  text-align: left;
}
</style>