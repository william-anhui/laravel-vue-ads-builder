<script setup lang="ts">
import { computed, onMounted, reactive, ref, watch } from 'vue'
import { RouterLink } from 'vue-router'
import { apiFetch } from '../lib/api'
import { downloadHtml, downloadScript, downloadZip } from '../lib/download'
import AdPreview from '../components/AdPreview.vue'
import { getAdUrl } from '../lib/adUrl'
import { useI18n } from 'vue-i18n'
import { useAuth } from '../lib/auth'

const { t } = useI18n()
const { isAuthenticated } = useAuth()

const FORM_STORAGE_KEY = 'adBuilder.form'
const RESULT_STORAGE_KEY = 'adBuilder.result'
const PENDING_AD_CODE_KEY = 'adBuilder.pendingAdCode'

type AdResponse = {
  id: number
  code: string
  html: string
  script: string
  image_url: string
}

const isSubmitting = ref(false)
const error = ref<string | null>(null)
const result = ref<AdResponse | null>(null)
const imagePreview = ref<string | null>(null)
const imageDataUrl = ref<string | null>(null)

const copied = ref(false)
const copyUrl = async () => {
  if (!result.value) return
  await navigator.clipboard.writeText(getAdUrl(result.value.code))
  copied.value = true
  setTimeout(() => { copied.value = false }, 2000)
}

const form = reactive({
  headline: '',
  body: '',
  ctaText: 'Learn more',
  ctaUrl: 'https://example.com',
  image: null as File | null,
})

const escapeHtml = (value: string) =>
  value
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;')

const buildPreviewHtml = (payload: {
  headline: string
  body: string
  ctaText: string
  ctaUrl: string
  imageUrl: string
}) => {
  const headline = escapeHtml(payload.headline)
  const body = escapeHtml(payload.body)
  const ctaText = escapeHtml(payload.ctaText)
  const ctaUrl = escapeHtml(payload.ctaUrl)
  const imageUrl = escapeHtml(payload.imageUrl)

  return `<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>${headline || 'Ad Preview'}</title>
    <style>
      .ad-container {
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        gap: 20px;
        max-width: 820px;
        margin: 0 auto;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e6e9f0;
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        background: #ffffff;
      }
      .ad-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
      }
      .ad-content {
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 12px;
      }
      .ad-content h1 {
        font-size: 26px;
        margin: 0;
        color: #0f172a;
      }
      .ad-content p {
        margin: 0;
        color: #475569;
        line-height: 1.5;
      }
      .ad-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 18px;
        border-radius: 999px;
        background: #2563eb;
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
        width: fit-content;
      }
      @media (max-width: 700px) {
        .ad-container {
          grid-template-columns: 1fr;
        }
      }
    </style>
  </head>
  <body>
    <div class="ad-container" data-ad-code="preview">
      <div class="ad-media">
        <img id="ad-image" src="${imageUrl}" alt="${headline}" />
      </div>
      <div class="ad-content">
        <h1>${headline}</h1>
        <p>${body}</p>
        <a class="ad-cta" href="${ctaUrl || '#'}" target="_blank" rel="noopener noreferrer">
          ${ctaText}
        </a>
      </div>
    </div>
    <${''}script src="scripts.js"></${''}script>
  </body>
</html>`
}

const previewImageUrl = computed(() => imageDataUrl.value || result.value?.image_url || '')
const placeholderSvg = () => {
  const svg = `<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480" viewBox="0 0 640 480">
  <rect width="640" height="480" fill="#f1f5f9" />
  <rect x="48" y="48" width="544" height="384" rx="20" fill="#e2e8f0" />
  <path d="M192 306l72-84 60 70 44-52 84 100H192z" fill="#cbd5f5" />
  <circle cx="250" cy="198" r="28" fill="#cbd5f5" />
  <text x="320" y="260" text-anchor="middle" font-family="'Inter', 'Segoe UI', Arial, sans-serif" font-size="20" fill="#64748b">No image selected</text>
</svg>`
  return `data:image/svg+xml;utf8,${encodeURIComponent(svg)}`
}

const previewHtml = computed(() => {
  const imageUrl = previewImageUrl.value || placeholderSvg()
  return buildPreviewHtml({
    headline: form.headline || t('home.headlinePlaceholder'),
    body: form.body || t('home.bodyPlaceholder'),
    ctaText: form.ctaText || t('home.ctaPlaceholder'),
    ctaUrl: form.ctaUrl || '#',
    imageUrl,
  })
})
const previewScript = computed(() => '')

const saveFormToStorage = () => {
  const payload = {
    headline: form.headline,
    body: form.body,
    ctaText: form.ctaText,
    ctaUrl: form.ctaUrl,
    imageDataUrl: imageDataUrl.value,
  }
  localStorage.setItem(FORM_STORAGE_KEY, JSON.stringify(payload))
}

const saveResultToStorage = (payload: AdResponse) => {
  localStorage.setItem(RESULT_STORAGE_KEY, JSON.stringify(payload))
  localStorage.setItem(PENDING_AD_CODE_KEY, payload.code)
}

const clearResultStorage = () => {
  localStorage.removeItem(RESULT_STORAGE_KEY)
  localStorage.removeItem(PENDING_AD_CODE_KEY)
}

const dataUrlToFile = (dataUrl: string, filename = 'ad-image.png') => {
  const [header, base64] = dataUrl.split(',')
  const mimeMatch = header.match(/data:(.*);base64/)
  const mime = mimeMatch ? mimeMatch[1] : 'image/png'
  const binary = atob(base64)
  const array = new Uint8Array(binary.length)
  for (let i = 0; i < binary.length; i += 1) {
    array[i] = binary.charCodeAt(i)
  }
  return new File([array], filename, { type: mime })
}

const onFileChange = (event: Event) => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0] ?? null
  form.image = file

  if (!file) {
    imagePreview.value = null
    imageDataUrl.value = null
    return
  }

  const reader = new FileReader()
  reader.onload = () => {
    const value = typeof reader.result === 'string' ? reader.result : null
    imagePreview.value = value
    imageDataUrl.value = value
  }
  reader.readAsDataURL(file)
}

const generateAd = async () => {
  error.value = null

  if (!form.image && imageDataUrl.value) {
    form.image = dataUrlToFile(imageDataUrl.value)
  }

  if (!form.image) {
    error.value = t('home.uploadImage')
    return
  }

  isSubmitting.value = true
  try {
    const payload = new FormData()
    payload.append('headline', form.headline.trim())
    payload.append('body', form.body.trim())
    payload.append('cta_text', form.ctaText.trim())
    payload.append('cta_url', form.ctaUrl.trim())
    payload.append('image', form.image)

    const created = (await apiFetch('/api/ads', {
      method: 'POST',
      body: payload,
    })) as AdResponse
    result.value = created
    saveResultToStorage(created)

    if (isAuthenticated.value) {
      try {
        await apiFetch(`/api/ads/${created.code}/claim`, { method: 'POST' })
        clearResultStorage()
      } catch {
        // If linking fails, keep the localStorage record for later retry.
      }
    }
  } catch (err) {
    error.value = err instanceof Error ? err.message : t('common.unexpectedError')
  } finally {
    isSubmitting.value = false
  }
}

const onDownloadHtml = () => {
  if (!result.value) return
  downloadHtml(result.value.html)
}

const onDownloadScript = () => {
  if (!result.value) return
  downloadScript(result.value.script)
}

const onDownloadAll = async () => {
  if (!result.value) return
  await downloadZip(result.value.html, result.value.script)
}

const clearFormData = () => {
  form.headline = ''
  form.body = ''
  form.ctaText = 'Learn more'
  form.ctaUrl = 'https://example.com'
  form.image = null
  imagePreview.value = null
  imageDataUrl.value = null
  localStorage.removeItem(FORM_STORAGE_KEY)
}

onMounted(() => {
  const savedForm = localStorage.getItem(FORM_STORAGE_KEY)
  if (savedForm) {
    try {
      const parsed = JSON.parse(savedForm) as {
        headline?: string
        body?: string
        ctaText?: string
        ctaUrl?: string
        imageDataUrl?: string | null
      }
      form.headline = parsed.headline ?? ''
      form.body = parsed.body ?? ''
      form.ctaText = parsed.ctaText ?? form.ctaText
      form.ctaUrl = parsed.ctaUrl ?? form.ctaUrl
      imageDataUrl.value = parsed.imageDataUrl ?? null
      imagePreview.value = parsed.imageDataUrl ?? null
    } catch {
      // Ignore corrupted localStorage data.
    }
  }

  const savedResult = localStorage.getItem(RESULT_STORAGE_KEY)
  if (savedResult) {
    try {
      result.value = JSON.parse(savedResult) as AdResponse
    } catch {
      // Ignore corrupted localStorage data.
    }
  }
})

watch(
  () => [form.headline, form.body, form.ctaText, form.ctaUrl, imageDataUrl.value],
  saveFormToStorage
)
</script>

<template>
  <div class="page">
    <header class="hero">
      <div>
        <p class="eyebrow">{{ t('home.eyebrow') }}</p>
        <h1>{{ t('home.title') }}</h1>
        <p class="subtitle">
          {{ t('home.subtitle') }}
        </p>
      </div>
    </header>

    <main class="grid">
      <section class="card">
        <h2>{{ t('home.createAd') }}</h2>
        <form class="form" @submit.prevent="generateAd">
          <label>
            {{ t('home.headline') }}
            <input v-model="form.headline" required maxlength="120" :placeholder="t('home.headlinePlaceholder')" />
          </label>
          <label>
            {{ t('home.bodyText') }}
            <textarea v-model="form.body" rows="4" maxlength="1000" :placeholder="t('home.bodyPlaceholder')" />
          </label>
          <label>
            {{ t('home.ctaText') }}
            <input v-model="form.ctaText" maxlength="40" :placeholder="t('home.ctaPlaceholder')" />
          </label>
          <label>
            {{ t('home.ctaUrl') }}
            <input v-model="form.ctaUrl" type="url" placeholder="https://example.com" />
          </label>
          <label>
            {{ t('home.image') }}
            <input type="file" accept="image/*" @change="onFileChange" required />
          </label>
          <div v-if="imagePreview" class="preview-image">
            <img :src="imagePreview" alt="Selected image" />
          </div>

          <div class="actions form-actions">
            <button class="secondary" type="button" @click="clearFormData">
              {{ t('home.clearData') }}
            </button>
            <button class="primary" type="submit" :disabled="isSubmitting">
              {{ isSubmitting ? t('home.generating') : t('home.generateAd') }}
            </button>
          </div>
          <p v-if="error" class="error">{{ error }}</p>
        </form>
      </section>

      <section class="card">
        <h2>{{ t('home.previewDownloads') }}</h2>
        <div class="results">
          <AdPreview
            v-if="previewHtml"
            :html="previewHtml"
            :script="previewScript"
            :showClose="false"
          />
          <div v-else class="empty-state">
            {{ t('home.emptyState') }}
          </div>
          <div v-if="result" class="note">
            <span v-if="!isAuthenticated">
              {{ t('home.trackPrompt') }}
              <RouterLink to="/login">{{ t('nav.login') }}</RouterLink>
              {{ t('home.or') }}
              <RouterLink to="/register">{{ t('nav.register') }}</RouterLink>
            </span>
          </div>
          <div v-if="result" class="actions">
            <button class="secondary" @click="copyUrl">{{ copied ? t('home.copied') : t('home.copyUrl') }}</button>
            <button class="secondary" @click="onDownloadHtml">{{ t('home.downloadHtml') }}</button>
            <button class="secondary" @click="onDownloadScript">{{ t('home.downloadScript') }}</button>
            <button class="primary" @click="onDownloadAll">{{ t('home.downloadBoth') }}</button>
          </div>
          <div v-if="result" class="code">
            <h3>index.html</h3>
            <textarea readonly :value="result.html"></textarea>
            <h3>scripts.js</h3>
            <textarea readonly :value="result.script"></textarea>
          </div>
        </div>
      </section>
    </main>
  </div>
</template>