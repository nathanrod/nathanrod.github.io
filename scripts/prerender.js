/**
 * Post-build prerender script
 *
 * Copies dist/index.html into a subdirectory for every known Vue route so
 * nginx can serve them as real files (HTTP 200). Any path NOT listed here
 * has no file on disk and nginx will return HTTP 404, which is then served
 * with the index.html content so Vue Router can render NotFoundPage.
 */

import { copyFileSync, mkdirSync } from 'fs'
import { join, dirname } from 'path'
import { fileURLToPath } from 'url'

const __dirname = dirname(fileURLToPath(import.meta.url))
const dist = join(__dirname, '..', 'dist')

const routes = [
  '/product/leaseweb',
  '/product/leasewebvps',
  '/product/teamspeak',
  '/product/msp360',
  '/product/onlinenet',
  '/product/redsys',
  '/product/chartmogul',
  '/product/oneprovider',
  '/product/livedrive',
  '/privacy',
  '/privacy2',
  '/terms',
]

for (const route of routes) {
  const dir = join(dist, route)
  mkdirSync(dir, { recursive: true })
  copyFileSync(join(dist, 'index.html'), join(dir, 'index.html'))
  console.log(`✓  prerendered ${route}/index.html`)
}

// SPA fallback for GitHub Pages: unknown paths serve 404.html, which is the
// app shell, so Vue Router can render the NotFoundPage client-side.
copyFileSync(join(dist, 'index.html'), join(dist, '404.html'))
console.log('✓  prerendered 404.html')
