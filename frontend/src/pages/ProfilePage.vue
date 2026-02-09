<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import { apiFetch } from '../lib/api'
import { useAuth } from '../lib/auth'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()
const { user, isAuthenticated, fetchMe, setUser } = useAuth()
const isSubmitting = ref(false)
const error = ref<string | null>(null)
const success = ref<string | null>(null)

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const loadProfile = async () => {
  await fetchMe()
  if (user.value) {
    form.name = user.value.name
    form.email = user.value.email
  }
}

const saveProfile = async () => {
  error.value = null
  success.value = null
  isSubmitting.value = true

  try {
    const payload: Record<string, string> = {
      name: form.name.trim(),
      email: form.email.trim(),
    }

    if (form.password.trim()) {
      payload.password = form.password
      payload.password_confirmation = form.password_confirmation
    }

    const data = (await apiFetch('/api/auth/profile', {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    })) as { id: number; name: string; email: string }

    setUser(data)
    success.value = t('profile.updateSuccess')
    form.password = ''
    form.password_confirmation = ''
  } catch (err) {
    error.value = err instanceof Error ? err.message : t('profile.updateFailed')
  } finally {
    isSubmitting.value = false
  }
}

onMounted(loadProfile)
</script>

<template>
  <div class="page auth-page">
    <div class="card auth-card">
      <h1>{{ t('profile.title') }}</h1>

      <p v-if="!isAuthenticated" class="empty-state">
        {{ t('profile.loginPrompt') }}
      </p>

      <form v-else class="form" @submit.prevent="saveProfile">
        <label>
          {{ t('profile.name') }}
          <input v-model="form.name" required maxlength="120" />
        </label>
        <label>
          {{ t('profile.email') }}
          <input v-model="form.email" type="email" required />
        </label>

        <div class="divider">{{ t('profile.changePassword') }}</div>

        <label>
          {{ t('profile.newPassword') }}
          <input v-model="form.password" type="password" minlength="8" />
        </label>
        <label>
          {{ t('profile.confirmNewPassword') }}
          <input v-model="form.password_confirmation" type="password" minlength="8" />
        </label>

        <button class="primary" type="submit" :disabled="isSubmitting">
          {{ isSubmitting ? t('profile.saving') : t('profile.save') }}
        </button>

        <p v-if="error" class="error">{{ error }}</p>
        <p v-if="success" class="success">{{ success }}</p>
      </form>
    </div>
  </div>
</template>
