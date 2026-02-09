<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterLink, RouterView } from 'vue-router'
import { useAuth } from './lib/auth'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()
const { user, isAuthenticated, logout, fetchMe } = useAuth()

onMounted(() => {
  fetchMe()
})
</script>

<template>
  <div class="app-shell">
    <header class="app-header">
      <div class="page">
        <div class="nav">
          <div class="nav-left">
            <RouterLink class="brand" to="/">Ad Studio</RouterLink>
            <nav class="nav-links">
              <RouterLink to="/">{{ t('nav.ad_builder') }}</RouterLink>
              <RouterLink to="/dashboard">{{ t('nav.dashboard') }}</RouterLink>
            </nav>
          </div>
          <div class="auth-actions">
            <template v-if="isAuthenticated">
              <RouterLink to="/profile" class="user-link">{{ user?.name }}</RouterLink>
              <button class="secondary" @click="logout">{{ t('nav.logout') }}</button>
            </template>
            <template v-else>
              <RouterLink class="secondary" to="/login">{{ t('nav.login') }}</RouterLink>
              <RouterLink class="primary" to="/register">{{ t('nav.register') }}</RouterLink>
            </template>
          </div>
        </div>
      </div>
    </header>
    <RouterView />
  </div>
 </template>

<style scoped>
.app-header {
  position: sticky;
  top: 0;
  z-index: 50;
  background: rgba(255, 255, 255, 0.82);
  backdrop-filter: blur(20px) saturate(180%);
  border-bottom: 1px solid rgba(15, 23, 42, 0.06);
  box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}

.app-header .page {
  padding: 0 28px;
}

.nav {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 60px;
  gap: 24px;
}

.nav-left {
  display: flex;
  align-items: center;
  gap: 24px;
}

.brand {
  font-weight: 800;
  font-size: 1.15rem;
  letter-spacing: -0.03em;
  text-decoration: none;
  background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 4px;
}

.nav-links a {
  color: #64748b;
  font-weight: 600;
  font-size: 14px;
  text-decoration: none;
  padding: 7px 14px;
  border-radius: 999px;
  transition: all 0.2s ease;
  position: relative;
}

.nav-links a:hover {
  color: #0f172a;
  background: rgba(79, 70, 229, 0.06);
}

.nav-links a.router-link-active,
.nav-links a.router-link-exact-active {
  color: #4f46e5;
  background: rgba(79, 70, 229, 0.08);
  font-weight: 700;
}

.auth-actions {
  display: flex;
  align-items: center;
  gap: 10px;
}

.user-link {
  color: #0f172a;
  font-weight: 600;
  font-size: 14px;
  text-decoration: none;
  padding: 6px 12px;
  border-radius: 999px;
  transition: all 0.2s ease;
}

.user-link:hover {
  color: #4f46e5;
  background: rgba(79, 70, 229, 0.06);
}
</style>
