export default defineNuxtRouteMiddleware(async () => {
  const { token, loadUser } = useAuth()

  if (!token.value) {
    return navigateTo('/login')
  }

  await loadUser()
})
