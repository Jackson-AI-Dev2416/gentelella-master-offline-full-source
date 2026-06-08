<?php
$pageTitle = 'ECharts | Gentelella 2026 v4';
$pageDescription = 'ECharts — Charts > ECharts. Free admin template by Colorlib. 60 pages, 20 chart variants, dark mode, PWA-ready.';
$ogTitle = 'ECharts';
$bodyAttributes = 'data-shell="admin" data-page="echarts" data-breadcrumb="Home > Charts > ECharts"';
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
        <div class="page-pretitle">Visualisations</div>
        <h1 class="page-title">ECharts gallery</h1>
      </div>
      <div class="page-actions">
        <a class="btn btn-outline" href="chartjs.php">Chart cards</a>
        <a class="btn btn-outline" href="other_charts.php">SVG charts</a>
      </div>
    </div>
  </div>

  <!-- Time series row -->
  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div><div class="card-title">Revenue trend</div><div class="card-subtitle">12-month area</div></div></div>
      <div class="chart-area" style="height:260px"><div data-chart="revenue-line" style="width:100%;height:100%"></div></div>
    </div>
    <div class="card">
      <div class="card-header"><div><div class="card-title">Plan growth</div><div class="card-subtitle">Stacked area</div></div></div>
      <div class="chart-area" style="height:260px"><div data-chart="stacked-area" style="width:100%;height:100%"></div></div>
    </div>
  </div>

  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div><div class="card-title">Sessions & page views</div><div class="card-subtitle">Multi-series with dashed comparison</div></div></div>
      <div class="chart-area" style="height:260px"><div data-chart="dashboard-network" style="width:100%;height:100%"></div></div>
    </div>
    <div class="card">
      <div class="card-header"><div><div class="card-title">Stock OHLC</div><div class="card-subtitle">Candlestick · 14 sessions</div></div></div>
      <div class="chart-area" style="height:260px"><div data-chart="candlestick" style="width:100%;height:100%"></div></div>
    </div>
  </div>

  <!-- Categorical row -->
  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div><div class="card-title">Sales by channel</div><div class="card-subtitle">Vertical bar with categorical colors</div></div></div>
      <div class="chart-area" style="height:260px"><div data-chart="sales-bar" style="width:100%;height:100%"></div></div>
    </div>
    <div class="card">
      <div class="card-header"><div><div class="card-title">Top countries</div><div class="card-subtitle">Horizontal bar · users by country</div></div></div>
      <div class="chart-area" style="height:260px"><div data-chart="horizontal-bar" style="width:100%;height:100%"></div></div>
    </div>
  </div>

  <!-- Mixed + scatter row -->
  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div><div class="card-title">Orders & AOV</div><div class="card-subtitle">Bar with secondary-axis line</div></div></div>
      <div class="chart-area" style="height:280px"><div data-chart="mixed-bar-line" style="width:100%;height:100%"></div></div>
    </div>
    <div class="card">
      <div class="card-header"><div><div class="card-title">Engagement vs retention</div><div class="card-subtitle">Bubble plot · size = MAU</div></div></div>
      <div class="chart-area" style="height:280px"><div data-chart="scatter" style="width:100%;height:100%"></div></div>
    </div>
  </div>

  <!-- Comparison + funnel row -->
  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div><div class="card-title">v3 vs v4</div><div class="card-subtitle">6-axis radar comparison</div></div></div>
      <div class="chart-area" style="height:300px"><div data-chart="radar" style="width:100%;height:100%"></div></div>
    </div>
    <div class="card">
      <div class="card-header"><div><div class="card-title">Conversion funnel</div><div class="card-subtitle">Visitor → Paid stages</div></div></div>
      <div class="chart-area" style="height:300px"><div data-chart="funnel" style="width:100%;height:100%"></div></div>
    </div>
  </div>

  <!-- Heatmap + Gauge -->
  <div class="row col-3">
    <div class="card" style="grid-column: span 2">
      <div class="card-header"><div><div class="card-title">Activity heatmap</div><div class="card-subtitle">Events by hour and day-of-week</div></div></div>
      <div class="chart-area" style="height:240px"><div data-chart="heatmap" style="width:100%;height:100%"></div></div>
    </div>
    <div class="card">
      <div class="card-header"><div><div class="card-title">Quarterly target</div><div class="card-subtitle">Gauge · 78% of goal</div></div></div>
      <div class="chart-area" style="height:240px"><div data-chart="gauge" style="width:100%;height:100%"></div></div>
    </div>
  </div>

  <!-- Donuts + polar -->
  <div class="row col-3">
    <div class="card">
      <div class="card-header"><div><div class="card-title">Traffic sources</div><div class="card-subtitle">Donut with legend</div></div></div>
      <div class="card-body">
        <div class="donut-block">
          <div class="donut-svg" style="width:160px;height:160px">
            <div data-chart="traffic-donut" style="width:100%;height:100%"></div>
            <div class="donut-center-label"><div class="num">42k</div><div class="sub">visits</div></div>
          </div>
          <div class="donut-legend">
            <div class="donut-legend-item"><span class="dot" style="background:var(--primary)"></span> Organic <span class="pct">40%</span></div>
            <div class="donut-legend-item"><span class="dot" style="background:var(--azure)"></span> Direct <span class="pct">20%</span></div>
            <div class="donut-legend-item"><span class="dot" style="background:var(--yellow)"></span> Referral <span class="pct">15%</span></div>
            <div class="donut-legend-item"><span class="dot" style="background:var(--purple)"></span> Social <span class="pct">12%</span></div>
            <div class="donut-legend-item"><span class="dot" style="background:var(--green)"></span> Email <span class="pct">13%</span></div>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><div><div class="card-title">Devices</div><div class="card-subtitle">Donut</div></div></div>
      <div class="card-body">
        <div class="donut-block">
          <div class="donut-svg" style="width:160px;height:160px">
            <div data-chart="device-usage" style="width:100%;height:100%"></div>
            <div class="donut-center-label"><div class="num">55%</div><div class="sub">mobile</div></div>
          </div>
          <div class="donut-legend">
            <div class="donut-legend-item"><span class="dot" style="background:var(--primary)"></span> iOS <span class="pct">30%</span></div>
            <div class="donut-legend-item"><span class="dot" style="background:var(--azure)"></span> Android <span class="pct">25%</span></div>
            <div class="donut-legend-item"><span class="dot" style="background:var(--yellow)"></span> Desktop <span class="pct">20%</span></div>
            <div class="donut-legend-item"><span class="dot" style="background:var(--purple)"></span> Tablet <span class="pct">15%</span></div>
            <div class="donut-legend-item"><span class="dot" style="background:var(--red)"></span> Other <span class="pct">10%</span></div>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><div><div class="card-title">Monthly mix</div><div class="card-subtitle">Polar bar</div></div></div>
      <div class="chart-area" style="height:240px"><div data-chart="polar-bar" style="width:100%;height:100%"></div></div>
    </div>
  </div>

  <!-- Footer note -->
  <div class="row col-1">
    <div class="card">
      <div class="card-body" style="font-size:12.5px;color:var(--text-secondary);line-height:1.6">
        All charts on this page are real <a href="echarts.php">Apache ECharts</a> instances using <code style="font-family:var(--font-mono);font-size:11.5px;background:var(--bg-surface-secondary);padding:1px 5px;border-radius:3px">data-chart="…"</code> attributes. Colors come straight from the v4 design tokens, so changing <code style="font-family:var(--font-mono);font-size:11.5px;background:var(--bg-surface-secondary);padding:1px 5px;border-radius:3px">--primary</code> in <code style="font-family:var(--font-mono);font-size:11.5px;background:var(--bg-surface-secondary);padding:1px 5px;border-radius:3px">_tokens.scss</code> restyles every chart automatically. ECharts is dynamically imported so pages without charts skip the ~360 KB.
      </div>
    </div>
  </div>

</div>
<?php include '../includes/footer.php'; ?>
