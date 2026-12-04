<script setup>
import ProductPageLayout from '@/components/ProductPageLayout.vue'
</script>

<template>
  <ProductPageLayout
    title="Online.net Dedicated<br>Server Management"
    subtitle="Manage your Online.net dedicated servers directly from WHMCS — reboot, rescue, reinstall, BMC/IPMI and more."
    order-url="https://cp.whmcsmod.com/cart.php?a=add&pid=17"
    :hero-image="'/img/onlinenet/1.png'"
    :features="[
  { icon: 'suspend', title: 'Suspend / Unsuspend', desc: 'Instantly suspend or reactivate Online.net servers from WHMCS.' },
  { icon: 'backup', title: 'Backup Settings', desc: 'Manage backup partition settings and configurations through WHMCS.' },
  { icon: 'dns', title: 'Change RDNS', desc: 'Update reverse DNS entries for server IPs without leaving WHMCS.' },
  { icon: 'rescue', title: 'Rescue Mode', desc: 'Boot the server into rescue mode for recovery and diagnostics.' },
  { icon: 'reboot', title: 'Reboot', desc: 'Trigger a remote reboot of any Online.net dedicated server on demand.' },
  { icon: 'reinstall', title: 'Install OS', desc: 'Reinstall the operating system on any server directly through WHMCS.' },
  { icon: 'ipmi', title: 'BMC / IPMI Support', desc: 'Full out-of-band BMC/IPMI access for hardware-level control of your servers.' },
    ]"
    :screenshots="['/img/onlinenet/2.png']"
    cta-title="Ready to automate your Online.net servers?"
    cta-sub="Order today and manage your dedicated fleet from inside WHMCS."
  />
</template>
