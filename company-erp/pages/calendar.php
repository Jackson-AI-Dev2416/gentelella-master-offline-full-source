<?php
$pageTitle = 'Calendar | Gentelella 2026 v4';
$pageDescription = 'Calendar — Calendar. Free admin template by Colorlib. 60 pages, 20 chart variants, dark mode, PWA-ready.';
$ogTitle = 'Calendar';
$bodyAttributes = 'data-shell="admin" data-page="calendar" data-breadcrumb="Home > Calendar"';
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
        <div class="page-pretitle">Schedule</div>
        <h1 class="page-title">Calendar</h1>
      </div>
      <div class="page-actions">
        <button class="btn btn-outline">Today</button>
        <button class="btn btn-primary">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 8h8M8 4v8"/></svg>
          New event
        </button>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="calendar-toolbar">
      <div class="nav-btns">
        <button class="card-opt-btn" aria-label="Previous month"><svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 3L5 7l4 4"/></svg></button>
        <button class="card-opt-btn" aria-label="Next month"><svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 3l4 4-4 4"/></svg></button>
      </div>
      <div class="calendar-month">April 2026</div>
      <div class="spacer"></div>
      <div class="chart-tabs">
        <button class="chart-tab">Month</button>
        <button class="chart-tab active">Week</button>
        <button class="chart-tab">Day</button>
      </div>
    </div>
    <div class="calendar-grid">
      <div class="dow">Mon</div><div class="dow">Tue</div><div class="dow">Wed</div><div class="dow">Thu</div><div class="dow">Fri</div><div class="dow">Sat</div><div class="dow">Sun</div>

      <div class="calendar-day muted"><span class="day-num">30</span></div>
      <div class="calendar-day muted"><span class="day-num">31</span></div>
      <div class="calendar-day"><span class="day-num">1</span><span class="calendar-event">Standup 9am</span></div>
      <div class="calendar-day"><span class="day-num">2</span></div>
      <div class="calendar-day"><span class="day-num">3</span><span class="calendar-event blue">Design review</span></div>
      <div class="calendar-day"><span class="day-num">4</span></div>
      <div class="calendar-day muted"><span class="day-num">5</span></div>

      <div class="calendar-day"><span class="day-num">6</span><span class="calendar-event">1:1 with Sara</span></div>
      <div class="calendar-day"><span class="day-num">7</span><span class="calendar-event yellow">Q2 Planning</span><span class="calendar-event">Lunch demo</span></div>
      <div class="calendar-day"><span class="day-num">8</span></div>
      <div class="calendar-day"><span class="day-num">9</span><span class="calendar-event purple">All-hands</span></div>
      <div class="calendar-day"><span class="day-num">10</span></div>
      <div class="calendar-day"><span class="day-num">11</span><span class="calendar-event red">Launch deadline</span></div>
      <div class="calendar-day muted"><span class="day-num">12</span></div>

      <div class="calendar-day"><span class="day-num">13</span></div>
      <div class="calendar-day"><span class="day-num">14</span><span class="calendar-event">Standup 9am</span></div>
      <div class="calendar-day"><span class="day-num">15</span><span class="calendar-event blue">Customer call</span></div>
      <div class="calendar-day"><span class="day-num">16</span></div>
      <div class="calendar-day"><span class="day-num">17</span><span class="calendar-event">Design review</span></div>
      <div class="calendar-day"><span class="day-num">18</span><span class="calendar-event yellow">Vendor demo</span></div>
      <div class="calendar-day muted"><span class="day-num">19</span></div>

      <div class="calendar-day"><span class="day-num">20</span></div>
      <div class="calendar-day"><span class="day-num">21</span></div>
      <div class="calendar-day"><span class="day-num">22</span><span class="calendar-event purple">Quarterly review</span></div>
      <div class="calendar-day"><span class="day-num">23</span></div>
      <div class="calendar-day"><span class="day-num">24</span><span class="calendar-event red">Code freeze</span></div>
      <div class="calendar-day"><span class="day-num">25</span></div>
      <div class="calendar-day muted"><span class="day-num">26</span></div>

      <div class="calendar-day today"><span class="day-num">27</span><span class="calendar-event">Standup 9am</span><span class="calendar-event blue">Sprint planning</span></div>
      <div class="calendar-day"><span class="day-num">28</span></div>
      <div class="calendar-day"><span class="day-num">29</span><span class="calendar-event">1:1 with Aigars</span></div>
      <div class="calendar-day"><span class="day-num">30</span><span class="calendar-event yellow">Release v4.0</span></div>
      <div class="calendar-day muted"><span class="day-num">1</span></div>
      <div class="calendar-day muted"><span class="day-num">2</span></div>
      <div class="calendar-day muted"><span class="day-num">3</span></div>
    </div>
  </div>

</div>
<?php include '../includes/footer.php'; ?>
