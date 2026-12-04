<script setup>
import ProductPageLayout from '@/components/ProductPageLayout.vue'
</script>

<template>
  <ProductPageLayout
    title="Leaseweb VPS<br>Server Management"
    subtitle="Full lifecycle management of your Leaseweb VPS servers directly inside WHMCS — including remote console access."
    order-url="https://cp.whmcsmod.com/cart.php?a=add&pid=41"
    :hero-image="'/img/leasewebvps/1.png'"
    :features="[
  { icon: 'suspend', title: 'Suspend / Unsuspend', desc: 'Instantly suspend or reactivate VPS servers from the WHMCS admin or client area.' },
  { icon: 'bandwidth', title: 'Bandwidth Stats', desc: 'Monitor real-time and historical bandwidth consumption for each VPS.' },
  { icon: 'graph', title: 'Network Graphs', desc: 'Visualise network traffic with detailed graphs updated live inside WHMCS.' },
  { icon: 'dns', title: 'Change RDNS', desc: 'Update reverse DNS entries for VPS IP addresses without leaving WHMCS.' },
  { icon: 'reboot', title: 'Reboot', desc: 'Trigger a soft or hard reboot of any VPS on demand from the client panel.' },
  { icon: 'rescue', title: 'Rescue Mode', desc: 'Boot the VPS into rescue mode for recovery and diagnostics.' },
  { icon: 'reinstall', title: 'Reinstall OS', desc: 'Wipe and reinstall the operating system directly through WHMCS.' },
  { icon: 'ipmi', title: 'IPMI Access', desc: 'Full out-of-band IPMI access for hardware-level control.' },
  { icon: 'console', title: 'Remote Console', desc: 'Access the VPS remote console directly from the WHMCS client area.' },
  { icon: 'multilang', title: 'Multilanguage', desc: 'Full support for multiple languages.' },
    ]"
    :screenshots="['/img/leasewebvps/2.png']"
    cta-title="Ready to automate your Leaseweb VPS servers?"
    cta-sub="Order today and manage your VPS fleet from inside WHMCS."
  />
</template>
