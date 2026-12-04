<script setup>
import ProductPageLayout from '@/components/ProductPageLayout.vue'
</script>

<template>
  <ProductPageLayout
    title="MSP360 Backup<br>Module for WHMCS"
    subtitle="Automate the creation, billing and management of MSP360 backup accounts directly inside WHMCS."
    order-url="https://cp.whmcsmod.com/cart.php?a=add&pid=12"
    :hero-image="'/img/cloudberry/1.png'"
    :features="[
  { icon: 'create', title: 'Create / Upgrade', desc: 'Automatically create and upgrade backup accounts when clients order or change plan.' },
  { icon: 'suspend', title: 'Suspend / Unsuspend / Terminate', desc: 'Full lifecycle control — suspend, unsuspend and terminate accounts from WHMCS.' },
  { icon: 'password', title: 'Change Password', desc: 'Clients can reset their MSP360 account password directly from the client area.' },
  { icon: 'usage', title: 'Show Usage Stats', desc: 'Display real-time storage usage statistics to clients inside WHMCS.' },
  { icon: 'whitelabel', title: 'White Label Support', desc: 'Deliver a fully white-labelled backup solution under your own brand.' },
  { icon: 'admin', title: 'WHMCS Admin Management', desc: 'Full management of all MSP360 accounts from the WHMCS admin panel.' },
    ]"
    :screenshots="['/img/cloudberry/2.png']"
    cta-title="Start selling MSP360 backup services"
    cta-sub="Automate your MSP360 provisioning with this WHMCS module."
  />
</template>
