<script setup>
import { useSeo } from '@/composables/useSeo.js'

useSeo({
  title:       'We are closing down our business | WHMCSMod',
  description: 'WHMCSMod is winding down its business and will discontinue the service on 1 February 2027. Active payment subscriptions will be cancelled and current licenses remain active until their due date or 1 February 2027, whichever comes last.',
  path:        '/'
})

const SUPPORT_URL   = 'https://cp.whmcsmod.com/submitticket.php'
const CLIENT_URL    = 'https://cp.whmcsmod.com/clientarea.php'

const reasons = [
  {
    title: 'The last few months have changed the landscape',
    text:
      'Recent developments in AI and AI-driven cybersecurity have transformed both how software is built and the threats ' +
      'it must withstand. The market, the expectations and the risks have all shifted within a matter of months, and it ' +
      'has become clear that the model we built our business on no longer fits this new reality.',
    icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>`,
  },
  {
    title: 'We no longer believe in leased licenses',
    text:
      'Our business was built on recurring license fees, and we have come to the view that software should be owned, ' +
      'not rented. We can no longer build our work around a model based on perpetual renewals and lock-in, ' +
      'which is why we are choosing to close rather than continue on those terms.',
    icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>`,
  },
  {
    title: 'WHMCS pricing is hurting its own customer base',
    text:
      'WHMCS\u2019 current pricing policy steadily pushes smaller hosting providers off the platform, and that customer base ' +
      'is the one our modules were built for. An add-on ecosystem only thrives when the platform itself remains accessible. ' +
      'We can no longer build a business on top of a pricing model that works against its own users.',
    icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>`,
  },
]

const nextSteps = [
  {
    title: 'Payment subscriptions will be cancelled',
    text:
      'All currently active recurring payment subscriptions are being cancelled and no further payments will be taken. ' +
      'This only affects the billing side of your account, not the validity of your license, as described in the next point. ' +
      'If you have any questions about your billing, please contact support through the client area.',
  },
  {
    title: 'Active licenses remain active until 1 February 2027',
    text:
      'All currently active licenses remain fully active until their due date or until 1 February 2027, whichever comes last. ' +
      'Throughout that period you will keep full access to the software, its updates and our support. ' +
      'Use the support desk as usual. We will keep helping you until your license reaches the end of its validity.',
  },
]
</script>

<template>
  <div class="hp">

    <!-- ── Hero ─────────────────────────────────────────────────── -->
    <section class="hp-hero">
      <div class="hp-hero__bg" aria-hidden="true">
        <div class="hp-glow g1"></div>
        <div class="hp-glow g2"></div>
        <div class="hp-grid-lines"></div>
      </div>
      <div class="hp-container hp-hero__inner ca-hero">

        <div class="ca-badge">
          <span class="ca-badge__dot"></span>
          Important announcement
        </div>
        <h1 class="ca-title">
          We are closing down our business<br>
          <span class="ca-title__accent">and discontinuing the service.</span>
        </h1>
        <p class="ca-sub">
          After many years of building premium add-ons for WHMCS, we have made the
          decision to wind down WHMCSMod. The rapid changes in AI and cybersecurity over
          the past months have shifted the foundation our business was built on, and we
          believe this is the right time to close it. We will discontinue the service on
          1 February 2027, and the sale of new licenses is stopping effective immediately.
        </p>
        <div class="ca-actions">
          <a :href="SUPPORT_URL" target="_blank" rel="noopener" class="hp-btn hp-btn--primary">
            Contact support
          </a>
          <a :href="CLIENT_URL" target="_blank" rel="noopener" class="hp-btn hp-btn--ghost">
            Go to the client area
          </a>
        </div>
      </div>
    </section>

    <!-- ── Why ──────────────────────────────────────────────────── -->
    <section class="hp-section">
      <div class="hp-container">
        <div class="hp-section__head">
          <h2 class="hp-section__title">Why we are making this decision</h2>
          <p class="hp-section__sub">
            This was not an easy decision, but three developments made it clear that
            the foundation our business was built on has fundamentally changed.
          </p>
        </div>
        <div class="ca-reasons">
          <div v-for="r in reasons" :key="r.title" class="ca-reason">
            <div class="ca-reason__icon" v-html="r.icon"></div>
            <h3 class="ca-reason__title">{{ r.title }}</h3>
            <p class="ca-reason__text">{{ r.text }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ── What happens next ────────────────────────────────────── -->
    <section class="hp-section ca-next">
      <div class="hp-container">
        <div class="hp-section__head">
          <h2 class="hp-section__title">What happens next</h2>
          <p class="hp-section__sub">
            We want the transition to be as smooth and predictable as possible.
            Here is exactly what you can expect.
          </p>
        </div>
        <ol class="ca-steps">
          <li v-for="(s, i) in nextSteps" :key="s.title" class="ca-step">
            <div class="ca-step__num">{{ String(i + 1).padStart(2, '0') }}</div>
            <div class="ca-step__body">
              <h3 class="ca-step__title">{{ s.title }}</h3>
              <p class="ca-step__text">
                <span v-if="s.link">
                  {{ s.text }}<a :href="s.link.href" target="_blank" rel="noopener">{{ s.link.label }}</a>{{ s.tail }}
                </span>
                <span v-else>{{ s.text }}</span>
              </p>
            </div>
          </li>
        </ol>
      </div>
    </section>

    <!-- ── Thank you ────────────────────────────────────────────── -->
    <section class="ca-thanks">
      <div class="hp-container">
        <div class="ca-thanks__inner">
          <h2 class="ca-thanks__title">Thank you</h2>
          <p class="ca-thanks__text">
            To every customer, partner and developer: thank you. It has been a privilege
            to build for the WHMCS community, and we are confident that the direction we
            are moving in, AI-assisted development with applications tailored to
            each business, is a better one for everyone.
          </p>
          <div class="ca-thanks__sign">The WHMCSMod team</div>
          <div class="ca-thanks__actions">
            <a :href="CLIENT_URL" target="_blank" rel="noopener" class="hp-btn hp-btn--primary">
              Go to the client area
            </a>
          </div>
        </div>
      </div>
    </section>

  </div>
</template>

<style scoped>
/* ── Announcement hero ─────────────────────────────────────────── */
.ca-hero {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0; /* override the 72px row gap of .hp-hero__inner */
  max-width: 860px;
  text-align: center;
}
.ca-badge {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  background: rgba(248,113,113,.12);
  border: 1px solid rgba(248,113,113,.35);
  color: #fca5a5;
  font-size: .78rem;
  font-weight: 700;
  letter-spacing: .06em;
  text-transform: uppercase;
  padding: 6px 14px;
  border-radius: 99px;
  margin-bottom: 26px;
}
.ca-badge__dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #f87171;
  box-shadow: 0 0 0 3px rgba(248,113,113,.2);
  animation: ca-pulse 2.2s ease-in-out infinite;
}
@keyframes ca-pulse {
  0%, 100% { box-shadow: 0 0 0 3px rgba(248,113,113,.2); }
  50%      { box-shadow: 0 0 0 6px rgba(248,113,113,.08); }
}
.ca-title {
  font-size: clamp(2rem, 4.6vw, 3.1rem);
  font-weight: 800;
  line-height: 1.18;
  color: #f1f5f9;
  margin: 0 0 22px;
}
.ca-title__accent {
  background: linear-gradient(90deg, #a5b4fc, #818cf8);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}
.ca-sub {
  font-size: 1.08rem;
  line-height: 1.75;
  color: #94a3b8;
  max-width: 680px;
  margin: 0 auto 34px;
}
.ca-actions {
  display: flex;
  gap: 14px;
  justify-content: center;
  flex-wrap: wrap;
}

/* ── Reasons ───────────────────────────────────────────────────── */
.ca-reasons {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}
.ca-reason {
  background: var(--color-bg-card, #fff);
  border: 1px solid var(--color-border, #e2e8f0);
  border-radius: 14px;
  padding: 30px 28px;
  box-shadow: var(--color-shadow, 0 4px 24px rgba(79,70,229,.10));
}
.ca-reason__icon {
  width: 46px;
  height: 46px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(79,70,229,.10);
  color: var(--color-blue, #4f46e5);
  margin-bottom: 18px;
}
.ca-reason__icon :deep(svg) {
  width: 22px;
  height: 22px;
}
.ca-reason__title {
  font-size: 1.05rem;
  font-weight: 700;
  color: var(--color-text, #0f172a);
  margin: 0 0 10px;
  line-height: 1.4;
}
.ca-reason__text {
  font-size: .93rem;
  line-height: 1.7;
  color: var(--color-text-muted, #475569);
  margin: 0;
}

/* ── What happens next ─────────────────────────────────────────── */
.ca-next {
  background: var(--color-bg-card-alt, #f1f5f9);
}
.ca-steps {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 18px;
  max-width: 860px;
  margin: 0 auto;
}

/* Neutralize the legacy theme's `ol li` counter + padding, which would
   render ghost "01/02" markers to the left of .ca-step__num */
.ca-steps li {
  margin-bottom: 0;
  padding-left: 0;
  font-size: inherit;
}
.ca-steps li::before {
  content: none;
  display: none;
}
.ca-step {
  display: flex;
  gap: 20px;
  background: var(--color-bg-card, #fff);
  border: 1px solid var(--color-border, #e2e8f0);
  border-radius: 14px;
  padding: 26px 28px;
}
.ca-step__num {
  flex-shrink: 0;
  width: 44px;
  height: 44px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: .95rem;
  color: #fff;
  background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
}
.ca-step__title {
  font-size: 1.02rem;
  font-weight: 700;
  color: var(--color-text, #0f172a);
  margin: 2px 0 8px;
}
.ca-step__text {
  font-size: .93rem;
  line-height: 1.7;
  color: var(--color-text-muted, #475569);
  margin: 0;
}
.ca-step__text a {
  color: var(--color-blue, #4f46e5);
  font-weight: 600;
}

/* ── Thank you ─────────────────────────────────────────────────── */
.ca-thanks {
  background: #07091a;
  padding: 92px 0;
}
.ca-thanks__inner {
  max-width: 720px;
  margin: 0 auto;
  text-align: center;
}
.ca-thanks__title {
  font-size: clamp(1.6rem, 3vw, 2.2rem);
  font-weight: 800;
  color: #f1f5f9;
  margin: 0 0 18px;
}
.ca-thanks__text {
  font-size: 1.02rem;
  line-height: 1.8;
  color: #94a3b8;
  margin: 0 0 14px;
}
.ca-thanks__sign {
  font-weight: 600;
  color: #a5b4fc;
  margin-bottom: 32px;
}
.ca-thanks__actions {
  display: flex;
  gap: 14px;
  justify-content: center;
  flex-wrap: wrap;
}

@media (max-width: 900px) {
  .ca-reasons { grid-template-columns: 1fr; }
}
@media (max-width: 560px) {
  .ca-step { flex-direction: column; gap: 14px; }
}
</style>
