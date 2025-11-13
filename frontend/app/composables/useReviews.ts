import type { Review, ReviewStats } from '~/types/reviews'

export const useReviews = () => {
  const client = useSanctumClient()
  
  const reviews = ref<Review[]>([])
  const stats = ref<ReviewStats>({
    average_rating: null,
    total_reviews_count: 0
  })
  const loading = ref(false)

  const fetchReviews = async () => {
    loading.value = true
    try {
      const data = await client<Review[]>('/api/reviews')
      reviews.value = data
    } catch (error) {
      console.error('Failed to fetch reviews', error)
    } finally {
      loading.value = false
    }
  }

  const fetchStats = async () => {
    try {
      const data = await client<ReviewStats>('/api/reviews/stats')
      stats.value = data
    } catch (error) {
      console.error('Failed to fetch stats', error)
    }
  }

  return {
    reviews: readonly(reviews),
    stats: readonly(stats),
    loading: readonly(loading),
    fetchReviews,
    fetchStats,
  }
}

