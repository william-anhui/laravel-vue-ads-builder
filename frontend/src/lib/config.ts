/**
 * Environment-aware application configuration.
 *
 * Resolution order:
 *  1. Explicit VITE_* env vars always win (set in .env files or CI).
 *  2. Otherwise fall back to per-environment defaults below.
 *
 * The active environment is determined by:
 *   VITE_APP_ENV  >  NODE_ENV  >  'development'
 */

type Environment = 'development' | 'production'

type EnvConfig = {
  API_BASE: string
  API_URL: string
  APP_NAME: string
  APP_DEBUG: boolean
}

/* ---------- per-environment defaults ---------- */

const configs: Record<Environment, EnvConfig> = {
  development: {
    API_BASE: 'https://localhost',
    API_URL: 'https://localhost/api',
    APP_NAME: 'Ad Builder (dev)',
    APP_DEBUG: true,
  },
  production: {
    API_BASE: 'https://example.com',
    API_URL: 'https://example.com/api',
    APP_NAME: 'Ad Builder',
    APP_DEBUG: false,
  },
}

/* ---------- resolve active environment ---------- */

const resolveEnv = (): Environment => {
  const raw =
    (import.meta.env.VITE_APP_ENV as string) ??
    (import.meta.env.MODE as string) ??       // Vite sets MODE from NODE_ENV
    'development'

  if (raw in configs) return raw as Environment
  return 'development'
}

export const APP_ENV: Environment = resolveEnv()

/* ---------- build final config (env vars override defaults) ---------- */

const defaults = configs[APP_ENV]

export const APP_NAME: string =
  (import.meta.env.VITE_APP_NAME as string) ?? defaults.APP_NAME

export const API_BASE: string =
  (import.meta.env.VITE_API_BASE as string) ?? defaults.API_BASE

export const API_URL: string =
  (import.meta.env.VITE_API_URL as string) ?? defaults.API_URL

export const APP_DEBUG: boolean =
  import.meta.env.VITE_APP_DEBUG !== undefined
    ? import.meta.env.VITE_APP_DEBUG === 'true'
    : defaults.APP_DEBUG

/** Grouped export for convenience */
export const config = {
  APP_ENV,
  APP_NAME,
  API_BASE,
  API_URL,
  APP_DEBUG,
} as const
