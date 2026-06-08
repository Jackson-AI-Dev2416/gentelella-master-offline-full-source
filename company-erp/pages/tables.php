<?php
$pageTitle = 'Tables | Gentelella 2026 v4';
$pageDescription = 'Tables — Tables. Free admin template by Colorlib. 60 pages, 20 chart variants, dark mode, PWA-ready.';
$ogTitle = 'Tables';
$bodyAttributes = 'data-shell="admin" data-page="tables" data-breadcrumb="Home > Tables"';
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
        <div class="page-pretitle">Data</div>
        <h1 class="page-title">Customers</h1>
      </div>
      <div class="page-actions">
        <button class="btn btn-outline">Export</button>
        <button class="btn btn-primary">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 8h8M8 4v8"/></svg>
          Add customer
        </button>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">All customers</div>
        <div class="card-subtitle">Sortable, searchable, paginated.</div>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table" data-datatable data-page-length="10" data-selectable data-export="customers">
        <thead>
          <tr>
            <th data-orderable="false" style="width:32px"><input type="checkbox" style="margin:0" aria-label="Select all rows"></th>
            <th>Name</th>
            <th>Company</th>
            <th>Plan</th>
            <th>Status</th>
            <th>MRR</th>
            <th>Joined</th>
            <th data-orderable="false" style="width:32px"></th>
          </tr>
        </thead>
        <tbody>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--primary)">JD</div><span class="cell-strong">John Doe</span></div></td><td>Acme Corp</td><td><span class="chip">Pro</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$199</td><td>Jan 04, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--azure)">AS</div><span class="cell-strong">Anna Smith</span></div></td><td>Globex Inc</td><td><span class="chip">Business</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$499</td><td>Jan 12, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--purple)">RJ</div><span class="cell-strong">Robert Jones</span></div></td><td>Initech</td><td><span class="chip">Pro</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$199</td><td>Feb 02, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--yellow)">EW</div><span class="cell-strong">Emily Wang</span></div></td><td>Umbrella Co</td><td><span class="chip">Starter</span></td><td><span class="status status-yellow">Pending</span></td><td class="cell-strong">$49</td><td>Feb 09, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--red)">MK</div><span class="cell-strong">Mark Kim</span></div></td><td>Soylent</td><td><span class="chip">Business</span></td><td><span class="status status-red">Inactive</span></td><td class="cell-strong">$0</td><td>Dec 18, 2025</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--green)">SL</div><span class="cell-strong">Sarah Lee</span></div></td><td>Stark Ind.</td><td><span class="chip chip-purple">Enterprise</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$2,499</td><td>Nov 22, 2025</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--blue)">TH</div><span class="cell-strong">Tom Hardy</span></div></td><td>Wayne Tech</td><td><span class="chip">Pro</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$199</td><td>Mar 03, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--purple)">LP</div><span class="cell-strong">Lina Park</span></div></td><td>Cyberdyne</td><td><span class="chip">Starter</span></td><td><span class="status status-yellow">Pending</span></td><td class="cell-strong">$49</td><td>Mar 10, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--primary)">DR</div><span class="cell-strong">Diego Reyes</span></div></td><td>Tyrell Corp</td><td><span class="chip">Pro</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$199</td><td>Mar 14, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--azure)">YT</div><span class="cell-strong">Yuki Tanaka</span></div></td><td>Massive Dyn.</td><td><span class="chip">Business</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$499</td><td>Apr 01, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--yellow)">CH</div><span class="cell-strong">Chris Hill</span></div></td><td>Pied Piper</td><td><span class="chip">Pro</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$199</td><td>Apr 04, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--green)">NV</div><span class="cell-strong">Nina Volkov</span></div></td><td>Hooli</td><td><span class="chip chip-purple">Enterprise</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$2,499</td><td>Apr 09, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--red)">AB</div><span class="cell-strong">Ahmed Bashir</span></div></td><td>Aviato</td><td><span class="chip">Starter</span></td><td><span class="status status-blue">Trial</span></td><td class="cell-strong">$0</td><td>Apr 12, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--purple)">FR</div><span class="cell-strong">Fiona Reilly</span></div></td><td>Vandelay Ind.</td><td><span class="chip">Pro</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$199</td><td>Apr 15, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--blue)">OK</div><span class="cell-strong">Oliver Kane</span></div></td><td>Sterling Cooper</td><td><span class="chip">Business</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$499</td><td>Apr 20, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--primary)">PV</div><span class="cell-strong">Priya Verma</span></div></td><td>Dunder Mifflin</td><td><span class="chip">Pro</span></td><td><span class="status status-yellow">Pending</span></td><td class="cell-strong">$199</td><td>Apr 22, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--yellow)">JM</div><span class="cell-strong">Jamie Morales</span></div></td><td>Wonka Industries</td><td><span class="chip">Starter</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$49</td><td>Apr 24, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--green)">SK</div><span class="cell-strong">Sven Kowalski</span></div></td><td>Gringotts</td><td><span class="chip">Pro</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$199</td><td>Apr 26, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--red)">RC</div><span class="cell-strong">Rachel Chen</span></div></td><td>Massive Dynamic</td><td><span class="chip chip-purple">Enterprise</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$2,499</td><td>Mar 30, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--azure)">EM</div><span class="cell-strong">Ellis Moreau</span></div></td><td>Bluth Co.</td><td><span class="chip">Business</span></td><td><span class="status status-red">Inactive</span></td><td class="cell-strong">$0</td><td>Feb 28, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--purple)">HK</div><span class="cell-strong">Hana Kawasaki</span></div></td><td>Spectre LLC</td><td><span class="chip">Pro</span></td><td><span class="status status-green">Active</span></td><td class="cell-strong">$199</td><td>Feb 17, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
          <tr><td><input type="checkbox" style="margin:0" aria-label="Select row"></td><td><div class="cell-customer"><div class="cell-avatar" style="background:var(--blue)">MV</div><span class="cell-strong">Marco Vega</span></div></td><td>Oceanic Airlines</td><td><span class="chip">Starter</span></td><td><span class="status status-blue">Trial</span></td><td class="cell-strong">$0</td><td>Apr 25, 2026</td><td style="text-align:right"><button class="card-opt-btn" aria-label="Row actions"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1.4"/><circle cx="8" cy="8" r="1.4"/><circle cx="13" cy="8" r="1.4"/></svg></button></td></tr>
        </tbody>
      </table>
    </div>
  </div>

</div>
<?php include '../includes/footer.php'; ?>
