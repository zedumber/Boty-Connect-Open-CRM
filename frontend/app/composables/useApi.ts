export const useApi = () => {
  const config = useRuntimeConfig()
  const baseURL = import.meta.server
    ? config.apiBaseInternal
    : config.public.apiBase

  return $fetch.create({ baseURL })
}
