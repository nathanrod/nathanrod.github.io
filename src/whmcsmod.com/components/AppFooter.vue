<script setup>
import { RouterLink } from 'vue-router'
const currentYear = new Date().getFullYear()
</script>

<template>
  <footer class="ft-root" id="site-footer">

    <div class="ft-container">
      <div class="ft-grid">

        <!-- Brand -->
        <div class="ft-brand">
          <RouterLink to="/" class="ft-logo">
            <span class="ft-logo__main">WHMCS</span><span class="ft-logo__accent">mod</span>
          </RouterLink>
          <p class="ft-tagline">Premium WHMCS Modules</p>
          <p class="ft-desc">
            Drop-in integrations for dedicated servers, voice servers, cloud storage
            and payment gateways — engineered to WHMCS marketplace standards.
          </p>
          <div class="ft-badges">
            <span class="ft-badge">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
              PHP ZCE Certified
            </span>
            <span class="ft-badge">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              WHMCS Marketplace
            </span>
          </div>
        </div>

        <!-- Quick Links -->
        <div>
          <h4 class="ft-col__title">Navigation</h4>
          <ul class="ft-col__list">
            <li>
              <RouterLink to="/" class="ft-col__link">
                Home
                <svg class="ft-link-arrow" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
              </RouterLink>
            </li>
            <li>
              <RouterLink to="/terms" class="ft-col__link">
                Terms of Service
                <svg class="ft-link-arrow" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
              </RouterLink>
            </li>
            <li>
              <RouterLink to="/privacy" class="ft-col__link">
                Privacy Policy
                <svg class="ft-link-arrow" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
              </RouterLink>
            </li>
          </ul>
        </div>

        <!-- Support -->
        <div>
          <h4 class="ft-col__title">Support</h4>
          <ul class="ft-col__list">
            <li>
              <a href="https://cp.whmcsmod.com/submitticket.php" target="_blank" rel="noopener" class="ft-col__link ft-col__link--ext">
                Open a Ticket
                <svg class="ft-link-arrow" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.22 14.78a.75.75 0 001.06 0l7.22-7.22v5.69a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75h-7.5a.75.75 0 000 1.5h5.69l-7.22 7.22a.75.75 0 000 1.06z" clip-rule="evenodd"/></svg>
              </a>
            </li>
            <li>
              <a href="https://cp.whmcsmod.com" target="_blank" rel="noopener" class="ft-col__link ft-col__link--ext">
                Client Portal
                <svg class="ft-link-arrow" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.22 14.78a.75.75 0 001.06 0l7.22-7.22v5.69a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75h-7.5a.75.75 0 000 1.5h5.69l-7.22 7.22a.75.75 0 000 1.06z" clip-rule="evenodd"/></svg>
              </a>
            </li>
            <li>
              <a href="https://marketplace.whmcs.com/group/whmcsmods" target="_blank" rel="noopener" class="ft-col__link ft-col__link--ext">
                WHMCS Marketplace
                <svg class="ft-link-arrow" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.22 14.78a.75.75 0 001.06 0l7.22-7.22v5.69a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75h-7.5a.75.75 0 000 1.5h5.69l-7.22 7.22a.75.75 0 000 1.06z" clip-rule="evenodd"/></svg>
              </a>
            </li>
          </ul>
        </div>

      </div>
    </div>

    <!-- Sub-footer -->
    <div class="ft-sub">
      <div class="ft-container">
        <div class="ft-sub__inner">
          <p class="ft-sub__copy">
            &copy; {{ currentYear }}
            <RouterLink to="/">WHMCSMod</RouterLink>
            &nbsp;&mdash;&nbsp;All rights reserved.
          </p>
          <div class="ft-sub__links">
            <RouterLink to="/privacy" class="ft-sub__link">Privacy</RouterLink>
            <span class="ft-sub__divider" aria-hidden="true"></span>
            <RouterLink to="/terms" class="ft-sub__link">Terms</RouterLink>
          </div>
        </div>
      </div>
    </div>

  </footer>
</template>
