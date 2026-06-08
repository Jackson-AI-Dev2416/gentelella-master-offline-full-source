<?php
$pageTitle = 'Other charts | Gentelella 2026 v4';
$pageDescription = 'Other charts — Charts > Other. Free admin template by Colorlib. 60 pages, 20 chart variants, dark mode, PWA-ready.';
$ogTitle = 'Other charts';
$bodyAttributes = 'data-shell="admin" data-page="other-charts" data-breadcrumb="Home > Charts > Other"';
$showSidebar = true;
$layout = 'admin';
$fontStylesheet = 'google-fonts-inter-300-700.css';
$extraStylesheets = [];
$extraHead = <<<'ERP_HEAD'
<script type="module" crossorigin src="../assets/js/other_charts-BDg3yIf8.js"></script>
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
        <div class="page-pretitle">Visualisations</div>
        <h1 class="page-title">Misc visualizations</h1>
      </div>
    </div>
  </div>

  <div class="row col-3">
    <!-- Vertical bar gauges -->
    <div class="card">
      <div class="card-header"><div class="card-title">Quota usage</div></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:14px">
        <div>
          <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted);margin-bottom:4px"><span>Storage</span><span class="cell-strong">68%</span></div>
          <div class="progress-thin" style="height:6px"><div class="bar" style="width:68%;background:var(--primary)"></div></div>
        </div>
        <div>
          <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted);margin-bottom:4px"><span>Bandwidth</span><span class="cell-strong">42%</span></div>
          <div class="progress-thin" style="height:6px"><div class="bar" style="width:42%;background:var(--azure)"></div></div>
        </div>
        <div>
          <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted);margin-bottom:4px"><span>API calls</span><span class="cell-strong">87%</span></div>
          <div class="progress-thin" style="height:6px"><div class="bar" style="width:87%;background:var(--yellow)"></div></div>
        </div>
        <div>
          <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted);margin-bottom:4px"><span>Seats</span><span class="cell-strong">94%</span></div>
          <div class="progress-thin" style="height:6px"><div class="bar" style="width:94%;background:var(--red)"></div></div>
        </div>
      </div>
    </div>

    <!-- Stacked storage -->
    <div class="card">
      <div class="card-header"><div class="card-title">Storage breakdown</div></div>
      <div class="card-body">
        <div class="storage-bar" style="height:12px">
          <div style="width:42%;background:var(--primary)"></div>
          <div style="width:18%;background:var(--azure)"></div>
          <div style="width:12%;background:var(--yellow)"></div>
          <div style="width:13%;background:var(--purple)"></div>
        </div>
        <div class="storage-legend">
          <div class="storage-legend-item"><span class="dot" style="background:var(--primary)"></span> Documents <span class="val">3.4 GB</span></div>
          <div class="storage-legend-item"><span class="dot" style="background:var(--azure)"></span> Images <span class="val">1.4 GB</span></div>
          <div class="storage-legend-item"><span class="dot" style="background:var(--yellow)"></span> Videos <span class="val">1.0 GB</span></div>
          <div class="storage-legend-item"><span class="dot" style="background:var(--purple)"></span> Other <span class="val">1.0 GB</span></div>
        </div>
      </div>
    </div>

    <!-- Donut -->
    <div class="card">
      <div class="card-header"><div class="card-title">Browsers</div></div>
      <div class="card-body">
        <div class="donut-block">
          <div class="donut-svg">
            <div data-chart="browsers" style="width:100%;height:100%"></div>
            <div class="donut-center-label"><div class="num">62%</div><div class="sub">chrome</div></div>
          </div>
          <div class="donut-legend">
            <div class="donut-legend-item"><span class="dot" style="background:var(--primary)"></span> Chrome <span class="pct">62%</span></div>
            <div class="donut-legend-item"><span class="dot" style="background:var(--azure)"></span> Safari <span class="pct">25%</span></div>
            <div class="donut-legend-item"><span class="dot" style="background:var(--yellow)"></span> Firefox <span class="pct">13%</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div class="card-title">Activity heatmap</div></div>
      <div class="card-body">
        <div id="heatmap" style="display:grid;grid-template-columns:repeat(20,1fr);gap:3px;font-size:0"></div>
        <div style="display:flex;justify-content:space-between;margin-top:10px;font-size:11px;color:var(--text-muted)">
          <span>Less</span>
          <div style="display:flex;gap:3px">
            <span style="width:10px;height:10px;background:var(--border-color-light);border-radius:2px"></span>
            <span style="width:10px;height:10px;background:rgba(26,187,156,0.25);border-radius:2px"></span>
            <span style="width:10px;height:10px;background:rgba(26,187,156,0.5);border-radius:2px"></span>
            <span style="width:10px;height:10px;background:rgba(26,187,156,0.75);border-radius:2px"></span>
            <span style="width:10px;height:10px;background:var(--primary);border-radius:2px"></span>
          </div>
          <span>More</span>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><div class="card-title">KPI tiles</div></div>
      <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
          <div style="background:var(--primary-lt);padding:14px;border-radius:var(--radius)">
            <div style="font-size:11px;color:var(--primary);font-weight:600;text-transform:uppercase;letter-spacing:.4px">Revenue</div>
            <div style="font-size:22px;font-weight:600;color:var(--text);letter-spacing:-.5px">$24,567</div>
            <div style="font-size:11.5px;color:var(--green)">↑ 18% MoM</div>
          </div>
          <div style="background:var(--blue-lt);padding:14px;border-radius:var(--radius)">
            <div style="font-size:11px;color:var(--blue);font-weight:600;text-transform:uppercase;letter-spacing:.4px">Users</div>
            <div style="font-size:22px;font-weight:600;color:var(--text);letter-spacing:-.5px">8,432</div>
            <div style="font-size:11.5px;color:var(--green)">↑ 14% WoW</div>
          </div>
          <div style="background:var(--yellow-lt);padding:14px;border-radius:var(--radius)">
            <div style="font-size:11px;color:#b45309;font-weight:600;text-transform:uppercase;letter-spacing:.4px">Orders</div>
            <div style="font-size:22px;font-weight:600;color:var(--text);letter-spacing:-.5px">1,240</div>
            <div style="font-size:11.5px;color:var(--red)">↓ 3%</div>
          </div>
          <div style="background:var(--purple-lt);padding:14px;border-radius:var(--radius)">
            <div style="font-size:11px;color:var(--purple);font-weight:600;text-transform:uppercase;letter-spacing:.4px">CTR</div>
            <div style="font-size:22px;font-weight:600;color:var(--text);letter-spacing:-.5px">4.2%</div>
            <div style="font-size:11.5px;color:var(--green)">↑ 0.4pp</div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<?php include '../includes/footer.php'; ?>
