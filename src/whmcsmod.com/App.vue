<script setup>
import { onMounted } from 'vue'
import { RouterView } from 'vue-router'
import DefaultLayout from '@/layouts/DefaultLayout.vue'
import { useTheme } from '@/composables/useTheme.js'

const { initTheme } = useTheme()

function loadScript(src) {
  return new Promise((resolve, reject) => {
    if (document.querySelector(`script[src="${src}"]`)) {
      resolve()
      return
    }
    const s = document.createElement('script')
    s.src = src
    s.onload = resolve
    s.onerror = reject
    document.body.appendChild(s)
  })
}

async function loadScripts() {
  await loadScript('/js/jquery-3.2.0.min.js')
  await loadScript('/js/jquery.ihavecookies.min.js')
  await loadScript('/js/crum-mega-menu.js')
  await loadScript('/js/swiper.jquery.min.js')
  await loadScript('/js/theme-plugins.js')
  await loadScript('/js/velocity.min.js')
  await loadScript('/js/main.js')
  await loadScript('/js/form-actions.js')
}

onMounted(() => {
  initTheme()
  loadScripts()
})
</script>

<template>
  <DefaultLayout>
    <RouterView />
  </DefaultLayout>
</template>
