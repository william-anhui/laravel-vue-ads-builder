import { computed, ref } from 'vue'
import { apiFetch, getToken, setToken } from './api'

export type AuthUser = {
  id: number
  name: string
  email: string
}

const user = ref<AuthUser | null>(null)
const PENDING_AD_CODE_KEY = 'adBuilder.pendingAdCode'
const RESULT_STORAGE_KEY = 'adBuilder.result'

export const useAuth = () => {
  const isAuthenticated = computed(() => Boolean(user.value))

  const setUser = (value: AuthUser | null) => {
    user.value = value
  }

  const linkPendingAdToUser = async () => {
    const pendingAdCode = localStorage.getItem(PENDING_AD_CODE_KEY)
    if (!pendingAdCode) return

    try {
      await apiFetch(`/api/ads/${pendingAdCode}/claim`, { method: 'POST' })
      localStorage.removeItem(PENDING_AD_CODE_KEY)
      localStorage.removeItem(RESULT_STORAGE_KEY)
    } catch {
      // Ignore linking errors; user can retry later.
    }
  }

  /**
   * Called after login/register – stores the JWT and user object.
   */
  const handleAuthResponse = (data: { user: AuthUser; token: string }) => {
    setToken(data.token)
    setUser(data.user)
    linkPendingAdToUser()
  }

  /**
   * Fetch the current user using the stored JWT.
   */
  const fetchMe = async () => {
    if (!getToken()) {
      setUser(null)
      return
    }

    try {
      const data = (await apiFetch('/api/auth/me')) as AuthUser | null
      setUser(data)
      if (data) {
        linkPendingAdToUser()
      }
    } catch {
      // Token is invalid or expired – clear it.
      setToken(null)
      setUser(null)
    }
  }

  const logout = async () => {
    try {
      await apiFetch('/api/auth/logout', { method: 'POST' })
    } catch {
      // Ignore errors – we clear local state regardless.
    }
    setToken(null)
    setUser(null)
  }

  return {
    user,
    isAuthenticated,
    setUser,
    handleAuthResponse,
    fetchMe,
    logout,
  }
}