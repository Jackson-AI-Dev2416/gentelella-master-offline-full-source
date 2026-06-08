/**
 * STEP 4: Zero-CDN offline path correction for company-erp/
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const ERP = path.resolve(__dirname, '..', 'company-erp');

const TEXT_EXT = new Set([
  '.php',
  '.js',
  '.css',
  '.json',
  '.webmanifest',
  '.md',
]);

function walk(dir, files = []) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) walk(full, files);
    else files.push(full);
  }
  return files;
}

function patchFile(file, patches) {
  let content = fs.readFileSync(file, 'utf8');
  const original = content;
  for (const [from, to] of patches) {
    if (typeof from === 'string') {
      content = content.split(from).join(to);
    } else {
      content = content.replace(from, to);
    }
  }
  if (content !== original) fs.writeFileSync(file, content, 'utf8');
  return content !== original;
}

const globalPatches = [
  // Navigation: HTML → PHP
  [/\.html(?=["'?#&\s])/g, '.php'],
  [/href:"([^"]+)\.html"/g, 'href:"$1.php"'],
  [/href:'([^']+)\.html'/g, "href:'$1.php'"],

  // External docs / marketing → local pages
  ['href="https://gentelella.colorlib.com/docs/" target="_blank" rel="noopener"', 'href="faq.php"'],
  ['href="https://gentelella.colorlib.com/docs/"', 'href="faq.php"'],
  ['href="https://colorlib.com"', 'href="faq.php"'],
  ['href="https://twitter.com"', 'href="offline.php"'],
  ['href="https://github.com/ColorlibHQ/gentelella" target="_blank" rel="noopener"', 'href="playground.php"'],
  ['href="https://github.com/ColorlibHQ/gentelella"', 'href="playground.php"'],
  ['href="https://github.com/ColorlibHQ/gentelella/blob/master/CHANGELOG.md"', 'href="faq.php"'],
  ['href="https://github.com/ColorlibHQ/gentelella/issues"', 'href="faq.php"'],
  ['href="https://echarts.apache.org" target="_blank" rel="noopener"', 'href="echarts.php"'],
  ['href="https://echarts.apache.org"', 'href="echarts.php"'],

  // Placeholders / demo URLs
  ['placeholder="https://…"', 'placeholder="https://intranet.local/path"'],
  ['http://localhost:4173/', 'pages/index.php'],

  // Vendor library doc links (attribution strings, not fetched at runtime)
  ['https://leafletjs.com', '#'],
  ['https://datatables.net/tn/17', '#'],
  ['https://datatables.net/tn/', '#'],
  ['https://example.com/', 'https://intranet.local/'],

  // Vite chunk paths: loaded from assets/js/
  ['"js/', '"./'],
  ["'js/", "'./"],

  // Service worker — relative to pages/
  ['navigator.serviceWorker.register("/sw.js")', 'navigator.serviceWorker.register("../sw.js")'],

  // Map: remove online OSM tile layer (offline-safe markers-only map)
  [
    't.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",{attribution:"© OpenStreetMap contributors",maxZoom:18}).addTo(o),',
    'o.getContainer().style.background="var(--bg-surface-secondary)",o.getContainer().style.cursor="default",',
  ],
];

let changed = 0;
for (const file of walk(ERP)) {
  const base = path.basename(file);
  if (base === 'migration-summary.json' || base === 'manifest.json') continue;
  const ext = path.extname(file);
  if (file.endsWith('sw.js') || ext === '.webmanifest' || TEXT_EXT.has(ext)) {
    if (patchFile(file, globalPatches)) changed += 1;
  }
}

// Leaflet CSS: strip bug-tracker comment URLs
patchFile(path.join(ERP, 'assets', 'css', 'leaflet.css'), [
  [/https?:\/\/[^\s*]+/g, ''],
]);

// site.webmanifest — local PHP entry points
fs.writeFileSync(
  path.join(ERP, 'site.webmanifest'),
  JSON.stringify(
    {
      name: 'Company ERP — Gentelella v4',
      short_name: 'Company ERP',
      description: 'Offline corporate admin dashboard — self-hosted PHP, no external CDN.',
      icons: [
        {
          src: 'images/android-chrome-192x192.svg',
          sizes: '192x192',
          type: 'image/svg+xml',
          purpose: 'any',
        },
        {
          src: 'images/android-chrome-512x512.svg',
          sizes: '512x512',
          type: 'image/svg+xml',
          purpose: 'any',
        },
        {
          src: 'images/android-chrome-512x512.svg',
          sizes: '512x512',
          type: 'image/svg+xml',
          purpose: 'maskable',
        },
      ],
      theme_color: '#1ABB9C',
      background_color: '#f5f7fb',
      display: 'standalone',
      orientation: 'any',
      scope: './',
      start_url: 'pages/index.php',
      id: 'company-erp',
      lang: 'en',
      categories: ['productivity', 'business'],
      shortcuts: [
        { name: 'Dashboard', url: 'pages/index.php' },
        { name: 'Inbox', url: 'pages/inbox.php' },
        { name: 'Calendar', url: 'pages/calendar.php' },
        { name: 'Settings', url: 'pages/settings.php' },
      ],
    },
    null,
    2,
  ) + '\n',
  'utf8',
);

// sw.js — offline-first, company-erp paths
fs.writeFileSync(
  path.join(ERP, 'sw.js'),
  `// Company ERP — offline service worker (self-hosted, no CDN)
const CACHE = 'company-erp-v1';
const SCOPE = self.registration?.scope || self.location.origin + '/';
const OFFLINE_URL = new URL('pages/offline.php', SCOPE).href;
const PRECACHE = [OFFLINE_URL];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE)
      .then((c) => c.addAll(PRECACHE).catch(() => {}))
      .then(() => self.skipWaiting()),
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
      .then(() => self.clients.claim()),
  );
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;

  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;

  if (req.mode === 'navigate' || req.headers.get('accept')?.includes('text/html')) {
    event.respondWith(
      fetch(req)
        .then((res) => {
          const copy = res.clone();
          caches.open(CACHE).then((c) => c.put(req, copy)).catch(() => {});
          return res;
        })
        .catch(async () => (await caches.match(req)) || (await caches.match(OFFLINE_URL)) || Response.error()),
    );
    return;
  }

  if (/\\/(assets|images|pages)\\//.test(url.pathname)) {
    event.respondWith(
      caches.match(req).then(
        (hit) =>
          hit ||
          fetch(req).then((res) => {
            const copy = res.clone();
            caches.open(CACHE).then((c) => c.put(req, copy)).catch(() => {});
            return res;
          }),
      ),
    );
  }
});
`,
  'utf8',
);

// Root index.php entry point
fs.writeFileSync(
  path.join(ERP, 'index.php'),
  `<?php
header('Location: pages/index.php');
exit;
`,
  'utf8',
);

// Verification scan
const networkUrlRe = /https?:\/\/(?!www\.w3\.org\/)[^\s"'`)<>]+/g;
const allowNamespaces = /^https?:\/\/www\.w3\.org\//;
const remaining = new Map();

for (const file of walk(ERP)) {
  if (!/\.(php|js|css|json|webmanifest)$/.test(file) && !file.endsWith('sw.js')) continue;
  if (path.basename(file) === 'migration-summary.json') continue;
  const text = fs.readFileSync(file, 'utf8');
  let m;
  while ((m = networkUrlRe.exec(text)) !== null) {
    const url = m[0];
    if (allowNamespaces.test(url)) continue;
    if (!remaining.has(url)) remaining.set(url, []);
    remaining.get(url).push(path.relative(ERP, file));
  }
}

const report = {
  patchedFiles: changed,
  remainingExternalRefs: [...remaining.entries()].map(([url, files]) => ({
    url,
    files: [...new Set(files)],
  })),
};

fs.writeFileSync(path.join(ERP, 'offline-audit.json'), JSON.stringify(report, null, 2), 'utf8');

console.log(`Patched ${changed} files`);
console.log(`Remaining external URL literals: ${report.remainingExternalRefs.length}`);
for (const { url, files } of report.remainingExternalRefs) {
  console.log(`  ${url} (${files.length} file(s))`);
}
