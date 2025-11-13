<script setup lang="ts">
import StarRating from "~/components/ui/StarRating.vue";
import ReviewsList from "~/components/ui/ReviewsList.vue";
import RatingStats from "~/components/ui/RatingStats.vue";

definePageMeta({
  middleware: 'auth',
  layout: 'default',
})

const {reviews, stats, loading, fetchReviews, fetchStats} = useReviews()

onMounted(async () => {
  await Promise.all([
    fetchReviews(),
    fetchStats(),
  ])
})

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('ru-RU', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}
</script>

<template>
  <ClientOnly>
    <div class="w-full mx-auto px-4 py-8 ">
      <div class="flex items-center justify-between mb-8">
        <h1 class="title-page">Яндекс Карты</h1>
      </div>

      <div class="flex gap-8">

        <div class="w-10/12">

          <div v-if="loading" class="p-12 text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
            <p class="mt-4 text-gray-600">Загрузка отзывов...</p>
          </div>

          <ReviewsList v-else :reviews="reviews" :formatDate="formatDate" />
        </div>

        <div class="w-4/12">
          <RatingStats :stats="stats" />
        </div>
      </div>


    </div>
  </ClientOnly>
</template>

<style scoped>

.title-page {
  color: rgba(54, 55, 64, 1);
  font-size: 12px;
  font-weight: 500;
  line-height: 15px;
  letter-spacing: 0px;
  text-align: left;

  box-sizing: border-box;
  border: 1px solid rgba(220, 228, 234, 1);
  border-radius: 8px;
  background: rgba(255, 255, 255, 1) url("~/assets/img/loc.svg") no-repeat 10px center;

  padding: 5px 5px 5px 30px;
}

</style>
