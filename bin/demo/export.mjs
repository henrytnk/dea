// Copies the local WordPress site (http://dea.test) into ./demo as plain
// files that Netlify can host. Run through bin/demo/build.sh.
import { mkdir, writeFile, cp, rm, readFile } from 'node:fs/promises';
import { existsSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const BASE = 'http://dea.test';
const OUT = path.join(ROOT, 'demo');
const WEB = path.join(ROOT, 'web');
const TOOLS = path.join(ROOT, 'bin/demo');
// Public address of the demo (for links shared by WhatsApp), e.g. https://dea-demo.netlify.app
const DEMO_URL = (process.env.DEMO_URL || '').replace(/\/+$/, '');

const SKIP = /^\/(wp|app)\/|^\/wp-json|\/feed\/?$|xmlrpc|wp-login|wp-admin|\/trackback\/?$|\/embed\/?$|\.(xml|txt|php|jpe?g|png|gif|webp|svg|pdf|zip|css|js)$/i;
const pages = new Map(); // path -> html
const redirects = [];
const assets = new Set();
const seen = new Set();
const queue = ['/', '/404-demo-page/'];

const toPath = (href, from = '/') => {
  if (!href || /^(mailto|tel|javascript|data):|^#/.test(href)) return null;
  let url;
  try { url = new URL(href.replace(/&amp;/g, '&'), BASE + from); } catch { return null; }
  if (url.host !== 'dea.test') return null;
  if (url.search) return null;
  const p = decodeURI(url.pathname);
  if (SKIP.test(p)) return null;
  return p.endsWith('/') ? p : p + '/';
};

const collectAssets = (text) => {
  const re = /(?:https?:)?(?:\\?\/\\?\/dea\.test)?((?:\\?\/)(?:app|wp)(?:\\?\/)[^"'\s)<>,]+)/g;
  for (const m of text.matchAll(re)) {
    const p = m[1].replace(/\\\//g, '/').replace(/&amp;/g, '&').split(/[?#]/)[0];
    if (/\.[a-z0-9]{2,5}$/i.test(p) && !/\.php$/i.test(p)) assets.add(p);
  }
};

async function crawl(p) {
  const res = await fetch(BASE + p, { redirect: 'manual' });
  if (res.status >= 300 && res.status < 400) {
    const target = toPath(res.headers.get('location') || '', p);
    if (target) { redirects.push(`${p} ${target} 301`); enqueue(target); }
    return;
  }
  const html = await res.text();
  if (p === '/404-demo-page/') { pages.set('/404', html); collectAssets(html); return; }
  if (res.status !== 200 || !(res.headers.get('content-type') || '').includes('text/html')) return;
  pages.set(p, html);
  collectAssets(html);
  for (const m of html.matchAll(/href=["']([^"']+)["']/g)) {
    const next = toPath(m[1], p);
    if (next) enqueue(next);
  }
}

function enqueue(p) {
  if (!seen.has(p)) { seen.add(p); queue.push(p); }
}

const rewrite = (html) => html
  .replace(/<script[^>]*herd-studio[^>]*><\/script>/g, '')
  .replace(/<link[^>]*(?:oembed|api\.w\.org|EditURI|\/feed\/|wp-json)[^>]*>\n?/g, '')
  .replace(/https?:\/\/dea\.test(["'])/g, '/$1')
  .replace(/https?:\\\/\\\/dea\.test/g, '')
  .replace(/http%3A%5C%2F%5C%2Fdea\.test/gi, '')
  .replace(/http%3A%2F%2Fdea\.test/gi, encodeURIComponent(DEMO_URL))
  .replace(/https?:\/\/dea\.test/g, '')
  .replace(/(["'(])\/\/dea\.test/g, '$1')
  .replace(/href="\/\?s=/g, 'href="/busca/?s=')
  .replace(/<meta name=['"]robots['"][^>]*>/g, '')
  .replace('<head>', '<head>\n<meta name="robots" content="noindex, nofollow">\n<script src="/demo-assets/demo.js"></script>\n<link rel="stylesheet" href="/demo-assets/demo.css">');

async function save(p, html) {
  const file = p === '/404' ? path.join(OUT, '404.html') : path.join(OUT, p, 'index.html');
  await mkdir(path.dirname(file), { recursive: true });
  await writeFile(file, rewrite(html));
}

async function pool(items, size, fn) {
  let i = 0;
  await Promise.all(Array.from({ length: size }, async () => {
    while (i < items.length) await fn(items[i++]);
  }));
}

// 1. Crawl every page reachable from the homepage.
await rm(OUT, { recursive: true, force: true });
seen.add('/'); seen.add('/404-demo-page/');
while (queue.length) {
  const batch = queue.splice(0, queue.length);
  await pool(batch, 8, async (p) => { try { await crawl(p); } catch (e) { console.warn('skip', p, e.message); } });
}

// 2. The search results page is rendered in the browser from a search index.
const search = await fetch(`${BASE}/?s=casula&post_type=product`);
const searchHtml = await search.text();
collectAssets(searchHtml);
pages.set('/busca/', searchHtml);

await pool([...pages], 8, ([p, html]) => save(p, html));

// 3. Copy the files the pages use (styles, scripts, fonts, icons).
const copyAsset = async (p) => {
  const src = path.join(WEB, p);
  if (!existsSync(src)) return;
  const dest = path.join(OUT, p);
  await mkdir(path.dirname(dest), { recursive: true });
  await cp(src, dest);
  if (p.endsWith('.css')) {
    const css = await readFile(src, 'utf8');
    for (const m of css.matchAll(/url\(\s*['"]?([^'")]+)['"]?\s*\)/g)) {
      if (/^(data:|https?:|#)/.test(m[1])) continue;
      const ref = path.posix.normalize(path.posix.join(path.posix.dirname(p), m[1].split(/[?#]/)[0]));
      if (!assets.has(ref)) { assets.add(ref); await copyAsset(ref); }
    }
  }
};
await pool([...assets], 16, copyAsset);
// Whole folders that load extra files on demand.
for (const dir of ['app/themes/dea/public', 'app/plugins/woocommerce/assets/client/blocks']) {
  await cp(path.join(WEB, dir), path.join(OUT, dir), { recursive: true, filter: (s) => !s.endsWith('.php') });
}

// 4. Demo helpers, search index and Netlify settings.
await mkdir(path.join(OUT, 'demo-assets'), { recursive: true });
await cp(path.join(TOOLS, 'demo.js'), path.join(OUT, 'demo-assets/demo.js'));
await cp(path.join(TOOLS, 'demo.css'), path.join(OUT, 'demo-assets/demo.css'));
await cp(path.join(TOOLS, 'search-index.json'), path.join(OUT, 'demo-assets/search-index.json'));
await writeFile(path.join(OUT, '_redirects'), [...new Set(redirects), '/ s=:s /busca/?s=:s 302'].join('\n') + '\n');
await writeFile(path.join(OUT, '_headers'), '/*\n  X-Robots-Tag: noindex, nofollow\n');
await writeFile(path.join(OUT, 'robots.txt'), 'User-agent: *\nDisallow: /\n');

console.log(`Pages: ${pages.size}  Files: ${assets.size}  Redirects: ${redirects.length}`);
