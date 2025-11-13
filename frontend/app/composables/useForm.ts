import type { FormState, UseFormOptions } from '~/types/form'
import { z } from 'zod'
import { zodErrorToFieldErrors } from '~/utils/validation'

export function useForm<T extends Record<string, any>>(
  options: UseFormOptions<T> & { schema?: z.ZodSchema<T> }
) {
  const state = reactive<FormState<T>>({
    values: { ...options.initialValues },
    errors: {},
    touched: {},
    dirty: false,
    isValid: true,
    isSubmitting: false,
  })

  const validateField = async (field: keyof T): Promise<void> => {
    if (!options.schema) return

    try {
      // Валидируем всю форму, но обрабатываем только ошибки текущего поля
      await options.schema.parseAsync(state.values)
      // Если валидация прошла успешно, удаляем ошибку для этого поля
      delete state.errors[field]
    } catch (error) {
      if (error instanceof z.ZodError && error.errors && Array.isArray(error.errors)) {
        // Находим ошибки только для текущего поля
        const fieldErrors = error.errors.filter(e => e.path && e.path[0] === field)
        if (fieldErrors.length > 0) {
          state.errors[field] = fieldErrors[0].message
        } else {
          // Если для этого поля нет ошибок, удаляем его из списка ошибок
          delete state.errors[field]
        }
      }
    }

    state.isValid = Object.keys(state.errors).length === 0
  }

  const validateForm = async (): Promise<boolean> => {
    if (!options.schema) return true

    try {
      await options.schema.parseAsync(state.values)
      state.errors = {}
      state.isValid = true
      return true
    } catch (error) {
      if (error instanceof z.ZodError) {
        state.errors = zodErrorToFieldErrors<T>(error)
      }
      state.isValid = false
      return false
    }
  }

  const setFieldValue = (field: keyof T, value: any) => {
    state.values[field] = value
    state.dirty = true
    state.touched[field] = true
    // Валидацию вызываем только если поле уже было touched и есть ошибка
    if (state.errors[field]) {
      validateField(field)
    }
  }

  const setFieldError = (field: keyof T, error: string) => {
    state.errors[field] = error
    state.isValid = false
  }

  const setErrors = (errors: Record<string, string[]>) => {
    Object.entries(errors).forEach(([field, messages]) => {
      state.errors[field as keyof T] = messages[0]
    })
    state.isValid = false
  }

  const reset = () => {
    state.values = { ...options.initialValues }
    state.errors = {}
    state.touched = {}
    state.dirty = false
    state.isValid = true
    state.isSubmitting = false
  }

  const handleSubmit = async () => {
    state.isSubmitting = true

    try {
      const isValid = await validateForm()
      if (!isValid) return

      await options.onSubmit(state.values)
    } catch (error: any) {
      const apiError = parseApiError(error)
      if (apiError.errors) {
        setErrors(apiError.errors)
      }
      throw error
    } finally {
      state.isSubmitting = false
    }
  }

  return {
    values: toRefs(state.values),
    errors: computed(() => state.errors),
    touched: computed(() => state.touched),
    dirty: computed(() => state.dirty),
    isValid: computed(() => state.isValid),
    isSubmitting: computed(() => state.isSubmitting),
    setFieldValue,
    setFieldError,
    setErrors,
    validateField,
    validateForm,
    handleSubmit,
    reset,
  }
}

