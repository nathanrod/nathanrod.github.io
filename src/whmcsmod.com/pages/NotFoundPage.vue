<script setup>
import { useSeo } from '@/composables/useSeo.js'

useSeo({
  title:       'Page Not Found',
  description: 'The page you requested could not be found.',
  path:        '/404',
  noindex:     true
})
</script>

<template>
    <div class="content-wrapper">
      <section class="medium-padding100">
        <div class="container">
          <div class="row">
            <div class="col-lg-12" style="text-align:center; padding: 100px 0;">
              <h1 style="font-size:120px; margin-bottom:0;">404</h1>
              <h2>Page Not Found</h2>
              <p style="margin-bottom:30px;">The page you are looking for does not exist.</p>
              <RouterLink to="/" class="btn btn--green btn--with-shadow">
                <span class="title">Go Home</span>
              </RouterLink>
            </div>
          </div>
        </div>
      </section>
    </div>
</template>
