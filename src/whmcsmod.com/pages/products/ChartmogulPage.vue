<script setup>
import ProductPageLayout from '@/components/ProductPageLayout.vue'
</script>

<template>
  <ProductPageLayout
    title="ChartMogul Integration<br>for WHMCS"
    subtitle="Sync your WHMCS billing data to ChartMogul automatically — customers, plans, invoices and lifecycle events."
    order-url="https://cp.whmcsmod.com/cart.php?a=add&pid=25"
    :hero-image="'/img/chartmogul/1.png'"
    :features="[
  { icon: 'export', title: 'Bulk Export', desc: 'Export all WHMCS plans and customers to ChartMogul in a single bulk operation.' },
  { icon: 'export', title: 'Single Customer Export', desc: 'Manually export any individual customer and their billing data to ChartMogul.' },
  { icon: 'cron', title: 'Cron Jobs', desc: 'Scheduled cron tasks keep your ChartMogul data in sync automatically.' },
  { icon: 'hook', title: 'Hook: Client Events', desc: 'Automatic sync on client create, update and delete events in WHMCS.' },
  { icon: 'hook', title: 'Hook: Invoice Events', desc: 'Invoice paid and refunded events are pushed to ChartMogul in real time.' },
  { icon: 'hook', title: 'Hook: Service Events', desc: 'Service terminated and cancelled events update ChartMogul MRR automatically.' },
    ]"
    :screenshots="['/img/chartmogul/2.png', '/img/chartmogul/3.png']"
    cta-title="Connect WHMCS to ChartMogul today"
    cta-sub="Get accurate MRR, churn and growth metrics powered by your WHMCS billing data."
  />
</template>
