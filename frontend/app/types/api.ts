export interface ApiError {
  message: string
  errors?: Record<string, string[]>
}

export interface ApiResponse<T = unknown> {
  data?: T
  message?: string
  errors?: Record<string, string[]>
}

export interface ValidationError {
  field: string
  message: string
}

export type ApiResult<T = unknown> = 
  | { success: true; data: T }
  | { success: false; error: string; errors?: Record<string, string[]> }

