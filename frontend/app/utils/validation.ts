import { z } from 'zod'

/**
 * Валидирует значение по схеме Zod
 */
export async function validateField<T>(
  schema: z.ZodSchema<T>,
  value: T
): Promise<{ success: true } | { success: false; error: string }> {
  try {
    await schema.parseAsync(value)
    return { success: true }
  } catch (error) {
    if (error instanceof z.ZodError) {
      return {
        success: false,
        error: error.errors[0]?.message || 'Ошибка валидации',
      }
    }
    return { success: false, error: 'Неизвестная ошибка валидации' }
  }
}

/**
 * Преобразует ошибки Zod в объект с ключами полей
 */
export function zodErrorToFieldErrors<T extends Record<string, any>>(
  error: z.ZodError
): Partial<Record<keyof T, string>> {
  const fieldErrors: Partial<Record<keyof T, string>> = {}
  
  error.errors.forEach((err) => {
    const field = err.path[0] as keyof T
    if (field && !fieldErrors[field]) {
      fieldErrors[field] = err.message
    }
  })
  
  return fieldErrors
}

/**
 * Проверяет, является ли строка валидным email
 */
export function isValidEmail(email: string): boolean {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  return emailRegex.test(email)
}

/**
 * Проверяет надежность пароля
 */
export interface PasswordStrength {
  score: number // 0-4
  feedback: string[]
}

export function checkPasswordStrength(password: string): PasswordStrength {
  const feedback: string[] = []
  let score = 0

  // Длина
  if (password.length >= 8) score++
  if (password.length >= 12) score++
  if (password.length < 8) {
    feedback.push('Пароль слишком короткий')
  }

  // Содержит строчные буквы
  if (/[a-z]/.test(password)) {
    score++
  } else {
    feedback.push('Добавьте строчные буквы')
  }

  // Содержит заглавные буквы
  if (/[A-Z]/.test(password)) {
    score++
  } else {
    feedback.push('Добавьте заглавные буквы')
  }

  // Содержит цифры
  if (/\d/.test(password)) {
    score++
  } else {
    feedback.push('Добавьте цифры')
  }

  // Содержит специальные символы (бонус)
  if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) {
    score++
  }

  // Нормализуем score до 0-4
  score = Math.min(score, 4)

  return { score, feedback }
}

