<template>
  <div v-if="reviews.length === 0" class="text-center py-12">
    <p class="text-gray-500">Отзывы не найдены</p>
  </div>
  <div v-else class="divide-y divide-gray-200">
    <div
        v-for="review in reviews"
        :key="review.id"
        class="p-3 hover:bg-gray-50 transition-colors reviews-item"
    >

      <div class="reviews-item__wrap">

        <div class="flex items-start justify-between mb-2">
          <div class="flex items-center">
            <div>
              <p class="reviews-item__date">{{ formatDate(review.published_at) }}</p>
              <p class="reviews-item__name">{{ review.author_name }}</p>
            </div>
          </div>

          <StarRating :rating="review.rating" />
        </div>

        <div class="reviews-item__text">{{ review.review_text }}</div>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import StarRating from "~/components/ui/StarRating.vue";

interface Review {
  id: number | string
  author_name: string
  rating: number | string
  review_text: string
  published_at: string
}

interface Props {
  reviews: Review[]
  formatDate: (date: string) => string
}

defineProps<Props>()
</script>

<style scoped>
.reviews-item {
  border: 1px solid rgba(224, 231, 236, 1);
  border-radius: 12px;
  box-shadow: 0px 3px 6px 0px rgba(92, 101, 111, 0.3);
  margin-bottom: 20px;
}

.reviews-item__date {
  color: rgba(54, 55, 64, 1);
  font-size: 12px;
  font-weight: 700;
  line-height: 15px;
  letter-spacing: 0px;
  text-align: left;
  margin-bottom: 15px;
  background: url("~/assets/img/loc.svg") no-repeat right center;
  padding-right: 20px;
}

.reviews-item__name {
  color: rgba(54, 55, 64, 1);
  font-size: 12px;
  font-weight: 700;
  line-height: 15px;
  letter-spacing: 0px;
  text-align: left;
}

.reviews-item__text {
  color: rgba(0, 0, 0, 1);
  font-size: 14px;
  font-weight: 400;
  line-height: 15px;
  letter-spacing: 0px;
  text-align: left;
}

.reviews-item__wrap {
  border-radius: 12px;
  box-shadow: 0px 2px 1px 0px rgba(0, 0, 0, 0.02);
  background: rgba(246, 248, 250, 1);
  padding: 5px;
}

.reviews-item:last-child {
  margin-bottom: 0;
}
</style>