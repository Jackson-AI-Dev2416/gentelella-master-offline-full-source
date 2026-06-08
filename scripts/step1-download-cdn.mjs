/**
 * STEP 1: Scan dist HTML for remote link/script/img assets, download locally,
 * resolve CSS @import and font URLs. Writes manifest to public/assets/manifest.json
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import crypto from 'node:crypto';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const ROOT = path.resolve(__dirname, '..');
const SCAN_DIR = path.join(ROOT, 'dist');
const OUT_CSS = path.join(ROOT, 'public', 'assets', 'css');
const OUT_JS = path.join(ROOT, 'public', 'assets', 'js');
const OUT_FONTS = path.join(ROOT, 'public', 'assets', 'fonts');
const OUT_IMAGES = path.join(ROOT, 'public', 'assets', 'images');

for (const dir of [OUT_CSS, OUT_JS, OUT_FONTS, OUT_IMAGES]) {
  fs.mkdirSync(dir, { recursive: true });
}

const TAG_RE =
  /<(link|script|img)\b[^>]*(?:\b(?:href|src)=["'](https?:\/\/[^"']+)["'])[^>]*>/gi;

function walkHtmlFiles(dir) {
  const files = [];
  if (!fs.existsSync(dir)) return files;
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) files.push(...walkHtmlFiles(full));
    else if (entry.name.endsWith('.html')) files.push(full);
  }
  return files;
}

function urlToFilename(url, extHint) {
  const hash = crypto.createHash('sha1').update(url).digest('hex').slice(0, 10);
  const parsed = new URL(url);
  const base = path.basename(parsed.pathname).split('?')[0];
  if (base && base.includes('.')) return base.replace(/[^\w.-]/g, '_');
  return `remote-${hash}${extHint || ''}`;
}

async function fetchText(url) {
  const res = await fetch(url, {
    headers: { 'User-Agent': 'gentelella-offline-migration/1.0' },
  });
  if (!res.ok) throw new Error(`HTTP ${res.status} for ${url}`);
  return res.text();
}

async function fetchBinary(url) {
  const res = await fetch(url, {
    headers: { 'User-Agent': 'gentelella-offline-migration/1.0' },
  });
  if (!res.ok) throw new Error(`HTTP ${res.status} for ${url}`);
  return Buffer.from(await res.arrayBuffer());
}

const downloaded = new Map(); // url -> local relative path from public/assets/

async function downloadUrl(url, type) {
  if (downloaded.has(url)) return downloaded.get(url);

  const parsed = new URL(url);
  let localRel;
  let absPath;

  if (type === 'css' || url.includes('.css')) {
    const name = url.includes('leaflet')
      ? 'leaflet.css'
      : url.includes('800')
        ? 'google-fonts-inter-300-800.css'
        : 'google-fonts-inter-300-700.css';
    localRel = `css/${name}`;
    absPath = path.join(ROOT, 'public', 'assets', localRel);
    const css = await fetchText(url);
    const fixed = await processCss(css, parsed.origin, localRel);
    fs.writeFileSync(absPath, fixed, 'utf8');
  } else if (type === 'js' || url.endsWith('.js')) {
    const name = urlToFilename(url, '.js');
    localRel = `js/${name}`;
    absPath = path.join(OUT_JS, name);
    const buf = await fetchBinary(url);
    fs.writeFileSync(absPath, buf);
  } else {
    const ext = path.extname(parsed.pathname) || '.bin';
    const name = urlToFilename(url, ext);
    localRel = `images/${name}`;
    absPath = path.join(OUT_IMAGES, name);
    const buf = await fetchBinary(url);
    fs.writeFileSync(absPath, buf);
  }

  downloaded.set(url, localRel);
  return localRel;
}

async function processCss(css, baseOrigin, cssRelPath) {
  let out = css;

  // @import url(...)
  const importRe = /@import\s+(?:url\()?["']?(https?:\/\/[^"')]+)["']?\)?/gi;
  let m;
  while ((m = importRe.exec(css)) !== null) {
    const importUrl = m[1];
    const local = await downloadUrl(importUrl, 'css');
    out = out.replace(m[0], `@import url("../${local}")`);
  }

  // url(...) for fonts and images
  const urlRe = /url\(\s*["']?(https?:\/\/[^"')]+)["']?\s*\)/gi;
  const replacements = [];
  while ((m = urlRe.exec(css)) !== null) {
    replacements.push({ full: m[0], remote: m[1] });
  }

  for (const { full, remote } of replacements) {
    const ext = path.extname(new URL(remote).pathname).toLowerCase();
    const isFont = ['.woff2', '.woff', '.ttf', '.otf', '.eot'].includes(ext);
    const type = isFont ? 'font' : 'image';
    const local = await downloadBinaryAsset(remote, type);
    out = out.replace(full, `url("../${local}")`);
  }

  // Leaflet relative image paths (from unpkg css)
  const relUrlRe = /url\(\s*["']?(images\/[^"')]+)["']?\s*\)/gi;
  const leafletSrc = path.join(ROOT, 'node_modules', 'leaflet', 'dist');
  while ((m = relUrlRe.exec(css)) !== null) {
    const rel = m[1];
    const srcFile = path.join(leafletSrc, rel);
    const destName = path.basename(rel);
    const destRel = `images/${destName}`;
    const destAbs = path.join(OUT_IMAGES, destName);
    if (fs.existsSync(srcFile)) {
      fs.copyFileSync(srcFile, destAbs);
      downloaded.set(`leaflet-local:${rel}`, destRel);
    }
    out = out.replace(m[0], `url("../${destRel}")`);
  }

  return out;
}

async function downloadBinaryAsset(url, type) {
  if (downloaded.has(url)) return downloaded.get(url);

  const parsed = new URL(url);
  const ext = path.extname(parsed.pathname) || (type === 'font' ? '.woff2' : '.bin');
  const baseName = path.basename(parsed.pathname, ext).replace(/[^\w.-]/g, '_') + ext;
  const folder = type === 'font' ? 'fonts' : 'images';
  const localRel = `${folder}/${baseName}`;
  const absPath = path.join(ROOT, 'public', 'assets', localRel);

  const buf = await fetchBinary(url);
  fs.writeFileSync(absPath, buf);
  downloaded.set(url, localRel);
  return localRel;
}

// --- scan ---
const htmlFiles = walkHtmlFiles(SCAN_DIR);
const found = new Map(); // url -> { type, files: Set }

for (const file of htmlFiles) {
  const html = fs.readFileSync(file, 'utf8');
  let match;
  TAG_RE.lastIndex = 0;
  while ((match = TAG_RE.exec(html)) !== null) {
    const tag = match[1].toLowerCase();
    const url = match[2];
    if (tag === 'link' && /rel=["']preconnect["']/i.test(match[0])) continue;
    const type = tag === 'script' ? 'js' : tag === 'img' ? 'image' : 'css';
    if (!found.has(url)) found.set(url, { type, files: new Set() });
    found.get(url).files.add(path.relative(ROOT, file));
  }
}

console.log(`Scanned ${htmlFiles.length} HTML files in ${SCAN_DIR}`);
console.log(`Found ${found.size} unique remote asset URL(s) in link/script/img tags\n`);

const manifest = {
  scannedAt: new Date().toISOString(),
  scanRoot: path.relative(ROOT, SCAN_DIR),
  htmlFileCount: htmlFiles.length,
  remoteAssets: [],
};

for (const [url, meta] of found) {
  console.log(`Downloading: ${url}`);
  try {
    const localPath = await downloadUrl(url, meta.type);
    manifest.remoteAssets.push({
      remoteUrl: url,
      localPath: `assets/${localPath}`,
      type: meta.type,
      referencedIn: [...meta.files].sort(),
    });
    console.log(`  -> public/assets/${localPath}`);
  } catch (err) {
    console.error(`  FAILED: ${err.message}`);
    manifest.remoteAssets.push({
      remoteUrl: url,
      error: err.message,
      type: meta.type,
      referencedIn: [...meta.files].sort(),
    });
  }
}

// Collect font/image sub-resources from manifest
const subResources = [...downloaded.entries()].filter(
  ([k]) => k.startsWith('http') && !found.has(k),
);

manifest.subResources = subResources.map(([remoteUrl, localPath]) => ({
  remoteUrl,
  localPath: `assets/${localPath}`,
}));

const manifestPath = path.join(ROOT, 'public', 'assets', 'manifest.json');
fs.writeFileSync(manifestPath, JSON.stringify(manifest, null, 2), 'utf8');
console.log(`\nManifest written: ${path.relative(ROOT, manifestPath)}`);
console.log(`Total local files: ${downloaded.size}`);
