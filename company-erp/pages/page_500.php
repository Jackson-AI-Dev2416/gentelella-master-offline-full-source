<?php
$pageTitle = 'Server error | Gentelella 2026 v4';
$pageDescription = 'Gentelella v4 — free admin dashboard template. 60 pages, 20 chart variants, vanilla JS, no Bootstrap, no jQuery. By Colorlib.';
$ogTitle = 'Server error';
$bodyAttributes = '';
$showSidebar = false;
$layout = 'standalone';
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
<div class="error-page">
  <div class="error-content">
    <div class="error-code">500</div>
    <div class="error-title">Something went wrong</div>
    <div class="error-message">
      We hit an unexpected error on our end. Our team has been notified.
      Try refreshing the page in a moment, or head back to the dashboard.
    </div>
    <div class="error-actions">
      <a href="index.php" class="btn btn-primary">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 2L2 7v7h12V7L8 2z"/><path d="M6 14V9h4v5"/></svg>
        Back to dashboard
      </a>
      <a href="javascript:location.reload()" class="btn btn-outline">↻ Try again</a>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
