<?php
$pageTitle = 'Pricing | Gentelella 2026 v4';
$pageDescription = 'Pricing — Pricing. Free admin template by Colorlib. 60 pages, 20 chart variants, dark mode, PWA-ready.';
$ogTitle = 'Pricing';
$bodyAttributes = 'data-shell="admin" data-page="pricing" data-breadcrumb="Home > Pricing"';
$showSidebar = true;
$layout = 'admin';
$fontStylesheet = 'google-fonts-inter-300-700.css';
$extraStylesheets = [];
$extraHead = <<<'ERP_HEAD'
<script type="module" crossorigin src="../assets/js/rolldown-runtime-C3q591Jg.js"></script>
<script type="module" crossorigin src="../assets/js/toast-B4i_AtY-.js"></script>
<script type="module" crossorigin src="../assets/js/main-v4-B6yNB2D_.js"></script>
ERP_HEAD;
include '../includes/header.php';
include '../includes/sidebar.php';
?>
<header class="topbar">
      <div class="topbar-left">
        <button class="sidebar-toggle" type="button" aria-label="Open menu" aria-controls="sidebar" aria-expanded="false">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <nav class="breadcrumb" aria-label="Breadcrumb"><span class="current" aria-current="page">Home</span></nav>
      </div>
      <div class="search-box">
        <svg class="s-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="7" cy="7" r="5"/><path d="M11 11l3.5 3.5"/></svg>
        <input type="text" placeholder="Search pages or run a command…" aria-label="Open command palette">
        <kbd>⌘K</kbd>
      </div>
      <div class="topbar-right">
        <a class="tb-btn tb-docs" href="faq.php" title="Documentation">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 4h11a4 4 0 014 4v13H8a4 4 0 01-4-4V4z"/><path d="M4 17a4 4 0 014-4h11"/></svg>
          <span>Docs</span>
        </a>
        <button class="tb-btn theme-toggle" type="button" title="Toggle theme" aria-label="Toggle theme" aria-pressed="false">
          <svg class="theme-icon-light" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
          <svg class="theme-icon-dark" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
        <button class="tb-btn tb-notifications" type="button" title="Notifications" aria-label="Notifications" aria-haspopup="dialog" aria-expanded="false">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 3a6 6 0 00-6 6c0 6-3 7-3 7h18s-3-1-3-7a6 6 0 00-6-6z"/><path d="M10.5 21a1.5 1.5 0 003 0"/></svg>
          <span class="dot"></span>
        </button>
        <button class="tb-btn tb-messages" type="button" title="Messages" aria-label="Messages" aria-haspopup="dialog" aria-expanded="false">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="M2 7l10 6 10-6"/></svg>
        </button>
        <button class="tb-avatar" type="button" aria-label="Account menu" aria-haspopup="menu" aria-expanded="false">A</button>
      </div>
    </header>
  
<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">Plans</div>
        <h1 class="page-title">Pricing</h1>
      </div>
      <div class="page-actions">
        <div class="chart-tabs">
          <button class="chart-tab active">Monthly</button>
          <button class="chart-tab">Annual <span style="margin-left:4px;color:var(--green);font-weight:600">−20%</span></button>
        </div>
      </div>
    </div>
  </div>

  <div class="row col-3">
    <div class="pricing-tier">
      <div class="name">Starter</div>
      <div><span class="price">$0</span><small>/month</small></div>
      <div class="desc">Everything you need to evaluate the platform on a small project.</div>
      <ul>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> Up to 3 users</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> 5 GB storage</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> Community support</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> Core dashboards</li>
      </ul>
      <button class="btn btn-outline" style="justify-content:center;height:36px">Get started</button>
    </div>

    <div class="pricing-tier popular">
      <div class="name">Pro</div>
      <div><span class="price">$29</span><small>/user / month</small></div>
      <div class="desc">For growing teams that need more power, integrations, and reporting.</div>
      <ul>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> Unlimited users</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> 100 GB storage</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> Priority email support</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> Advanced reporting</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> 50+ integrations</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> SSO via Google / GitHub</li>
      </ul>
      <button class="btn btn-primary" style="justify-content:center;height:36px">Start 14-day trial</button>
    </div>

    <div class="pricing-tier">
      <div class="name">Enterprise</div>
      <div><span class="price">Custom</span></div>
      <div class="desc">Dedicated infrastructure, audit logs, and a named CSM.</div>
      <ul>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> Everything in Pro</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> SAML / SCIM</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> SOC 2 + DPA</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> Dedicated success mgr</li>
        <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l3 3 7-8"/></svg> 99.99% SLA</li>
      </ul>
      <button class="btn btn-outline" style="justify-content:center;height:36px">Talk to sales</button>
    </div>
  </div>

</div>
<?php include '../includes/footer.php'; ?>
