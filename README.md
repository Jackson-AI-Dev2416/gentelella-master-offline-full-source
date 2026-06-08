Running company-erp/ Offline — Technical Guide
Prerequisites
PHP 8.1+ with CLI available. No MySQL, Composer, Node, or internet required to view the UI.
php -v
________________________________________
1. Local PHP Server (Offline Backend Integration)
Start the server
Document root must be company-erp/ (not the repo root).
Git Bash / Linux / macOS:
cd "f:/gentelella-master/company-erp"
php -S 127.0.0.1:8000 -t .
Windows CMD (if not using Bash):
cd /d f:\gentelella-master\company-erp
php -S 127.0.0.1:8000 -t .
Server runs until you press Ctrl+C. Bind to 127.0.0.1 only — no external network exposure.
Optional: router script for cleaner URLs
The project works without this. If you want http://127.0.0.1:8000/dashboard instead of /pages/index.php, create company-erp/router.php:
<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/' || $path === '') {
    require __DIR__ . '/pages/index.php';
    return true;
}
$file = __DIR__ . $path;
if (is_file($file)) return false;
if (is_file(__DIR__ . '/pages' . $path . '.php')) {
    require __DIR__ . '/pages' . $path . '.php';
    return true;
}
http_response_code(404);
echo '404';
return true;
Then start with:
php -S 127.0.0.1:8000 -t . router.php
How routing works (flat HTML → modular PHP)
Before (Vite/static):
production/index.html     →  /production/index.html
production/inbox.html     →  /production/inbox.html
Now (PHP modular):
company-erp/
├── index.php              →  redirect to pages/index.php
├── includes/              →  layout partials (not directly browsed)
├── pages/
│   ├── index.php          →  dashboard
│   ├── inbox.php
│   └── …
└── assets/                →  CSS/JS/fonts
Request flow for http://127.0.0.1:8000/pages/inbox.php:
1. PHP executes pages/inbox.php
2. $pageTitle, $layout, etc. are set
3. include '../includes/header.php'   →  <head>, CSS, opens <body>
4. include '../includes/sidebar.php'  →  <aside> (if $showSidebar = true)
5. [page-specific HTML: topbar + <main> content]
6. include '../includes/footer.php'   →  footer, </main>, </body></html>
Sidebar link resolution — links are sibling-relative inside pages/:
<a class="nav-sublink" href="index.php">Operations</a>
<a class="nav-link" href="inbox.php">Inbox</a>
Current URL	Click target	Resolves to
…/pages/index.php	inbox.php	…/pages/inbox.php
…/pages/inbox.php	settings.php	…/pages/settings.php
…/pages/login.php	index.php	…/pages/index.php
Asset resolution from any pages/*.php file:
Reference in PHP/HTML	Resolves to
../assets/css/main-v4-DDS6x4g-.css	company-erp/assets/css/…
../assets/js/main-v4-B6yNB2D_.js	company-erp/assets/js/…
../images/favicon.svg	company-erp/images/…
../includes/header.php	PHP include (server-side only)
Layout modes:
$layout	$showSidebar	Example pages
admin	true	index.php, inbox.php, settings.php
standalone	false	login.php, page_404.php, landing.php
Database placeholder (when you add real backend)
company-erp/config/database.php is not loaded automatically yet. When you wire PDO:
<?php
$config = require __DIR__ . '/../config/database.php';
$pdo = new PDO(
    "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}",
    $config['username'],
    $config['password'],
    $config['options']
);
Put that in a new includes/bootstrap.php and require it from header.php before session_start().
________________________________________
2. Open the Dashboard & Use It for Active Development
Exact browser URLs
Page	URL
Main dashboard (recommended)	http://127.0.0.1:8000/pages/index.php
Root redirect	http://127.0.0.1:8000/
Login (no sidebar)	http://127.0.0.1:8000/pages/login.php
UI component reference	http://127.0.0.1:8000/pages/general_elements.php
Form patterns	http://127.0.0.1:8000/pages/form.php
Data tables	http://127.0.0.1:8000/pages/tables_dynamic.php
Charts	http://127.0.0.1:8000/pages/echarts.php
Playground (live markup)	http://127.0.0.1:8000/pages/playground.php
Verify offline (optional)
1.	Start PHP server (commands above).
2.	In Chrome/Edge: DevTools → Network → check Offline.
3.	Reload http://127.0.0.1:8000/pages/index.php — assets should still load from 127.0.0.1:8000.
________________________________________
Practical dev workflow: reference tab + production coding
Setup — two-pane workflow:
┌─────────────────────────────────┬──────────────────────────────────┐
│  TAB A: Reference (company-erp) │  TAB B / IDE: Your production app  │
│  http://127.0.0.1:8000/pages/   │  e.g. /var/www/html/erp/         │
│  index.php                      │  your real PHP modules           │
└─────────────────────────────────┴──────────────────────────────────┘
Step 1 — Keep reference server running:
cd "f:/gentelella-master/company-erp"
php -S 127.0.0.1:8000 -t .
Step 2 — Open reference pages by feature:
Building…	Open in Tab A
Dashboard widgets	pages/index.php, pages/widgets.php
CRUD tables	pages/tables_dynamic.php, pages/user_management.php
Forms	pages/form.php, pages/form_validation.php
Auth screens	pages/login.php, pages/verify_2fa.php
Step 3 — Extract markup from a reference page
Open e.g. company-erp/pages/orders.php. The copyable UI is only the block between the includes:
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
<!-- ▼ COPY FROM HERE ▼ -->
<header class="topbar">…</header>
<main id="main-content" …>
  <div class="page-wrapper">
    …your target UI…
  </div>
<!-- ▲ COPY TO HERE (before footer include) ▲ -->
<?php include '../includes/footer.php'; ?>
Do not copy the sidebar/topbar/footer if your production app already has its own includes/.
Step 4 — Port into production PHP
Example production file your-erp/modules/orders/list.php:
<?php
$pageTitle = 'Orders | Company ERP';
$bodyAttributes = 'data-shell="admin" data-page="orders" data-breadcrumb="Home > Orders"';
$showSidebar = true;
$layout = 'admin';
$extraHead = <<<'ERP_HEAD'
<script type="module" crossorigin src="../assets/js/rolldown-runtime-C3q591Jg.js"></script>
<script type="module" crossorigin src="../assets/js/toast-B4i_AtY-.js"></script>
<script type="module" crossorigin src="../assets/js/main-v4-B6yNB2D_.js"></script>
<script type="module" crossorigin src="../assets/js/orders-KXQaiPln.js"></script>
ERP_HEAD;
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>
<!-- pasted page-wrapper content from company-erp/pages/orders.php -->
<?php include __DIR__ . '/../../includes/footer.php'; ?>
Step 5 — Copy assets once into production
# One-time asset sync from reference → production tree
cp -r "f:/gentelella-master/company-erp/assets" "/path/to/your-erp/"
cp -r "f:/gentelella-master/company-erp/images" "/path/to/your-erp/"
cp    "f:/gentelella-master/company-erp/includes/header.php"  "/path/to/your-erp/includes/"
cp    "f:/gentelella-master/company-erp/includes/sidebar.php" "/path/to/your-erp/includes/"
cp    "f:/gentelella-master/company-erp/includes/footer.php"  "/path/to/your-erp/includes/"
Adjust ../assets/ paths in header.php if your production folder depth differs.
Step 6 — Use browser DevTools on Tab A
1.	Right-click a component (stat card, table row, modal trigger) → Inspect.
2.	Copy the relevant HTML from Elements panel.
3.	Paste into your production PHP; replace static demo data with <?= htmlspecialchars($row['field']) ?> etc.
Step 7 — Use Playground for isolated components
http://127.0.0.1:8000/pages/playground.php — component gallery with copy-friendly markup. Good for buttons, badges, alerts, toasts without full-page noise.
________________________________________
Quick reference: file map for development
Task	File to edit / open
Global <head>, CSS, session	company-erp/includes/header.php
Navigation menu	company-erp/includes/sidebar.php
Footer + </main> close	company-erp/includes/footer.php
Page content	company-erp/pages/<slug>.php
MySQL config	company-erp/config/database.php
Main stylesheet	company-erp/assets/css/main-v4-DDS6x4g-.css
Shell JS (theme, sidebar, ⌘K)	company-erp/assets/js/main-v4-B6yNB2D_.js
________________________________________
One-liner to start and open dashboard
Git Bash on Windows:
cd "f:/gentelella-master/company-erp" && php -S 127.0.0.1:8000 -t . &
start "" "http://127.0.0.1:8000/pages/index.php"
(start is Windows-specific; on macOS use open, on Linux use xdg-open.)
That gives you a live, fully offline Gentelella reference at http://127.0.0.1:8000/pages/index.php while you build your production ERP alongside it.

