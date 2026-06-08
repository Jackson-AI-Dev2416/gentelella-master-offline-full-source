<?php
$pageTitle = 'Help center | Gentelella 2026 v4';
$pageDescription = 'Help center — Help center. Free admin template by Colorlib. 60 pages, 20 chart variants, dark mode, PWA-ready.';
$ogTitle = 'Help center';
$bodyAttributes = 'data-shell="admin" data-page="faq" data-breadcrumb="Home > Help center"';
$showSidebar = true;
$layout = 'admin';
$fontStylesheet = 'google-fonts-inter-300-700.css';
$extraStylesheets = [];
$extraHead = <<<'ERP_HEAD'
<script type="module" crossorigin src="../assets/js/faq-0ODSq-dg.js"></script>
<link rel="modulepreload" crossorigin href="../assets/js/rolldown-runtime-C3q591Jg.js">
<link rel="modulepreload" crossorigin href="../assets/js/toast-B4i_AtY-.js">
<link rel="modulepreload" crossorigin href="../assets/js/main-v4-B6yNB2D_.js">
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
        <div class="page-pretitle">Support</div>
        <h1 class="page-title">Help center</h1>
      </div>
    </div>
  </div>

  <div class="card faq-hero">
    <div class="faq-hero-inner">
      <h2>How can we help?</h2>
      <p>Search our documentation or browse frequently asked questions.</p>
      <div class="faq-search">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="7" cy="7" r="5"/><path d="M11 11l3.5 3.5"/></svg>
        <input type="text" id="faq-search" placeholder="Search articles, e.g. 'reset password'…" aria-label="Search FAQ">
      </div>
    </div>
  </div>

  <div class="row col-3 faq-quick">
    <a class="card faq-card" href="#getting-started">
      <div class="faq-card-icon" style="background:var(--primary-lt);color:var(--primary)">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v20M2 12h20"/></svg>
      </div>
      <div class="title">Getting started</div>
      <div class="desc">Set up your workspace and invite your team.</div>
    </a>
    <a class="card faq-card" href="#billing">
      <div class="faq-card-icon" style="background:var(--blue-lt);color:var(--blue)">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="6" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
      </div>
      <div class="title">Billing & plans</div>
      <div class="desc">Subscriptions, invoices, and payment methods.</div>
    </a>
    <a class="card faq-card" href="#security">
      <div class="faq-card-icon" style="background:var(--green-lt);color:var(--green)">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2l8 4v6c0 5-4 9-8 10-4-1-8-5-8-10V6l8-4z"/></svg>
      </div>
      <div class="title">Privacy & security</div>
      <div class="desc">2FA, SSO, audit logs, and data exports.</div>
    </a>
  </div>

  <div class="row col-8-4">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Frequently asked questions</div>
      </div>
      <div class="card-body" style="padding:0 16px 12px">
        <div class="faq-categories" id="faq-cats">
          <button class="chip active" data-cat="all">All</button>
          <button class="chip" data-cat="getting-started">Getting started</button>
          <button class="chip" data-cat="billing">Billing</button>
          <button class="chip" data-cat="security">Security</button>
          <button class="chip" data-cat="api">API</button>
          <button class="chip" data-cat="account">Account</button>
        </div>

        <div class="faq-list" id="faq-list"></div>
        <div class="faq-empty" id="faq-empty" hidden>
          <div class="title">No matches</div>
          <div class="desc">Try different keywords or browse a category.</div>
        </div>
      </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Still need help?</div>
        </div>
        <div class="card-body">
          <p style="font-size:13px;color:var(--text-secondary);line-height:1.5;margin-bottom:14px">
            Our support team typically responds within 4 hours during business days.
          </p>
          <form id="contact-form">
            <div class="form-group">
              <label class="form-label" for="contact-subject">Subject</label>
              <input class="form-control" id="contact-subject" type="text" placeholder="Briefly describe the issue" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="contact-message">Message</label>
              <textarea class="form-control" id="contact-message" rows="5" placeholder="Provide as much detail as you can…" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Send message</button>
          </form>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><div class="card-title">Other ways to reach us</div></div>
        <div class="card-body" style="padding:8px 16px">
          <a href="mailto:support@example.com" class="contact-channel">
            <div class="ch-icon" style="background:var(--blue-lt);color:var(--blue)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 6 10-6"/></svg></div>
            <div><div class="title">Email</div><div class="meta">support@example.com</div></div>
          </a>
          <a href="#" class="contact-channel">
            <div class="ch-icon" style="background:var(--purple-lt);color:var(--purple)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg></div>
            <div><div class="title">Live chat</div><div class="meta">Mon–Fri · 9:00–18:00 UTC</div></div>
          </a>
          <a href="#" class="contact-channel">
            <div class="ch-icon" style="background:var(--yellow-lt);color:var(--yellow)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0122 16.92z"/></svg></div>
            <div><div class="title">Phone</div><div class="meta">+1 (555) 010-2026</div></div>
          </a>
        </div>
      </div>
    </div>
  </div>

</div>
<?php include '../includes/footer.php'; ?>
