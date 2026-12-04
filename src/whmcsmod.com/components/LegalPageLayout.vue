<script setup>
defineProps({
  title:       { type: String, required: true },
  subtitle:    { type: String, default: '' },
  lastUpdated: { type: String, default: '' },
})
</script>

<template>
  <div class="lpl-page">

    <!-- Hero -->
    <section class="lpl-hero">
      <div class="lpl-hero__bg" aria-hidden="true">
        <span class="lpl-blob lpl-blob--1"></span>
        <span class="lpl-blob lpl-blob--2"></span>
      </div>
      <div class="lpl-container">
        <div class="lpl-hero__inner">
          <span class="lpl-badge">Legal</span>
          <h1 class="lpl-hero__title">{{ title }}</h1>
          <p v-if="subtitle" class="lpl-hero__sub">{{ subtitle }}</p>
        </div>
      </div>
    </section>

    <!-- Content -->
    <section class="lpl-content-section">
      <div class="lpl-container">
        <div class="lpl-card">
          <slot />
          <p v-if="lastUpdated" class="lpl-updated">Last Updated: {{ lastUpdated }}</p>
        </div>
      </div>
    </section>

  </div>
</template>

