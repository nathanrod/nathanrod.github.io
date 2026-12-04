<script setup>
import ProductPageLayout from '@/components/ProductPageLayout.vue'
</script>

<template>
  <ProductPageLayout
    title="Teamspeak 3<br>Server Module"
    subtitle="Automate provisioning, management and billing of Teamspeak 3 servers directly from your WHMCS client area."
    order-url="https://cp.whmcsmod.com/cart.php?a=add&pid=13"
    :hero-image="'/img/teamspeak/1.png'"
    :features="[
  { icon: 'provision', title: 'Auto Provisioning', desc: 'Teamspeak 3 servers are created automatically on order without manual intervention.' },
  { icon: 'suspend', title: 'Suspend / Unsuspend / Terminate', desc: 'Full lifecycle control — suspend, unsuspend and terminate instances from WHMCS.' },
  { icon: 'reinstall', title: 'Reinstall', desc: 'Allow clients to reinstall their Teamspeak server with a single click.' },
  { icon: 'settings', title: 'Edit Settings', desc: 'Clients can modify server settings such as slots, name and welcome message.' },
  { icon: 'token', title: 'Admin Tokens', desc: 'Generate and manage admin privilege tokens directly from the client area.' },
  { icon: 'snapshot', title: 'Snapshots', desc: 'Create and restore Teamspeak server snapshots for easy backups.' },
  { icon: 'multiserver', title: 'Multiple Servers per Account', desc: 'Allow a single WHMCS account to host and manage multiple Teamspeak instances.' },
  { icon: 'html', title: 'HTML Viewer', desc: 'Built-in HTML server viewer so clients can see who is connected at a glance.' },
  { icon: 'tsdns', title: 'TSDNS Support', desc: 'Full support for TSDNS so clients can use friendly domain names.' },
  { icon: 'cloudflare', title: 'Cloudflare DNS', desc: 'Integrated Cloudflare DNS management for TSDNS entries.' },
    ]"
    :screenshots="['/img/teamspeak/2.png', '/img/teamspeak/3.png']"
    cta-title="Start selling Teamspeak 3 servers today"
    cta-sub="Automate your entire Teamspeak provisioning workflow with this WHMCS module."
  />
</template>
