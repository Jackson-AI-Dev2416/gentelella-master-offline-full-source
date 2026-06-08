<?php
$pageTitle = 'Form validation | Gentelella 2026 v4';
$pageDescription = 'Form validation — Forms > Validation. Free admin template by Colorlib. 60 pages, 20 chart variants, dark mode, PWA-ready.';
$ogTitle = 'Form validation';
$bodyAttributes = 'data-shell="admin" data-page="form-validation" data-breadcrumb="Home > Forms > Validation"';
$showSidebar = true;
$layout = 'admin';
$fontStylesheet = 'google-fonts-inter-300-700.css';
$extraStylesheets = [];
$extraHead = <<<'ERP_HEAD'
<script type="module" crossorigin src="../assets/js/form_validation-Cb8AeYi4.js"></script>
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
        <div class="page-pretitle">Forms</div>
        <h1 class="page-title">Validation states</h1>
      </div>
    </div>
  </div>

  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div class="card-title">Native validation</div></div>
      <div class="card-body">
        <form id="validate-form" novalidate>
          <div class="form-group">
            <label class="form-label" for="vEmail">Email <span class="required">*</span></label>
            <input id="vEmail" type="email" class="form-control" required placeholder="you@company.com">
          </div>
          <div class="form-group">
            <label class="form-label" for="vUrl">Website</label>
            <input id="vUrl" type="url" class="form-control" placeholder="intranet.local/path">
          </div>
          <div class="form-group">
            <label class="form-label" for="vPwd">Password <span class="required">*</span></label>
            <input id="vPwd" type="password" class="form-control" required minlength="8" placeholder="Min 8 characters">
            <div class="form-help">Must be at least 8 characters.</div>
          </div>
          <div class="form-group">
            <label class="form-label" for="vAge">Age</label>
            <input id="vAge" type="number" class="form-control" min="18" max="120" placeholder="18+">
          </div>
          <div class="form-actions right">
            <button type="reset" class="btn btn-outline">Reset</button>
            <button type="submit" class="btn btn-primary">Validate</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><div class="card-title">All states</div></div>
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">Default</label>
          <input class="form-control" placeholder="Untouched" aria-label="Default state">
        </div>
        <div class="form-group">
          <label class="form-label">Valid</label>
          <input class="form-control" aria-label="Valid state" value="aigars@colorlib.com" style="border-color:var(--green);box-shadow:0 0 0 3px var(--green-lt)">
          <div class="form-help" style="color:var(--green)">Looks good.</div>
        </div>
        <div class="form-group">
          <label class="form-label">Invalid</label>
          <input class="form-control is-invalid" value="not-an-email" aria-label="Invalid state">
          <div class="form-error">Please enter a valid email.</div>
        </div>
        <div class="form-group">
          <label class="form-label">Disabled</label>
          <input class="form-control" disabled value="Read-only field" aria-label="Disabled field">
        </div>
        <div class="form-group">
          <label class="form-label">With helper</label>
          <input class="form-control" placeholder="Enter slug" aria-label="With helper">
          <div class="form-help">Lowercase letters, numbers, and hyphens only.</div>
        </div>
      </div>
    </div>
  </div>

</div>
<?php include '../includes/footer.php'; ?>
