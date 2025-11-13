export interface Review {
  id: number
  author_name: string
  rating: number
  review_text: string
  published_at: string
  yandex_review_hash: string
  created_at: string
  updated_at: string
}

export interface ReviewStats {
  average_rating: number | string | null
  total_reviews_count: number
}

export interface ParserSetting {
  id: number
  yandex_url: string
  organization_name: string | null
  is_active: boolean
  last_parsed_at: string | null
  average_rating: number | string | null
  total_reviews_count: number
  created_at: string
  updated_at: string
}

