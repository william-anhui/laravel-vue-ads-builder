<script setup lang="ts">
import { computed, ref, watch, onBeforeUnmount, onMounted, withDefaults } from 'vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

const props = withDefaults(defineProps<{
  html: string
  script: string
  visible?: boolean
  showClose?: boolean
  loadScript?: boolean
}>(), {
  showClose: true,
  loadScript: true,
})

const emit = defineEmits<{
  (e: 'close'): void
}>()

const isFullscreen = ref(false)
const iframeRef = ref<HTMLIFrameElement | null>(null)
const rootRef = ref<HTMLElement | null>(null)

/** Merge the script into the HTML for srcdoc */
const srcdoc = computed(() => {
  if (!props.html) return ''
  const openTag = '<' + 'script>'
  const closeTag = '</' + 'script>'
  const searchTag = '<' + 'script src="scripts.js"></' + 'script>'
  if (!props.loadScript) {
    return props.html.replace(searchTag, '')
  }
  return props.html.replace(searchTag, openTag + props.script + closeTag)
})

/* ── fullscreen ─────────────────────────────────────────────── */
const toggleFullscreen = () => {
  const root = rootRef.value
  if (!root) return

  if (document.fullscreenElement) {
    document.exitFullscreen()
  } else {
    root.requestFullscreen()
  }
}

const closePreview = () => {
  if (document.fullscreenElement) {
    document.exitFullscreen().catch(() => undefined)
  }
  emit('close')
}

const onFullscreenChange = () => {
  const root = rootRef.value
  isFullscreen.value = !!root && document.fullscreenElement === root
}

watch(
  () => props.visible,
  (v) => {
    if (v) {
      document.addEventListener('fullscreenchange', onFullscreenChange)
    } else {
      document.removeEventListener('fullscreenchange', onFullscreenChange)
      isFullscreen.value = false
    }
  },
  { immediate: true }
)

onMounted(() => {
  document.addEventListener('fullscreenchange', onFullscreenChange)
})

onBeforeUnmount(() => {
  document.removeEventListener('fullscreenchange', onFullscreenChange)
})
</script>

<template>
  <!-- Inline preview (default slot allows wrapping) -->
  <div ref="rootRef" class="ad-preview">
    <!-- Toolbar -->
    <div class="ad-preview__toolbar">
      <span class="ad-preview__title">{{ t('preview.title') }}</span>
      <div class="ad-preview__actions">
        <slot name="actions" />
        <button
          class="ad-preview__btn"
          :title="isFullscreen ? t('preview.exitFullscreen') : t('preview.fullscreen')"
          @click="toggleFullscreen"
        >
          <svg v-if="!isFullscreen" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3"/><path d="M21 8V5a2 2 0 0 0-2-2h-3"/><path d="M3 16v3a2 2 0 0 0 2 2h3"/><path d="M16 21h3a2 2 0 0 0 2-2v-3"/></svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3v3a2 2 0 0 1-2 2H3"/><path d="M21 8h-3a2 2 0 0 1-2-2V3"/><path d="M3 16h3a2 2 0 0 1 2 2v3"/><path d="M16 21v-3a2 2 0 0 1 2-2h3"/></svg>
        </button>
        <button
          v-if="props.showClose"
          class="ad-preview__btn"
          :title="t('preview.close')"
          @click="closePreview"
        >
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
      </div>
    </div>

    <!-- iframe -->
    <div class="ad-preview__frame-wrap">
      <iframe
        ref="iframeRef"
        title="Ad preview"
        :srcdoc="srcdoc"
        sandbox="allow-scripts allow-same-origin"
      />
    </div>
  </div>
</template>

<style scoped>
.ad-preview {
  position: relative;
  border: 1px solid rgba(15, 23, 42, 0.08);
  border-radius: 16px;
  overflow: hidden;
  background: #fff;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
  transition: box-shadow 0.25s ease;
}

.ad-preview:hover {
  box-shadow: 0 8px 24px rgba(15, 23, 42, 0.1);
}

/* ── toolbar ─────────────────────────────────────── */
.ad-preview__toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding: 10px 14px;
  background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
  border-bottom: 1px solid rgba(15, 23, 42, 0.06);
}

.ad-preview__title {
  font-size: 12px;
  font-weight: 700;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.06em;
}

.ad-preview__actions {
  display: flex;
  align-items: center;
  gap: 2px;
}

.ad-preview__btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 32px;
  padding: 0;
  border: none;
  border-radius: 8px;
  background: transparent;
  color: #64748b;
  cursor: pointer;
  transition: all 0.2s ease;
}

.ad-preview__btn:hover {
  background: rgba(79, 70, 229, 0.08);
  color: #4f46e5;
}

/* ── iframe ──────────────────────────────────────── */
.ad-preview__frame-wrap {
  position: relative;
  background: #fafbfc;
}

.ad-preview__frame-wrap iframe {
  display: block;
  width: 100%;
  min-height: 360px;
  border: none;
}

/* ── fullscreen mode ─────────────────────────────── */
.ad-preview:fullscreen {
  width: 100vw;
  height: 100vh;
  border-radius: 0;
  box-shadow: none;
  display: flex;
  flex-direction: column;
}

.ad-preview:fullscreen .ad-preview__frame-wrap {
  flex: 1;
  display: flex;
}

.ad-preview:fullscreen .ad-preview__frame-wrap iframe {
  flex: 1;
  min-height: unset;
}
</style>
