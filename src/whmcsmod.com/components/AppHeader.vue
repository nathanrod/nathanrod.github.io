<script setup>
import { computed } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { useTheme } from '@/composables/useTheme.js'

const route        = useRoute()
const isHomeActive = computed(() => route.path === '/')

const { isDark, toggleTheme } = useTheme()
</script>

<template>
  <header class="header header--menu-rounded header--dark" id="site-header">
    <div class="header-lines-decoration">
      <span class="bg-secondary-color"></span>
      <span class="bg-blue"></span>
      <span class="bg-blue-light"></span>
      <span class="bg-orange-light"></span>
      <span class="bg-red"></span>
      <span class="bg-green"></span>
      <span class="bg-secondary-color"></span>
    </div>
    <div class="container">
      <a href="#" id="top-bar-js" class="top-bar-link">
        <svg class="utouch-icon utouch-icon-arrow-top"><use xlink:href="#utouch-icon-arrow-top"></use></svg>
      </a>
      <div class="header-content-wrapper">
        <div class="site-logo">
          <RouterLink to="/" class="full-block"></RouterLink>
          <div class="logo-text">
            <div class="logo-title">WHMCS</div>
            <div class="logo-sub-title">modules</div>
          </div>
        </div>
        <nav id="primary-menu" class="primary-menu">
          <a href="javascript:void(0)" id="menu-icon-trigger" class="menu-icon-trigger showhide">
            <span class="mob-menu--title">Menu</span>
            <span id="menu-icon-wrapper" class="menu-icon-wrapper">
              <svg width="1000px" height="1000px">
                <path id="pathD" d="M 300 400 L 700 400 C 900 400 900 750 600 850 A 400 400 0 0 1 200 200 L 800 800"></path>
                <path id="pathE" d="M 300 500 L 700 500"></path>
                <path id="pathF" d="M 700 600 L 300 600 C 100 600 100 200 400 150 A 400 380 0 1 1 200 800 L 800 200"></path>
              </svg>
            </span>
          </a>
          <ul class="primary-menu-menu">
            <li :class="['menu-item-has-children', { 'current-menu-item': isHomeActive }]">
              <RouterLink to="/" active-class="" exact-active-class="">Home</RouterLink>
            </li>
            <li class="">
              <a href="https://cp.whmcsmod.com/clientarea.php">Client area</a>
            </li>
            <li class="">
              <a href="https://cp.whmcsmod.com/submitticket.php">Contact</a>
            </li>
          </ul>
          <button
            class="theme-toggle"
            :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
            :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
            @click="toggleTheme"
          >
            <!-- Sun -->
            <svg v-if="isDark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
            <!-- Moon -->
            <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
          </button>
        </nav>
      </div>
    </div>
  </header>
  <div class="header-spacer"></div>
</template>

