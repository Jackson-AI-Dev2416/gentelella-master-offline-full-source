<?php
$pageTitle = 'Invoice | Gentelella 2026 v4';
$pageDescription = 'Invoice — Invoice. Free admin template by Colorlib. 60 pages, 20 chart variants, dark mode, PWA-ready.';
$ogTitle = 'Invoice';
$bodyAttributes = 'data-shell="admin" data-page="invoice" data-breadcrumb="Home > Invoice"';
$showSidebar = true;
$layout = 'admin';
$fontStylesheet = 'google-fonts-inter-300-700.css';
$extraStylesheets = [];
$extraHead = <<<'ERP_HEAD'
<script type="module" crossorigin src="../assets/js/invoice-mfFXxErp.js"></script>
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
        <div class="page-pretitle">Billing</div>
        <h1 class="page-title">Invoice <span style="font-weight:500;color:var(--text-muted)">#INV-04812</span></h1>
      </div>
      <div class="page-actions">
        <span id="status-pill" class="status status-yellow" style="margin-right:8px">Pending</span>
        <button class="btn btn-outline" id="mark-paid-btn">Mark as paid</button>
        <button class="btn btn-outline" onclick="window.print()">Print</button>
        <button class="btn btn-primary">Download PDF</button>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="invoice" id="invoice-doc">
      <div class="invoice-header">
        <div>
          <h2>Invoice</h2>
          <div class="invoice-meta">
            #INV-04812 · Issued <strong>Apr 24, 2026</strong> · Due <strong>May 24, 2026</strong>
          </div>
        </div>
        <div style="text-align:right">
          <div style="display:inline-flex;align-items:center;gap:8px">
            <div class="brand-icon" style="width:32px;height:32px">G</div>
            <div style="font-size:16px;font-weight:600;color:var(--text)">Gentelella Inc.</div>
          </div>
          <div style="font-size:11.5px;color:var(--text-muted);margin-top:6px">
            123 Admin St, Suite 4<br>
            Riga, LV-1010<br>
            billing@gentelella.com
          </div>
        </div>
      </div>

      <div class="invoice-grid">
        <div>
          <h4>Billed to</h4>
          <p>
            <strong>Acme Corporation</strong><br>
            Attn: John Doe<br>
            456 Customer Ave<br>
            San Francisco, CA 94105<br>
            VAT: US-12345678
          </p>
        </div>
        <div>
          <h4>Pay to</h4>
          <p>
            <strong>Bank of Latvia</strong><br>
            IBAN: LV80 BANK 1234 5678 9012 3<br>
            SWIFT: BLATLV2X<br>
            Reference: INV-04812
          </p>
        </div>
      </div>

      <!-- Editable line items -->
      <div class="invoice-editor" id="invoice-editor">
        <div class="invoice-editor-header">
          <div>Description</div>
          <div style="text-align:right">Qty</div>
          <div style="text-align:right">Rate</div>
          <div style="text-align:right">Amount</div>
          <div></div>
        </div>
        <div id="line-items"></div>
        <button type="button" class="btn btn-outline btn-sm" id="add-line" style="margin-top:10px">
          <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 4v8M4 8h8"/></svg>
          Add line item
        </button>
      </div>

      <!-- Totals (editable discount + tax) -->
      <div class="invoice-totals invoice-totals-editable">
        <table>
          <tr>
            <td>Subtotal</td>
            <td id="t-subtotal">$0.00</td>
          </tr>
          <tr>
            <td>
              Discount
              <input type="number" class="totals-input" id="t-discount" aria-label="Discount percent" value="10" min="0" max="100" step="0.5">
              <span style="color:var(--text-muted)">%</span>
            </td>
            <td id="t-discount-amount">−$0.00</td>
          </tr>
          <tr>
            <td>
              VAT
              <input type="number" class="totals-input" id="t-tax" aria-label="Tax percent" value="21" min="0" max="100" step="0.5">
              <span style="color:var(--text-muted)">%</span>
            </td>
            <td id="t-tax-amount">$0.00</td>
          </tr>
          <tr class="grand">
            <td>Total due</td>
            <td id="t-grand">$0.00</td>
          </tr>
        </table>
      </div>

      <!-- Payment timeline -->
      <div class="invoice-payment-status" id="payment-status">
        <div class="ips-step done">
          <div class="ips-dot"></div>
          <div class="ips-label">
            <div class="ips-title">Issued</div>
            <div class="ips-time">Apr 24, 2026</div>
          </div>
        </div>
        <div class="ips-step done">
          <div class="ips-dot"></div>
          <div class="ips-label">
            <div class="ips-title">Sent to client</div>
            <div class="ips-time">Apr 24, 2026 · 14:32</div>
          </div>
        </div>
        <div class="ips-step active">
          <div class="ips-dot"></div>
          <div class="ips-label">
            <div class="ips-title">Awaiting payment</div>
            <div class="ips-time">Due May 24, 2026 · 21 days remaining</div>
          </div>
        </div>
        <div class="ips-step" id="ips-paid">
          <div class="ips-dot"></div>
          <div class="ips-label">
            <div class="ips-title">Paid</div>
            <div class="ips-time">—</div>
          </div>
        </div>
      </div>

      <div style="margin-top:24px;padding-top:16px;border-top:1px solid var(--border-color-light);font-size:11.5px;color:var(--text-muted);line-height:1.5">
        <strong style="color:var(--text)">Payment terms:</strong> Net 30. Late payments incur 1.5% monthly interest.<br>
        Questions? Email <a href="mailto:billing@gentelella.com">billing@gentelella.com</a>.
      </div>
    </div>
  </div>

</div>
<?php include '../includes/footer.php'; ?>
