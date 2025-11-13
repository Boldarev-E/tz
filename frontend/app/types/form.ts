export interface FormField {
  value: string
  error: string | null
  touched: boolean
  dirty: boolean
}

export interface FormState<T extends Record<string, any>> {
  values: T
  errors: Partial<Record<keyof T, string>>
  touched: Partial<Record<keyof T, boolean>>
  dirty: boolean
  isValid: boolean
  isSubmitting: boolean
}

export interface UseFormOptions<T extends Record<string, any>> {
  initialValues: T
  validationSchema?: (values: T) => Promise<Partial<Record<keyof T, string>>>
  onSubmit: (values: T) => Promise<void> | void
}

