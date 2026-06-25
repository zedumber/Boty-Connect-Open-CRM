export const useApi = () => {
  const config = useRuntimeConfig()
  const token = useCookie<string | null>('boty_token')
  const baseURL = import.meta.server
    ? config.apiBaseInternal
    : config.public.apiBase

  return $fetch.create({
    baseURL,
    onRequest({ options }) {
      if (token.value) {
        const headers = new Headers(options.headers)
        headers.set('Authorization', `Bearer ${token.value}`)
        headers.set('Accept', 'application/json')
        options.headers = headers
      }
    },
  })
}
