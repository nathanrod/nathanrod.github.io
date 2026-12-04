import { watchEffect, onUnmounted } from 'vue'

const SITE_NAME  = 'WHMCSMod'
const BASE_URL   = 'https://www.whmcsmod.com'
const DEFAULT_OG = `${BASE_URL}/img/og-default.png`

/**
 * useSeo(options)
 *
 * Manages <title>, meta description/keywords, canonical link,
 * Open Graph tags and Twitter Card tags for a single page.
 *
 * @param {Object|import('vue').Ref<Object>} options
 *   title       {string}  – page-specific title (plain text, no HTML)
 *   description {string}  – meta description (≤ 160 chars recommended)
 *   keywords    {string}  – comma-separated keywords (optional)
 *   path        {string}  – canonical path, e.g. '/product/leaseweb'
 *   ogImage     {string}  – absolute OG image URL (optional)
 *   noindex     {boolean} – set to true for privacy/terms pages
 */
export function useSeo(options) {
  // helpers ──────────────────────────────────────────────────────
  function getOrCreate(selector, tag, attrs = {}) {
    let el = document.head.querySelector(selector)
    if (!el) {
      el = document.createElement(tag)
      Object.entries(attrs).forEach(([k, v]) => el.setAttribute(k, v))
      document.head.appendChild(el)
    }
    return el
  }

  function setMeta(nameOrProp, content, isProperty = false) {
    const attr  = isProperty ? 'property' : 'name'
    const sel   = `meta[${attr}="${nameOrProp}"]`
    const el    = getOrCreate(sel, 'meta', { [attr]: nameOrProp })
    el.setAttribute('content', content || '')
  }

  function setLink(rel, href) {
    let el = document.head.querySelector(`link[rel="${rel}"]`)
    if (!el) {
      el = document.createElement('link')
      el.setAttribute('rel', rel)
      document.head.appendChild(el)
    }
    el.setAttribute('href', href)
  }

  // reactive watcher ─────────────────────────────────────────────
  const stop = watchEffect(() => {
    const opts = typeof options === 'function' ? options() : (options?.value ?? options)

    const title       = opts?.title       ?? SITE_NAME
    const description = opts?.description ?? ''
    const keywords    = opts?.keywords    ?? ''
    const path        = opts?.path        ?? '/'
    const ogImage     = opts?.ogImage     ?? DEFAULT_OG
    const noindex     = opts?.noindex     ?? false

    const fullTitle   = title === SITE_NAME ? SITE_NAME : `${title} – ${SITE_NAME}`
    const canonicalUrl = `${BASE_URL}${path}`

    // ── <title> ────────────────────────────────────────────────
    document.title = fullTitle

    // ── standard meta ─────────────────────────────────────────
    if (description) setMeta('description', description)
    if (keywords)    setMeta('keywords', keywords)
    setMeta('robots', noindex ? 'noindex, nofollow' : 'index, follow')

    // ── canonical ──────────────────────────────────────────────
    setLink('canonical', canonicalUrl)

    // ── Open Graph ─────────────────────────────────────────────
    setMeta('og:type',        'website',      true)
    setMeta('og:site_name',   SITE_NAME,      true)
    setMeta('og:title',       fullTitle,      true)
    setMeta('og:description', description,    true)
    setMeta('og:url',         canonicalUrl,   true)
    setMeta('og:image',       ogImage,        true)

    // ── Twitter Card ───────────────────────────────────────────
    setMeta('twitter:card',        'summary_large_image')
    setMeta('twitter:title',       fullTitle)
    setMeta('twitter:description', description)
    setMeta('twitter:image',       ogImage)
  })

  onUnmounted(stop)
}
