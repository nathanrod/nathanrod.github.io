# whmcsmod.com

Marketing website for [WHMCS Mod](https://www.whmcsmod.com) — a collection of WHMCS integration modules. Built as a fully static **Vue 3 + Vite** single-page application, served via **nginx** inside Docker.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Vue 3 (Composition API, `<script setup>`) |
| Router | Vue Router 4 (HTML5 history mode) |
| Bundler | Vite 5 |
| Styling | Scoped component CSS + legacy theme CSS in `public/` |
| Container | Docker / Podman + nginx |
| Orchestration | Compose (Docker Compose v2 or Podman) |

---

## Project Structure

```
src/
├── App.vue                     # Root — mounts DefaultLayout + RouterView
├── composables/
│   └── useSeo.js               # Reactive title, meta, canonical, OG tags
├── layouts/
│   └── DefaultLayout.vue       # Persistent header + footer shell
├── components/
│   ├── AppHeader.vue           # Navigation bar with mega-menu dropdowns
│   ├── AppFooter.vue           # Site footer
│   ├── ProductPageLayout.vue   # Shared hero + feature layout for module pages
│   ├── LegalPageLayout.vue     # Shared hero + card layout for Terms / Privacy
│   └── SvgIcons.vue            # Inline SVG sprite
├── pages/
│   ├── HomePage.vue
│   ├── TermsPage.vue
│   ├── PrivacyPage.vue
│   ├── NotFoundPage.vue
│   ├── blesta/
│   │   └── RedsysPage.vue
│   └── products/
│       ├── ChartmogulPage.vue
│       ├── GandiPage.vue
│       ├── LeasewebPage.vue
│       ├── LeasewebVpsPage.vue
│       ├── LivedrivePage.vue
│       ├── MSP360Page.vue
│       ├── MumblePage.vue
│       ├── OneProviderPage.vue
│       ├── OnlinenetPage.vue
│       ├── RedsysPage.vue
│       └── TeamspeakPage.vue
└── router/
    └── index.js                # All routes with per-route SEO meta
public/
├── sitemap.xml
├── robots.txt
├── css/                        # Legacy theme stylesheets
├── js/                         # Legacy jQuery plugins
└── img/                        # Module icons and screenshots
```

---

## Getting Started

### Prerequisites

- [Node.js](https://nodejs.org/) 18+
- [Docker](https://www.docker.com/) **or** [Podman](https://podman.io/) (for containerised deployment)
  - Podman also needs a compose provider on `PATH` (e.g. `pipx install podman-compose`,
    `podman-compose-go`, or the Docker Compose plugin); `podman compose` auto-detects it

### Local Development

```bash
npm install
npm run dev
```

Vite dev server starts at `http://localhost:5173` with hot module replacement.

### Production Build

```bash
npm run build
```

Output is written to `dist/`. Preview the built output locally:

```bash
npm run preview
```

---

## Container Deployment (Docker or Podman)

The compose files work with both runtimes. A `Makefile` auto-detects the
available engine:

```bash
make up        # build + start (web + dev + MariaDB + nginx-proxy)
make up PROD=1 # with production overrides (certbot, port 443) — used on the server
make logs
make ps
make down
```

Or call compose directly:

```bash
# Docker
docker compose -f docker-compose.yml up --build -d

# Podman (rootless works; named networks/volumes are per-user)
podman compose -f docker-compose.yml up -d --build
```

The Dockerfile runs `npm run build` and copies `dist/` into an nginx image. The nginx config handles Vue Router's HTML5 history mode by falling back all routes to `index.html`.

### Podman notes (rootless)

- Named networks/volumes live under `~/.local/share/containers/...` — a
  Docker-created `proxy` network is invisible to Podman; create it with
  `podman network create proxy` if needed.
- Host-path mounts (`/var/www/certbot`, `/etc/letsencrypt`) must exist before
  `up` — Podman fails on missing bind sources instead of creating them.
- `make`/`podman compose` prefer Docker if both are installed; set
  `COMPOSE="podman compose"` to force a specific engine.

To stop:

```bash
docker compose down
```

### Environment Variables

Copy `.env.example` to `.env` before building if you need to override defaults:

```bash
cp .env.example .env
```

No environment variables are required for the default deployment.

---

## Routes

| Path | Page |
|---|---|
| `/` | Home |
| `/product/leaseweb` | Leaseweb Dedicated |
| `/product/leasewebvps` | Leaseweb VPS |
| `/product/teamspeak` | TeamSpeak 3 |
| `/product/msp360` | MSP360 Backup |
| `/product/mumble` | Mumble |
| `/product/onlinenet` | Online.net |
| `/product/redsys` | Redsys for WHMCS |
| `/product/chartmogul` | ChartMogul |
| `/product/oneprovider` | OneProvider |
| `/product/gandi` | Gandi.net |
| `/product/livedrive` | Livedrive |
| `/blesta/redsys` | Redsys for Blesta |
| `/privacy` | Privacy Policy |
| `/terms` | Terms of Service |
| `/*` | 404 Not Found |

---

## SEO

Each route declares `meta.title`, `meta.description` and optionally `meta.noindex` in `src/router/index.js`. The `useSeo` composable applies these to `<title>`, `<meta>` tags, Open Graph, Twitter Card and the canonical `<link>` on every navigation. A `public/sitemap.xml` lists all indexable URLs.

---

## Adding a New Module Page

1. Create `src/pages/products/MyModulePage.vue` using `ProductPageLayout` as the wrapper.
2. Add the route to `src/router/index.js` with appropriate `meta`.
3. Add a menu entry in `src/components/AppHeader.vue`.
4. Add the URL to `public/sitemap.xml`.
