<script setup>
import ProductPageLayout from '@/components/ProductPageLayout.vue'
</script>

<template>
  <ProductPageLayout
    title="Leaseweb Cloud<br>Server Management"
    subtitle="Full lifecycle management of your Leaseweb Cloud servers directly inside WHMCS — including remote console access."
    order-url="https://cp.whmcsmod.com/cart.php?a=add&pid=41"
    :hero-image="'/img/leasewebcloud/1.png'"
    :features="[
  { icon: 'suspend', title: 'Suspend / Unsuspend', desc: 'Instantly suspend or reactivate Cloud servers from the WHMCS admin or client area.' },
  { icon: 'bandwidth', title: 'Bandwidth Stats', desc: 'Monitor real-time and historical bandwidth consumption for each Cloud server.' },
  { icon: 'graph', title: 'Network Graphs', desc: 'Visualise network traffic with detailed graphs updated live inside WHMCS.' },
  { icon: 'dns', title: 'Change RDNS', desc: 'Update reverse DNS entries for Cloud server IP addresses without leaving WHMCS.' },
  { icon: 'reboot', title: 'Reboot', desc: 'Trigger a soft or hard reboot of any Cloud server on demand from the client panel.' },
  { icon: 'rescue', title: 'Rescue Mode', desc: 'Boot the Cloud server into rescue mode for recovery and diagnostics.' },
  { icon: 'reinstall', title: 'Reinstall OS', desc: 'Wipe and reinstall the operating system directly through WHMCS.' },
  { icon: 'ipmi', title: 'IPMI Access', desc: 'Full out-of-band IPMI access for hardware-level control.' },
  { icon: 'console', title: 'Remote Console', desc: 'Access the Cloud server remote console directly from the WHMCS client area.' },
  { icon: 'multilang', title: 'Multilanguage', desc: 'Full support for multiple languages.' },
    ]"
    :screenshots="['/img/leasewebcloud/2.png']"
    cta-title="Ready to automate your Leaseweb Cloud servers?"
    cta-sub="Order today and manage your Cloud fleet from inside WHMCS."
  />
</template>