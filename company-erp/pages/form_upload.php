<?php
$pageTitle = 'Upload | Gentelella 2026 v4';
$pageDescription = 'Upload — Forms > Upload. Free admin template by Colorlib. 60 pages, 20 chart variants, dark mode, PWA-ready.';
$ogTitle = 'Upload';
$bodyAttributes = 'data-shell="admin" data-page="form-upload" data-breadcrumb="Home > Forms > Upload"';
$showSidebar = true;
$layout = 'admin';
$fontStylesheet = 'google-fonts-inter-300-700.css';
$extraStylesheets = [];
$extraHead = <<<'ERP_HEAD'
<script type="module" crossorigin src="../assets/js/form_upload-Cxfk7Z3A.js"></script>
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
        <h1 class="page-title">File upload</h1>
      </div>
    </div>
  </div>

  <div class="row col-1">
    <div class="card">
      <div class="card-header"><div><div class="card-title">Upload files</div><div class="card-subtitle">Drag & drop or click to browse · Max 50 MB per file</div></div></div>
      <div class="card-body">
        <label class="dropzone" id="dz" for="file">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21V9M6 13l6-6 6 6"/><path d="M3 3h18"/></svg>
          <div class="hint">Drop files here or click to browse</div>
          <div class="sub">PNG, JPG, PDF up to 50 MB · or paste from clipboard</div>
          <input type="file" id="file" multiple style="display:none">
        </label>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Recent uploads</div><div class="card-subtitle">3 files · 4.7 MB</div></div>
        <button class="btn btn-outline btn-sm">Clear all</button>
      </div>
      <div class="card-body" style="padding:8px 16px">
        <div class="upload-row">
          <div class="icon">PDF</div>
          <div><div class="cell-strong">Q4-Report-2025.pdf</div><div style="font-size:11px;color:var(--text-muted)">2.3 MB · uploaded just now</div></div>
          <div style="width:120px"><div class="progress-thin"><div class="bar" style="width:100%;background:var(--green)"></div></div></div>
          <div><span class="status status-green">Done</span></div>
        </div>
        <div class="upload-row">
          <div class="icon">PNG</div>
          <div><div class="cell-strong">hero-mockup-v3.png</div><div style="font-size:11px;color:var(--text-muted)">1.8 MB · uploading…</div></div>
          <div style="width:120px"><div class="progress-thin"><div class="bar" style="width:64%;background:var(--primary)"></div></div></div>
          <div style="font-size:11.5px;color:var(--text-muted)">64%</div>
        </div>
        <div class="upload-row">
          <div class="icon">CSV</div>
          <div><div class="cell-strong">customer-export.csv</div><div style="font-size:11px;color:var(--text-muted)">0.6 MB · queued</div></div>
          <div style="width:120px"><div class="progress-thin"><div class="bar" style="width:0%"></div></div></div>
          <div><button class="btn btn-outline btn-sm">Cancel</button></div>
        </div>
      </div>
    </div>
  </div>

</div>
<?php include '../includes/footer.php'; ?>
