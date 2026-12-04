<script setup>
import ProductPageLayout from '@/components/ProductPageLayout.vue'
</script>

<template>
  <ProductPageLayout
    title="Livedrive Cloud Backup<br>Module for WHMCS"
    subtitle="Automate the creation, billing and management of Livedrive cloud backup accounts directly inside WHMCS."
    order-url="https://cp.whmcsmod.com/cart.php?a=add&pid=2"
    :hero-image="''"
    :features="[
  { icon: 'create', title: 'Automatic Provisioning', desc: 'Livedrive accounts are created, suspended and terminated automatically on order or cancellation.' },
  { icon: 'password', title: 'Change Password', desc: 'Clients can reset their Livedrive account password directly from the WHMCS client area.' },
  { icon: 'whitelabel', title: 'White Label Support', desc: 'Deliver a fully white-labelled cloud backup solution under your own brand.' },
    ]"
    :screenshots="[]"
    cta-title="Start selling Livedrive backup services"
    cta-sub="Automate your Livedrive provisioning with this WHMCS module."
  />
</template>
