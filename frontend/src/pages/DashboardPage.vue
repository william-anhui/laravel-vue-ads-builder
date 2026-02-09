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
      <p v-else-if="isLoading">{{ t('dashboard.loading') }}</p>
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
            <tr v-for="ad in ads" :key="ad.id">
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
.actions-cell {
  display: flex;
  gap: 8px;
  align-items: center;
  flex-wrap: wrap;
}

.preview-overlay {
  position: fixed;
  inset: 0;
  z-index: 900;
  background: rgba(15, 23, 42, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 32px;
}

.preview-modal {
  width: 100%;
  max-width: 800px;
  max-height: 90vh;
  overflow: auto;
  border-radius: 16px;
}
</style>