import type { ApiError, ValidationError } from '~/types/api'

export class ApiException extends Error {
  constructor(
    message: string,
    public errors?: Record<string, string[]>,
    public statusCode?: number
  ) {
    super(message)
    this.name = 'ApiException'
  }
}

export const parseApiError = (error: any): ApiError => {
  if (error.response?.data) {
    return {
      message: error.response.data.message || 'Произошла ошибка',
      errors: error.response.data.errors,
    }
  }

  if (error.data) {
    return {
      message: error.data.message || 'Произошла ошибка',
      errors: error.data.errors,
    }
  }

  return {
    message: error.message || 'Произошла неизвестная ошибка',
  }
}

export const flattenValidationErrors = (
  errors: Record<string, string[]> | undefined
): ValidationError[] => {
  if (!errors) return []

  return Object.entries(errors).flatMap(([field, messages]) =>
    messages.map(message => ({ field, message }))
  )
}

export const getFirstValidationError = (
  errors: Record<string, string[]> | undefined,
  field: string
): string | null => {
  if (!errors || !errors[field]) return null
  return errors[field][0] || null
}

