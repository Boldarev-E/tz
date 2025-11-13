export default defineNuxtRouteMiddleware((to, from) => {
  const { isAuthenticated } = useSanctumAuth()

  if (!isAuthenticated.value) {
    return navigateTo('/auth/login')
  }
})
