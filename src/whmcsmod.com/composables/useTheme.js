import { ref } from 'vue'

const STORAGE_KEY = 'whmcsmod-theme'
const systemQuery = typeof window !== 'undefined'
  ? window.matchMedia('(prefers-color-scheme: dark)')
  : null

// Reflects the currently effective dark state (system or user override)
const isDark = ref(false)

function applyTheme(dark) {
  document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light')
}

function initTheme() {
  const stored = localStorage.getItem(STORAGE_KEY)
  if (stored) {
    // Honour an explicit user choice
    isDark.value = stored === 'dark'
  } else {
    // No choice stored — follow the system preference
    isDark.value = systemQuery ? systemQuery.matches : false
  }
  applyTheme(isDark.value)

  // Keep in sync with OS-level changes when the user has no explicit choice
  if (systemQuery) {
    systemQuery.addEventListener('change', (e) => {
      if (!localStorage.getItem(STORAGE_KEY)) {
        isDark.value = e.matches
        applyTheme(isDark.value)
      }
    })
  }
}

function toggleTheme() {
  isDark.value = !isDark.value
  applyTheme(isDark.value)
  localStorage.setItem(STORAGE_KEY, isDark.value ? 'dark' : 'light')
}

export function useTheme() {
  return { isDark, toggleTheme, initTheme }
}
