<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { apiFetch } from '../lib/api'
import { useAuth } from '../lib/auth'
import { downloadZip } from '../lib/download'
import AdPreview from '../components/AdPreview.vue'
import { getAdUrl } from '../lib/adUrl'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

type AdRow = {
  id: number
  code: string
  headline: string
  image_url: string
  html: string
  script: string
  impressions_count: number
  clicks_count: number
  created_at: string
}

const onDownload = async (ad: AdRow) => {
  // If html/script are already loaded from the list endpoint, use them
  if (ad.html && ad.script) {
    await downloadZip(ad.html, ad.script)
    return
  }

  // Otherwise fetch the full ad data
  const full = (await apiFetch(`/api/ads/${ad.code}`)) as AdRow
  await downloadZip(full.html, full.script)
}

const { isAuthenticated, fetchMe } = useAuth()
const ads = ref<AdRow[]>([])
const previewAd = ref<AdRow | null>(null)
const showPreview = ref(false)

const onPreview = async (ad: AdRow) => {
  if (ad.html && ad.script) {
    previewAd.value = ad
    showPreview.value = true
    return
  }
  const full = (await apiFetch(`/api/ads/${ad.code}`)) as AdRow
  // Cache for next time
  ad.html = full.html
  ad.script = full.script
  previewAd.value = ad
  showPreview.value = true
}

const closePreview = () => {
  showPreview.value = false
  previewAd.value = null
}

const copiedCode = ref<string | null>(null)
const copyUrl = async (ad: AdRow) => {
  await navigator.clipboard.writeText(getAdUrl(ad.code))
  copiedCode.value = ad.code
  setTimeout(() => { copiedCode.value = null }, 2000)
}

const error = ref<string | null>(null)
const isLoading = ref(false)

const loadDashboard = async () => {
  error.value = null
  isLoading.value = true

  try {
    const data = (await apiFetch('/dashboard/data')) as AdRow[]
    ads.value = data
  } catch (err) {
    error.value = err instanceof Error ? err.message : t('dashboard.loadError')
  } finally {
    isLoading.value = false
  }
}

onMounted(async () => {
  await fetchMe()
  if (isAuthenticated.value) {
    await loadDashboard()
  }
})
</script>

<template>
  <div class="page">
    <div class="card">
      <h1>{{ t('dashboard.title') }}</h1>

      <p v-if="!isAuthenticated" class="empty-state">
        {{ t('dashboard.loginPrompt') }}
        <RouterLink to="/login">{{ t('dashboard.goToLogin') }}</RouterLink>
      </p>
      <p v-else-if="error" class="error">{{ error }}</p>

      <div v-else class="dashboard-table">
        <table>
          <thead>
            <tr>
              <th>{{ t('dashboard.colId') }}</th>
              <th>{{ t('dashboard.colHeadline') }}</th>
              <th>{{ t('dashboard.colImage') }}</th>
              <th>{{ t('dashboard.colImpressions') }}</th>
              <th>{{ t('dashboard.colClicks') }}</th>
              <th>{{ t('dashboard.colCreated') }}</th>
              <th>{{ t('dashboard.colActions') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="isLoading">
              <td colspan="7" class="dashboard-loading">
                {{ t('dashboard.loading') }}
              </td>
            </tr>
            <tr v-else v-for="ad in ads" :key="ad.id">
              <td>{{ ad.id }}</td>
              <td>{{ ad.headline }}</td>
              <td>
                <img class="image-preview" :src="ad.image_url" :alt="ad.headline" />
              </td>
              <td>{{ ad.impressions_count }}</td>
              <td>{{ ad.clicks_count }}</td>
              <td>{{ new Date(ad.created_at).toLocaleString() }}</td>
              <td>
                <div class="actions-cell">
                  <button class="secondary" @click="onPreview(ad)">{{ t('dashboard.preview') }}</button>
                  <button class="secondary" @click="copyUrl(ad)">{{ copiedCode === ad.code ? t('dashboard.copied') : t('dashboard.copyUrl') }}</button>
                  <button class="secondary" @click="onDownload(ad)">{{ t('dashboard.download') }}</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Preview modal -->
      <Teleport to="body">
        <div v-if="showPreview && previewAd" class="preview-overlay" @click.self="closePreview">
          <div class="preview-modal">
            <AdPreview
              :html="previewAd.html"
              :script="previewAd.script"
              :load-script="false"
              :visible="showPreview"
              @close="closePreview"
            />
          </div>
        </div>
      </Teleport>
    </div>
  </div>
</template>

<style scoped>
.card h1 {
  font-size: 1.5rem;
  font-weight: 800;
  letter-spacing: -0.025em;
  background: linear-gradient(135deg, #0f172a 0%, #4f46e5 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.actions-cell {
  display: flex;
  gap: 6px;
  align-items: center;
  flex-wrap: wrap;
}

.actions-cell .secondary {
  padding: 7px 14px;
  font-size: 13px;
}

.dashboard-loading {
  text-align: center;
  color: #64748b;
  font-weight: 600;
  padding: 28px 16px;
}

.preview-overlay {
  position: fixed;
  inset: 0;
  z-index: 900;
  background: rgba(15, 23, 42, 0.6);
  backdrop-filter: blur(6px);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 32px;
  animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.preview-modal {
  width: 100%;
  max-width: 820px;
  max-height: 90vh;
  overflow: auto;
  border-radius: 20px;
  box-shadow: 0 24px 64px rgba(15, 23, 42, 0.2);
  animation: slideUp 0.25s ease;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(16px) scale(0.98);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}
</style>