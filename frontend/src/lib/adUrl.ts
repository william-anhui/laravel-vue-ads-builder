import { API_BASE } from './config'

/**
 * Returns the public backend URL for viewing an ad.
 * The URL points to the server-rendered ad page at /ads/{code}/view.
 */
export function getAdUrl(code: string): string {
  return `${API_BASE}/ads/${code}/view`
}
