<template>
  <div class="full-rating">
    <div class="flex align-center justify-between mb-4 full-rating__top">
      <div class="text-[40px]">
        {{ stats.average_rating ? Number(stats.average_rating).toFixed(1) : '—' }}
      </div>
      <div>
        <StarRating :rating="stats.average_rating" size="text-5xl" />
      </div>
    </div>

    <div class="full-rating__bottom">
      <p class="text-lg font-medium opacity-90 mb-2">
        Всего отзывов: {{ stats.total_reviews_count || 0 }}
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import StarRating from "~/components/ui/StarRating.vue";

interface Stats {
  average_rating: number | string | null | undefined
  total_reviews_count: number | null | undefined
}

interface Props {
  stats: Stats
}

defineProps<Props>()
</script>

<style scoped>
.full-rating {
  border: 1px solid #E0E7EC;
  padding: 16px;
  border-radius: 15px;
  box-shadow: 0px 1px 6px 0px rgba(92, 101, 111, 0.3);
  position: sticky;
  top: 10px;
}

.full-rating__top {
  border-bottom: 2px solid rgba(241, 244, 247, 1);
}

.full-rating__bottom {
  padding-bottom: 20px;
}
</style>