<script setup>
import ProductPageLayout from '@/components/ProductPageLayout.vue'
</script>

<template>
  <ProductPageLayout
    title="Redsys Payment<br>Gateway for WHMCS"
    subtitle="Accept payments via the Spanish Redsys/Sermepa gateway directly in WHMCS with full PCI-DSS compliance."
    order-url="https://cp.whmcsmod.com/cart.php?a=add&pid=14"
    :hero-image="'/img/redsys/1.png'"
    :features="[
  { icon: 'payment', title: 'Redsys / Sermepa Gateway', desc: 'Integrate the leading Spanish payment gateway into your WHMCS billing system.' },
  { icon: 'redirect', title: 'Redirect Payment Method', desc: 'Secure redirect-based payment flow keeps sensitive card data off your server.' },
  { icon: 'commission', title: 'Custom Commission Rates', desc: 'Define custom processing commission rates to match your merchant agreement.' },
  { icon: 'styles', title: 'Custom Styles', desc: 'Fully customisable payment page styles to match your brand.' },
  { icon: 'pci', title: 'PCI-DSS Compliant', desc: 'Meets PCI-DSS requirements — no card data is stored on your servers.' },
    ]"
    :screenshots="[]"
    cta-title="Add Redsys payments to your WHMCS"
    cta-sub="Start accepting Spanish card payments with full Redsys/Sermepa integration today."
  />
</template>
