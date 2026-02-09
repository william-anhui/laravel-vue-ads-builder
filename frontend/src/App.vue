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
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid rgba(15, 23, 42, 0.08);
}

.app-header .page {
  padding: 10px 25px;
}

.nav {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 56px;
  gap: 24px;
}

.nav-left {
  display: flex;
  align-items: center;
  gap: 20px;
}

.brand {
  font-weight: 700;
  font-size: 1.05rem;
  color: #0f172a;
  letter-spacing: -0.02em;
  text-decoration: none;
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 14px;
}

.nav-links a {
  color: #475569;
  font-weight: 600;
  text-decoration: none;
  padding: 6px 10px;
  border-radius: 999px;
  transition: all 0.2s ease;
}

.nav-links a:hover {
  color: #0f172a;
  background: rgba(15, 23, 42, 0.06);
}

.nav-links a.router-link-active,
.nav-links a.router-link-exact-active {
  color: #0f172a;
  background: rgba(15, 23, 42, 0.1);
}

.auth-actions {
  display: flex;
  align-items: center;
  gap: 12px;
}

.user-link {
  color: #0f172a;
  font-weight: 600;
  text-decoration: none;
}

.user-link:hover {
  color: #1d4ed8;
}
</style>
