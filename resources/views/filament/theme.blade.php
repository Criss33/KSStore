<style>
    :root{--kstore-ink:#0B1023;--kstore-violet:#6C4CF1;--kstore-cloud:#F5F7FB}
    .fi-body{background:radial-gradient(circle at top left,rgba(108,76,241,.16),transparent 34rem),linear-gradient(180deg,#f8f9ff 0%,var(--kstore-cloud) 45%,#fff 100%)}
    .dark .fi-body{background:radial-gradient(circle at top left,rgba(108,76,241,.26),transparent 34rem),linear-gradient(180deg,#070a16 0%,#0b1023 100%)}
    .fi-sidebar,.fi-topbar nav,.fi-simple-main{backdrop-filter:blur(18px)}
    .fi-sidebar{border-right:1px solid rgba(148,163,184,.22);box-shadow:24px 0 70px rgba(11,16,35,.08)}
    .fi-logo{font-weight:900;letter-spacing:-.02em}
    .fi-sidebar-item a{border-radius:16px}
    .fi-sidebar-item-active a{background:linear-gradient(135deg,rgba(108,76,241,.16),rgba(14,165,233,.12));box-shadow:inset 0 0 0 1px rgba(108,76,241,.18)}
    .fi-section,.fi-wi-widget,.fi-ta-ctn{border-radius:24px!important;border:1px solid rgba(148,163,184,.18);box-shadow:0 18px 60px rgba(11,16,35,.08)}
    .fi-wi-stats-overview-stat{overflow:hidden;position:relative}
    .fi-wi-stats-overview-stat:after{content:"";position:absolute;inset:auto -2rem -3rem auto;width:8rem;height:8rem;border-radius:999px;background:rgba(108,76,241,.12)}
    .kstore-hero{display:flex;justify-content:space-between;gap:1.5rem;align-items:center;padding:2rem;margin-bottom:1.5rem;color:#fff;border-radius:28px;background:linear-gradient(135deg,rgba(108,76,241,.95),rgba(11,16,35,.96)),url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80');background-size:cover;background-position:center;box-shadow:0 28px 90px rgba(108,76,241,.28)}
    .kstore-eyebrow{margin:0 0 .5rem;font-size:.78rem;font-weight:900;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.72)}
    .kstore-hero h2{max-width:760px;margin:0;font-size:clamp(2rem,4vw,3.65rem);line-height:1;font-weight:950}
    .kstore-hero p:last-child{max-width:650px;margin-top:1rem;color:rgba(255,255,255,.78)}
    .kstore-hero__actions{display:flex;flex-wrap:wrap;gap:.75rem;justify-content:flex-end}
    .kstore-hero__actions a{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:.75rem 1.1rem;border-radius:999px;font-weight:800;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22)}
    .kstore-hero__actions a:first-child{background:#fff;color:var(--kstore-ink)}
    @media(max-width:900px){.kstore-hero{align-items:flex-start;flex-direction:column;padding:1.35rem}.kstore-hero__actions{justify-content:flex-start}}
</style>
