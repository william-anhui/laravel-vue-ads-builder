import JSZip from 'jszip'

/**
 * Trigger a file download in the browser.
 */
export const downloadFile = (filename: string, content: string, type = 'text/plain') => {
  const blob = new Blob([content], { type })
  const url = URL.createObjectURL(blob)
  const anchor = document.createElement('a')
  anchor.href = url
  anchor.download = filename
  anchor.click()
  URL.revokeObjectURL(url)
}

/**
 * Download the ad's index.html file.
 */
export const downloadHtml = (html: string) => {
  downloadFile('index.html', html, 'text/html')
}

/**
 * Download the ad's scripts.js file.
 */
export const downloadScript = (script: string) => {
  downloadFile('scripts.js', script, 'text/javascript')
}

/**
 * Bundle index.html + scripts.js into a zip and download it.
 */
export const downloadZip = async (html: string, script: string) => {
  const zip = new JSZip()
  zip.file('index.html', html)
  zip.file('scripts.js', script)
  const blob = await zip.generateAsync({ type: 'blob' })
  const url = URL.createObjectURL(blob)
  const anchor = document.createElement('a')
  anchor.href = url
  anchor.download = 'ad-assets.zip'
  anchor.click()
  URL.revokeObjectURL(url)
}
