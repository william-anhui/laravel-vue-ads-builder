import { API_URL } from './config'

export const getToken = (): string | null => localStorage.getItem('token')
export const setToken = (token: string | null): void => {
  if (token) {
    localStorage.setItem('token', token)
  } else {
    localStorage.removeItem('token')
  }
}

export const apiFetch = async (input: string, init: RequestInit = {}) => {
  const url = input.startsWith('/api')
    ? `${API_URL}${input.slice(4)}`   // strip leading /api, API_URL already ends with /api
    : `${API_URL}${input}`

  const token = getToken()

  const response = await fetch(url, {
    ...init,
    headers: {
      Accept: 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...(init.headers ?? {}),
    },
  })

  if (response.status === 204) return null

  const contentType = response.headers.get('content-type') ?? ''
  const isJson = contentType.includes('application/json')
  const payload = isJson ? await response.json() : null

  if (!response.ok) {
    const message = payload?.message ?? (await response.text()) ?? 'Request failed'
    throw new Error(message)
  }

  if (payload && typeof payload === 'object' && 'success' in payload) {
    if (!payload.success) {
      throw new Error(payload.message || 'Request failed')
    }
    return payload.data ?? null
  }

  return payload
}