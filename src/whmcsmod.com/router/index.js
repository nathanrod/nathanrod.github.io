import { createRouter, createWebHistory } from 'vue-router'

import HomePage from '@/pages/HomePage.vue'
import PrivacyPage from '@/pages/PrivacyPage.vue'
import Privacy2Page from '@/pages/Privacy2Page.vue'
import TermsPage from '@/pages/TermsPage.vue'
import NotFoundPage from '@/pages/NotFoundPage.vue'
import LeasewebPage from '@/pages/products/LeasewebPage.vue'
import LeasewebVpsPage from '@/pages/products/LeasewebVpsPage.vue'
import TeamspeakPage from '@/pages/products/TeamspeakPage.vue'
import MSP360Page from '@/pages/products/MSP360Page.vue'
import OnlinenetPage from '@/pages/products/OnlinenetPage.vue'
import RedsysPage from '@/pages/products/RedsysPage.vue'
import ChartmogulPage from '@/pages/products/ChartmogulPage.vue'
import OneProviderPage from '@/pages/products/OneProviderPage.vue'
import LivedrivePage from '@/pages/products/LivedrivePage.vue'

const routes = [
  {
    path: '/',
    component: HomePage,
    meta: {
      title: 'Premium WHMCS Modules & Integrations',
      description: 'WHMCSMod offers premium modules for dedicated server management, voice servers, domain registrars, payment gateways and more. Automate your hosting business.'
    }
  },
  {
    path: '/product/leaseweb',
    component: LeasewebPage,
    meta: {
      title: 'Leaseweb Dedicated Server Management for WHMCS',
      description: 'Manage your Leaseweb dedicated servers directly from WHMCS — bandwidth statistics, RDNS, IPMI access, reboot, rescue mode and OS reinstall.'
    }
  },
  {
    path: '/product/leasewebvps',
    component: LeasewebVpsPage,
    meta: {
      title: 'Leaseweb VPS Management for WHMCS',
      description: 'Full lifecycle management of Leaseweb VPS servers in WHMCS including remote console, bandwidth graphs, RDNS, rescue mode and IPMI access.'
    }
  },
  {
    path: '/product/teamspeak',
    component: TeamspeakPage,
    meta: {
      title: 'Teamspeak 3 Server Module for WHMCS',
      description: 'Automate Teamspeak 3 server provisioning, suspension, reinstall, admin tokens, snapshots, TSDNS and Cloudflare DNS from WHMCS.'
    }
  },
  {
    path: '/product/msp360',
    component: MSP360Page,
    meta: {
      title: 'MSP360 Backup Module for WHMCS',
      description: 'Automate MSP360 backup account provisioning, upgrades, password resets and usage statistics inside WHMCS with white-label support.'
    }
  },
  {
    path: '/product/onlinenet',
    component: OnlinenetPage,
    meta: {
      title: 'Online.net Dedicated Server Management for WHMCS',
      description: 'Manage Online.net dedicated servers from WHMCS — reboot, rescue mode, OS install, RDNS, BMC/IPMI access and backup settings.'
    }
  },
  {
    path: '/product/redsys',
    component: RedsysPage,
    meta: {
      title: 'Redsys Payment Gateway for WHMCS',
      description: 'Integrate the Redsys/Sermepa Spanish payment gateway into WHMCS with PCI-DSS compliance, partial refunds, Iupay support and custom styles.'
    }
  },
  {
    path: '/product/chartmogul',
    component: ChartmogulPage,
    meta: {
      title: 'ChartMogul Integration for WHMCS',
      description: 'Sync WHMCS billing data to ChartMogul automatically — bulk export, cron jobs, and real-time hooks for clients, invoices and services.'
    }
  },
  {
    path: '/product/oneprovider',
    component: OneProviderPage,
    meta: {
      title: 'Oneprovider Dedicated Server Management for WHMCS',
      description: 'Full lifecycle control of Oneprovider dedicated servers from WHMCS — suspend, RDNS, reboot, rescue mode, OS reinstall, IPMI and multilanguage support.'
    }
  },
  {
    path: '/product/livedrive',
    component: LivedrivePage,
    meta: {
      title: 'Livedrive Cloud Backup Module for WHMCS',
      description: 'Automate Livedrive cloud backup account provisioning, password resets and lifecycle management directly from WHMCS with white-label support.'
    }
  },
  {
    path: '/privacy',
    component: PrivacyPage,
    meta: {
      title: 'Privacy Policy',
      description: 'Read the WHMCSMod privacy policy to understand how we collect, use and protect your personal data.',
      noindex: true
    }
  },
  {
    path: '/privacy2',
    component: Privacy2Page,
    meta: {
      title: 'Privacy Policy',
      description: 'WHMCSMod privacy policy.',
      noindex: true
    }
  },
  {
    path: '/terms',
    component: TermsPage,
    meta: {
      title: 'Terms of Service',
      description: 'Read the WHMCSMod terms of service and conditions of use.',
      noindex: true
    }
  },
  { path: '/:pathMatch(.*)*', component: NotFoundPage }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) return savedPosition
    if (to.hash) return { el: to.hash, behavior: 'smooth' }
    return { top: 0, behavior: 'smooth' }
  }
})

// Update <title> and meta description on every navigation from route.meta
router.afterEach((to) => {
  const { title, description, noindex } = to.meta ?? {}
  if (title) {
    document.title = `${title} – WHMCSMod`
  }
  // meta description
  let descEl = document.head.querySelector('meta[name="description"]')
  if (descEl && description) descEl.setAttribute('content', description)
  // robots
  let robotsEl = document.head.querySelector('meta[name="robots"]')
  if (robotsEl) robotsEl.setAttribute('content', noindex ? 'noindex, nofollow' : 'index, follow')
  // canonical
  let canonEl = document.head.querySelector('link[rel="canonical"]')
  if (canonEl) canonEl.setAttribute('href', `https://www.whmcsmod.com${to.path}`)
})

export default router
