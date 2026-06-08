<?php
$pageTitle = 'Advanced form | Gentelella 2026 v4';
$pageDescription = 'Advanced form — Forms > Advanced. Free admin template by Colorlib. 60 pages, 20 chart variants, dark mode, PWA-ready.';
$ogTitle = 'Advanced form';
$bodyAttributes = 'data-shell="admin" data-page="form-advanced" data-breadcrumb="Home > Forms > Advanced"';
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
        <div class="page-pretitle">Forms</div>
        <h1 class="page-title">Advanced controls</h1>
      </div>
    </div>
  </div>

  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div class="card-title">Date & time</div></div>
      <div class="card-body">
        <div class="form-row">
          <div class="form-group"><label class="form-label">Date</label><input type="date" class="form-control" aria-label="Date"></div>
          <div class="form-group"><label class="form-label">Time</label><input type="time" class="form-control" aria-label="Time"></div>
        </div>
        <div class="form-group"><label class="form-label">Date & time</label><input type="datetime-local" class="form-control" aria-label="Date and time"></div>
        <div class="form-group"><label class="form-label">Month</label><input type="month" class="form-control" aria-label="Month"></div>
        <div class="form-group"><label class="form-label">Week</label><input type="week" class="form-control" aria-label="Week"></div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><div class="card-title">Numeric</div></div>
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">Range slider</label>
          <input type="range" class="form-control" min="0" max="100" value="42" aria-label="Range slider" style="height:auto;padding:0;border:none;background:transparent">
          <div class="form-help">Native HTML5 range — value: 42</div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Number</label><input type="number" class="form-control" value="2026" min="2000" max="2100" aria-label="Number"></div>
          <div class="form-group"><label class="form-label">Stepper</label><input type="number" class="form-control" value="0.5" step="0.1" aria-label="Stepper"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Color</label>
          <input type="color" class="form-control" value="#1ABB9C" aria-label="Color" style="padding:2px;height:36px">
        </div>
      </div>
    </div>
  </div>

  <div class="row col-1">
    <div class="card">
      <div class="card-header"><div class="card-title">Multi-select & search</div></div>
      <div class="card-body">
        <div class="form-row cols-3">
          <div class="form-group">
            <label class="form-label">Country</label>
            <select class="form-control" aria-label="Country">              <option>Latvia</option><option>Estonia</option><option>Lithuania</option>
              <option>Finland</option><option>Sweden</option><option>Norway</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Tags (multi)</label>
            <select class="form-control" multiple size="3" aria-label="Tags">
              <option selected>design</option><option>engineering</option><option selected>product</option>
              <option>marketing</option><option>sales</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Search</label>
            <div class="input-group">
              <svg class="input-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="7" cy="7" r="5"/><path d="M11 11l3.5 3.5"/></svg>
              <input type="search" class="form-control" placeholder="Search teams, people, projects…" aria-label="Search">
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Selected tags</label>
          <div style="display:flex;gap:6px;flex-wrap:wrap">
            <span class="chip chip-primary">design ×</span>
            <span class="chip chip-blue">product ×</span>
            <span class="chip chip-yellow">priority ×</span>
            <span class="chip">+ add tag</span>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<?php include '../includes/footer.php'; ?>
