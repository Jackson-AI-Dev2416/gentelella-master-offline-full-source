/**
 * Steps 2+3: Build company-erp/ PHP framework and migrate dist HTML pages.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const ROOT = path.resolve(__dirname, '..');
const DIST = path.join(ROOT, 'dist', 'production');
const ERP = path.join(ROOT, 'company-erp');

const DIRS = [
  'assets/css',
  'assets/js',
  'assets/fonts',
  'assets/images',
  'config',
  'includes',
  'pages',
  'images',
];

function ensureDir(p) {
  fs.mkdirSync(p, { recursive: true });
}

function copyFile(src, dest) {
  ensureDir(path.dirname(dest));
  fs.copyFileSync(src, dest);
}

function copyDir(src, dest) {
  if (!fs.existsSync(src)) return;
  ensureDir(dest);
  for (const entry of fs.readdirSync(src, { withFileTypes: true })) {
    const s = path.join(src, entry.name);
    const d = path.join(dest, entry.name);
    if (entry.isDirectory()) copyDir(s, d);
    else copyFile(s, d);
  }
}

function rewriteLinks(html) {
  return html
    .replace(/href="([^"]+)\.html"/g, 'href="$1.php"')
    .replace(/href='([^']+)\.html'/g, "href='$1.php'")
    .replace(/window\.location\.href='([^']+)\.html'/g, "window.location.href='$1.php'")
    .replace(/window\.location\.href="([^"]+)\.html"/g, 'window.location.href="$1.php"');
}

function extractBetween(html, startMarker, endMarker) {
  const start = html.indexOf(startMarker);
  if (start === -1) return '';
  const end = html.indexOf(endMarker, start + startMarker.length);
  if (end === -1) return '';
  return html.slice(start, end);
}

function extractSidebar(html) {
  const m = html.match(/<aside class="sidebar"[\s\S]*?<\/aside>/);
  return m ? m[0] : '';
}

function extractAdminContent(html) {
  const topbar = html.indexOf('<header class="topbar">');
  const footer = html.indexOf('<footer class="footer">');
  if (topbar === -1 || footer === -1) return '';
  return html.slice(topbar, footer).trim();
}

function extractBodyInner(html) {
  const open = html.match(/<body[^>]*>/i);
  if (!open) return '';
  const start = html.indexOf(open[0]) + open[0].length;
  const end = html.indexOf('</body>', start);
  return html.slice(start, end).trim();
}

function extractBodyAttrs(html) {
  const idx = html.indexOf('<body');
  if (idx === -1) return '';
  let i = idx + 5;
  let inQuote = null;
  while (i < html.length) {
    const ch = html[i];
    if (inQuote) {
      if (ch === inQuote) inQuote = null;
      i += 1;
      continue;
    }
    if (ch === '"' || ch === "'") {
      inQuote = ch;
      i += 1;
      continue;
    }
    if (ch === '>') break;
    i += 1;
  }
  return html.slice(idx + 5, i).trim();
}

function parseHeadMeta(html) {
  const title = (html.match(/<title>([^<]*)<\/title>/i) || [])[1] || 'Gentelella';
  const desc =
    (html.match(/<meta name="description" content="([^"]*)"/i) || [])[1] || '';
  const ogTitle = (html.match(/<meta property="og:title" content="([^"]*)"/i) || [])[1] || title;
  const bodyOpen = extractBodyAttrs(html);
  const uses800 = html.includes('wght@300;400;500;600;700;800');
  const hasLeaflet = html.includes('leaflet.css');

  const headInner = html.match(/<head>([\s\S]*?)<\/head>/i)?.[1] || '';
  const viteBlock = [];
  for (const line of headInner.split('\n')) {
    if (line.includes('type="module"') || line.includes('modulepreload')) {
      viteBlock.push(line.trim());
    }
  }

  return { title, desc, ogTitle, bodyOpen, uses800, hasLeaflet, viteBlock };
}

function localizeAssetPaths(fragment) {
  return fragment
    .replace(/src="\/js\//g, 'src="../assets/js/')
    .replace(/href="\/js\//g, 'href="../assets/js/')
    .replace(/href="\/assets\//g, 'href="../assets/css/')
    .replace(/href="\/images\//g, 'href="../images/')
    .replace(/href="\/site\.webmanifest"/g, 'href="../site.webmanifest"');
}

// --- 1. Directory structure + assets ---
for (const d of DIRS) ensureDir(path.join(ERP, d));

copyDir(path.join(ROOT, 'public', 'assets', 'css'), path.join(ERP, 'assets', 'css'));
copyDir(path.join(ROOT, 'public', 'assets', 'fonts'), path.join(ERP, 'assets', 'fonts'));
copyDir(path.join(ROOT, 'public', 'assets', 'images'), path.join(ERP, 'assets', 'images'));

const distCssDir = path.join(ROOT, 'dist', 'assets');
if (fs.existsSync(distCssDir)) {
  for (const f of fs.readdirSync(distCssDir)) {
    if (f.endsWith('.css')) copyFile(path.join(distCssDir, f), path.join(ERP, 'assets', 'css', f));
  }
}

const distJsDir = path.join(ROOT, 'dist', 'js');
if (fs.existsSync(distJsDir)) {
  for (const f of fs.readdirSync(distJsDir)) {
    if (f.endsWith('.js') && !f.endsWith('.map')) {
      copyFile(path.join(distJsDir, f), path.join(ERP, 'assets', 'js', f));
    }
  }
}

copyDir(path.join(ROOT, 'dist', 'images'), path.join(ERP, 'images'));
if (fs.existsSync(path.join(ROOT, 'dist', 'site.webmanifest'))) {
  copyFile(path.join(ROOT, 'dist', 'site.webmanifest'), path.join(ERP, 'site.webmanifest'));
}
if (fs.existsSync(path.join(ROOT, 'public', 'sw.js'))) {
  copyFile(path.join(ROOT, 'public', 'sw.js'), path.join(ERP, 'sw.js'));
}

const mainCss = fs.readdirSync(path.join(ERP, 'assets', 'css')).find((f) => f.startsWith('main-v4-'));
const runtimeJs = fs.readdirSync(path.join(ERP, 'assets', 'js')).find((f) => f.startsWith('rolldown-runtime-'));
const toastJs = fs.readdirSync(path.join(ERP, 'assets', 'js')).find((f) => f.startsWith('toast-'));
const mainJs = fs.readdirSync(path.join(ERP, 'assets', 'js')).find((f) => f.startsWith('main-v4-'));

// --- 2. config/database.php ---
fs.writeFileSync(
  path.join(ERP, 'config', 'database.php'),
  `<?php
/**
 * MySQL PDO configuration placeholder — update for your corporate environment.
 */
return [
    'driver'   => 'mysql',
    'host'     => '127.0.0.1',
    'port'     => 3306,
    'database' => 'company_erp',
    'username' => 'erp_user',
    'password' => 'change_me',
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ],
];
`,
  'utf8',
);

// --- 3. Extract sidebar from index.html ---
const indexHtml = fs.readFileSync(path.join(DIST, 'index.html'), 'utf8');
const sidebarHtml = rewriteLinks(extractSidebar(indexHtml));

const footerHtml = extractBetween(indexHtml, '<footer class="footer">', '</footer>') + '</footer>';

// --- 4. includes/header.php ---
fs.writeFileSync(
  path.join(ERP, 'includes', 'header.php'),
  `<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** @var string $pageTitle */
/** @var string $pageDescription */
/** @var string $ogTitle */
/** @var string $bodyAttributes raw attributes inside <body> tag */
/** @var bool $showSidebar */
/** @var string $layout 'admin' | 'standalone' */
/** @var string $fontStylesheet basename under assets/css/ */
/** @var string $extraHead optional page-specific script/link tags */
/** @var string[] $extraStylesheets optional extra CSS files under assets/css/ */

$pageTitle = $pageTitle ?? 'Gentelella | Company ERP';
$pageDescription = $pageDescription ?? 'Company ERP dashboard';
$ogTitle = $ogTitle ?? $pageTitle;
$bodyAttributes = $bodyAttributes ?? '';
$showSidebar = $showSidebar ?? false;
$layout = $layout ?? 'standalone';
$fontStylesheet = $fontStylesheet ?? 'google-fonts-inter-300-700.css';
$extraHead = $extraHead ?? '';
$extraStylesheets = $extraStylesheets ?? [];

$mainCss = '${mainCss}';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
<link rel="icon" href="../images/favicon.svg" type="image/svg+xml">
<link href="../assets/css/<?php echo htmlspecialchars($fontStylesheet, ENT_QUOTES, 'UTF-8'); ?>" rel="stylesheet">
<?php foreach ($extraStylesheets as $sheet): ?>
<link rel="stylesheet" href="../assets/css/<?php echo htmlspecialchars($sheet, ENT_QUOTES, 'UTF-8'); ?>">
<?php endforeach; ?>
<link rel="manifest" href="../site.webmanifest">
<meta name="theme-color" content="#1ABB9C" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#1a2332" media="(prefers-color-scheme: dark)">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<link rel="apple-touch-icon" href="../images/apple-touch-icon.svg">
<meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?php echo htmlspecialchars($ogTitle, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:image" content="../images/android-chrome-512x512.svg">
<meta property="og:site_name" content="Gentelella v4">
<meta name="twitter:card" content="summary_large_image">
<script>(function(){try{var t=localStorage.getItem('theme');var d=window.matchMedia('(prefers-color-scheme: dark)').matches;var theme=t||(d?'dark':'light');document.documentElement.setAttribute('data-theme',theme);}catch(e){}})();</script>
<?php echo $extraHead; ?>
<link rel="stylesheet" crossorigin href="../assets/css/<?php echo htmlspecialchars($mainCss, ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body<?php echo $bodyAttributes ? ' ' . $bodyAttributes : ''; ?>>

<?php if ($layout === 'admin'): ?>
<a class="skip-link" href="#main-content">Skip to main content</a>
<?php endif; ?>
`,
  'utf8',
);

// --- 5. includes/sidebar.php ---
fs.writeFileSync(
  path.join(ERP, 'includes', 'sidebar.php'),
  `<?php if (!empty($showSidebar)): ?>
${sidebarHtml}
<?php endif; ?>
`,
  'utf8',
);

// --- 6. includes/footer.php ---
fs.writeFileSync(
  path.join(ERP, 'includes', 'footer.php'),
  `<?php if (($layout ?? 'standalone') === 'admin'): ?>
    ${footerHtml}
</main>
<?php endif; ?>

</body>
</html>
`,
  'utf8',
);

// --- 7. Migrate pages ---
const htmlFiles = fs
  .readdirSync(DIST)
  .filter((f) => f.endsWith('.html'))
  .sort();

const migrated = [];

for (const file of htmlFiles) {
  const html = fs.readFileSync(path.join(DIST, file), 'utf8');
  const slug = file.replace(/\.html$/, '');
  const meta = parseHeadMeta(html);
  const isAdmin = html.includes('data-shell="admin"');
  const layout = isAdmin ? 'admin' : 'standalone';
  const showSidebar = isAdmin;

  let content;
  if (isAdmin) {
    content = extractAdminContent(html);
  } else {
    content = extractBodyInner(html);
  }
  content = rewriteLinks(localizeAssetPaths(content));

  const extraHead = localizeAssetPaths(meta.viteBlock.join('\n'));
  const extraStylesheets = [];
  if (meta.hasLeaflet) extraStylesheets.push('leaflet.css');

  const fontStylesheet = meta.uses800
    ? 'google-fonts-inter-300-800.css'
    : 'google-fonts-inter-300-700.css';

  const bodyAttributes = meta.bodyOpen.trim();

  const php = `<?php
$pageTitle = ${phpString(meta.title)};
$pageDescription = ${phpString(meta.desc)};
$ogTitle = ${phpString(meta.ogTitle)};
$bodyAttributes = ${phpString(bodyAttributes)};
$showSidebar = ${showSidebar ? 'true' : 'false'};
$layout = '${layout}';
$fontStylesheet = '${fontStylesheet}';
$extraStylesheets = ${phpArray(extraStylesheets)};
$extraHead = <<<'ERP_HEAD'
${extraHead}
ERP_HEAD;
include '../includes/header.php';
include '../includes/sidebar.php';
?>
${content}
<?php include '../includes/footer.php'; ?>
`;

  const outName = `${slug}.php`;
  fs.writeFileSync(path.join(ERP, 'pages', outName), php, 'utf8');
  migrated.push({ from: file, to: outName, layout, showSidebar });
}

function phpString(s) {
  return `'${s.replace(/\\/g, '\\\\').replace(/'/g, "\\'")}'`;
}

function phpArray(arr) {
  if (!arr.length) return '[]';
  return `[${arr.map((a) => `'${a}'`).join(', ')}]`;
}

const summary = {
  migratedAt: new Date().toISOString(),
  pageCount: migrated.length,
  adminPages: migrated.filter((p) => p.layout === 'admin').length,
  standalonePages: migrated.filter((p) => p.layout === 'standalone').length,
  pages: migrated,
  assets: {
    css: fs.readdirSync(path.join(ERP, 'assets', 'css')).length,
    js: fs.readdirSync(path.join(ERP, 'assets', 'js')).length,
    fonts: fs.readdirSync(path.join(ERP, 'assets', 'fonts')).length,
    images: fs.readdirSync(path.join(ERP, 'assets', 'images')).length,
  },
  includes: ['header.php', 'sidebar.php', 'footer.php'],
  config: ['database.php'],
};

fs.writeFileSync(path.join(ERP, 'migration-summary.json'), JSON.stringify(summary, null, 2), 'utf8');

console.log(`Migrated ${migrated.length} pages to company-erp/pages/`);
console.log(`  Admin layout: ${summary.adminPages}`);
console.log(`  Standalone layout: ${summary.standalonePages}`);
console.log(`Assets: ${summary.assets.css} CSS, ${summary.assets.js} JS, ${summary.assets.fonts} fonts`);
