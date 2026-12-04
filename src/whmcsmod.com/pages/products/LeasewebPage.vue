<script setup>
import ProductPageLayout from '@/components/ProductPageLayout.vue'
</script>

<template>
  <ProductPageLayout
    title="Leaseweb Dedicated<br>Server Management"
    subtitle="Manage your Leaseweb dedicated servers directly from WHMCS — bandwidth stats, RDNS, IPMI, reinstall and more."
    order-url="https://cp.whmcsmod.com/cart.php?a=add&pid=10"
    :hero-image="'/img/leaseweb/1.png'"
    :features="[
  { icon: 'suspend', title: 'Suspend / Unsuspend', desc: 'Instantly suspend or reactivate dedicated servers from the WHMCS admin or client area.' },
  { icon: 'bandwidth', title: 'Bandwidth Stats', desc: 'Monitor real-time and historical bandwidth consumption for each dedicated server.' },
  { icon: 'graph', title: 'Network Graphs', desc: 'Visualise network traffic with detailed graphs updated live inside WHMCS.' },
  { icon: 'dns', title: 'Change RDNS', desc: 'Update reverse DNS entries for server IP addresses without leaving WHMCS.' },
  { icon: 'reboot', title: 'Reboot', desc: 'Trigger a soft or hard reboot of the dedicated server on demand.' },
  { icon: 'rescue', title: 'Rescue Mode', desc: 'Boot the server into rescue mode for hardware-level recovery and diagnostics.' },
  { icon: 'reinstall', title: 'Reinstall OS', desc: 'Wipe and reinstall the operating system on any server directly through WHMCS.' },
  { icon: 'ipmi', title: 'IPMI Access', desc: 'Full out-of-band IPMI access for control even when the OS is unresponsive.' },
  { icon: 'multilang', title: 'Multilanguage', desc: 'Full support for multiple languages so clients can manage servers in their own language.' },
  { icon: 'source', title: 'Source Code Encoded', desc: 'Module is provided as encoded source for maximum security and IP protection.' },
    ]"
    :screenshots="['/img/leaseweb/2.png', '/img/leaseweb/3.png']"
    cta-title="Ready to automate your Leaseweb servers?"
    cta-sub="Order today and take full control of your dedicated fleet inside WHMCS."
  />
</template>
