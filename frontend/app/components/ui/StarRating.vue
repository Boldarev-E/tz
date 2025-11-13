<template>
  <div class="flex">
    <span
        v-for="star in 5"
        :key="star"
        :class="[size, star <= Math.round(Number(rating)) ? 'text-yellow-400' : 'text-gray-300']"
    >
      ★
    </span>
  </div>
</template>

<script setup lang="ts">
interface Props {
  rating: number | string | null | undefined
  size?: string
}

withDefaults(defineProps<Props>(), {
  rating: 0,
  size: 'text-2xl',
})
</script>