<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { apiFetch } from '../lib/api'
import { useAuth } from '../lib/auth'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()
const router = useRouter()
const { handleAuthResponse } = useAuth()
const error = ref<string | null>(null)
const isSubmitting = ref(false)

const form = reactive({
  email: '',
  password: '',
})

const login = async () => {
  error.value = null
  isSubmitting.value = true

  try {
    const data = (await apiFetch('/api/auth/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(form),
    })) as { user: { id: number; name: string; email: string }; token: string }

    handleAuthResponse(data)
    await router.push({ name: 'dashboard' })
  } catch (err) {
    error.value = err instanceof Error ? err.message : t('auth.loginFailed')
  } finally {
    isSubmitting.value = false
  }
}
</script>

<template>
  <div class="page auth-page">
    <div class="card auth-card">
      <h1>{{ t('auth.loginTitle') }}</h1>
      <form class="form" @submit.prevent="login">
        <label>
          {{ t('auth.email') }}
          <input v-model="form.email" type="email" required />
        </label>
        <label>
          {{ t('auth.password') }}
          <input v-model="form.password" type="password" required />
        </label>
        <button class="primary" type="submit" :disabled="isSubmitting">
          {{ isSubmitting ? t('auth.signingIn') : t('auth.signIn') }}
        </button>
        <p v-if="error" class="error">{{ error }}</p>
      </form>
    </div>
  </div>
</template>