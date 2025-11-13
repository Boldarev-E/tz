export default defineNuxtPlugin({
  name: 'sanctum-init',
  enforce: 'pre',
  async setup() {
    const { refreshIdentity } = useSanctumAuth()
    
    // Восстанавливаем пользователя при инициализации только на клиенте
    try {
      await refreshIdentity()
    } catch {
      // Игнорируем ошибку если пользователь не авторизован
    }
  },
})

