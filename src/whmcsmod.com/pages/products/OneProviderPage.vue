<script setup>
import ProductPageLayout from '@/components/ProductPageLayout.vue'
</script>

<template>
  <ProductPageLayout
    title="Oneprovider Dedicated<br>Server Management"
    subtitle="Full lifecycle control of your Oneprovider dedicated servers — suspend, reboot, rescue, reinstall and more, all from WHMCS."
    order-url="https://cp.whmcsmod.com/cart.php?a=add&pid=31"
    :hero-image="'/img/oneprovider/1.png'"
    :features="[
  { icon: 'suspend', title: 'Suspend / Unsuspend', desc: 'Instantly suspend or reactivate dedicated servers from the WHMCS admin or client area.' },
  { icon: 'dns', title: 'Change RDNS', desc: 'Update reverse DNS entries for server IP addresses without leaving WHMCS.' },
  { icon: 'reboot', title: 'Reboot', desc: 'Trigger a soft or hard reboot of the dedicated server on demand from the client panel.' },
  { icon: 'rescue', title: 'Rescue Mode', desc: 'Boot the server into rescue mode for recovery and diagnostics without physical access.' },
  { icon: 'reinstall', title: 'Reinstall OS', desc: 'Wipe and reinstall the operating system on any server directly through WHMCS.' },
  { icon: 'ipmi', title: 'IPMI Access', desc: 'Full out-of-band IPMI access for hardware-level control even when the OS is unresponsive.' },
  { icon: 'multilang', title: 'Multilanguage', desc: 'Full support for multiple languages so your clients can manage servers in their native tongue.' },
    ]"
    :screenshots="['/img/oneprovider/2.png', '/img/oneprovider/3.png']"
    cta-title="Ready to automate your Oneprovider servers?"
    cta-sub="Get started today and manage your dedicated fleet from inside WHMCS."
  />
</template>
