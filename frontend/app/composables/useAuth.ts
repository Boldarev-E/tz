import type { User, LoginCredentials, RegisterCredentials } from '~/types/auth'
import type { ApiResult } from '~/types/api'

export const useAuth = () => {
  // State
  const { user, login: sanctumLogin, logout: sanctumLogout, refreshIdentity } = useSanctumAuth<User>()
  const loading = ref(false)
  const error = ref<string | null>(null)

  // Getters
  const isAuthenticated = computed(() => !!user.value)
  const currentUser = computed(() => user.value)

  // Actions
  const login = async (credentials: LoginCredentials): Promise<ApiResult<User>> => {
    loading.value = true
    error.value = null

    try {
      await sanctumLogin(credentials)
      await refreshIdentity()
      
      if (!user.value) {
        throw new Error('Не удалось получить данные пользователя')
      }

      return { success: true, data: user.value }
    } catch (err: any) {
      const apiError = parseApiError(err)
      error.value = apiError.message
      
      return {
        success: false,
        error: apiError.message,
        errors: apiError.errors,
      }
    } finally {
      loading.value = false
    }
  }

  const register = async (credentials: RegisterCredentials): Promise<ApiResult<User>> => {
    loading.value = true
    error.value = null

    try {
      const client = useSanctumClient()
      
      await client('/api/auth/register', {
        method: 'POST',
        body: credentials,
      })

      // Автоматический вход после регистрации
      return await login({
        email: credentials.email,
        password: credentials.password,
      })
    } catch (err: any) {
      const apiError = parseApiError(err)
      error.value = apiError.message
      
      return {
        success: false,
        error: apiError.message,
        errors: apiError.errors,
      }
    } finally {
      loading.value = false
    }
  }

  const logout = async (): Promise<void> => {
    loading.value = true
    error.value = null

    try {
      await sanctumLogout()
    } catch (err: any) {
      const apiError = parseApiError(err)
      error.value = apiError.message
      console.error('Logout error:', apiError)
    } finally {
      loading.value = false
    }
  }

  const clearError = () => {
    error.value = null
  }

  return {
    // State
    user: currentUser,
    loading: readonly(loading),
    error: readonly(error),
    
    // Getters
    isAuthenticated,
    
    // Actions
    login,
    register,
    logout,
    clearError,
    refreshIdentity,
  }
}
