interface AuthUser {
  id: number
  name: string
  email: string
}

interface AuthResponse {
  data: {
    user: AuthUser
    token: string
  }
}

export const useAuth = () => {
  const user = useState<AuthUser | null>('auth-user', () => null)
  const token = useCookie<string | null>('boty_token', {
    sameSite: 'lax',
    maxAge: 60 * 60 * 24 * 30,
  })
  const api = useApi()

  const login = async (email: string, password: string) => {
    const response = await api<AuthResponse>('/auth/login', {
      method: 'POST',
      body: { email, password },
    })

    token.value = response.data.token
    user.value = response.data.user
  }

  const register = async (
    name: string,
    email: string,
    password: string,
    passwordConfirmation: string,
  ) => {
    const response = await api<AuthResponse>('/auth/register', {
      method: 'POST',
      body: {
        name,
        email,
        password,
        password_confirmation: passwordConfirmation,
      },
    })

    token.value = response.data.token
    user.value = response.data.user
  }

  const loadUser = async () => {
    if (!token.value || user.value) return

    try {
      const response = await api<{ data: AuthUser }>('/auth/me')
      user.value = response.data
    }
    catch {
      token.value = null
      user.value = null
    }
  }

  const logout = async () => {
    try {
      await api('/auth/logout', { method: 'POST' })
    }
    finally {
      token.value = null
      user.value = null
      await navigateTo('/login')
    }
  }

  return { user, token, login, register, loadUser, logout }
}
