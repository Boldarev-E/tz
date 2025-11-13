import { z } from 'zod'

// Правила валидации пароля
const passwordRules = z
  .string()
  .min(8, 'Пароль должен содержать минимум 8 символов')
  .regex(/[a-z]/, 'Пароль должен содержать хотя бы одну строчную букву')
  .regex(/[A-Z]/, 'Пароль должен содержать хотя бы одну заглавную букву')
  .regex(/\d/, 'Пароль должен содержать хотя бы одну цифру')

export const loginSchema = z.object({
  email: z
    .string()
    .min(1, 'Email обязателен для заполнения')
    .email('Некорректный email адрес'),
  password: z
    .string()
    .min(1, 'Пароль обязателен для заполнения'),
})

export const registerSchema = z
  .object({
    name: z
      .string()
      .min(1, 'Имя обязательно для заполнения')
      .max(255, 'Имя не должно превышать 255 символов'),
    email: z
      .string()
      .min(1, 'Email обязателен для заполнения')
      .email('Некорректный email адрес')
      .max(255, 'Email не должен превышать 255 символов'),
    password: passwordRules,
    password_confirmation: z.string().min(1, 'Подтверждение пароля обязательно'),
  })
  .refine((data) => data.password === data.password_confirmation, {
    message: 'Пароли не совпадают',
    path: ['password_confirmation'],
  })

export type LoginFormData = z.infer<typeof loginSchema>
export type RegisterFormData = z.infer<typeof registerSchema>

// Утилита для получения требований к паролю
export const getPasswordRequirements = (password: string) => {
  return {
    minLength: password.length >= 8,
    hasLowerCase: /[a-z]/.test(password),
    hasUpperCase: /[A-Z]/.test(password),
    hasNumber: /\d/.test(password),
  }
}

export const isPasswordValid = (password: string): boolean => {
  const requirements = getPasswordRequirements(password)
  return Object.values(requirements).every(Boolean)
}

