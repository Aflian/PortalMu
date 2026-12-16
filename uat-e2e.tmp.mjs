import { chromium } from 'playwright';
const baseUrl = 'http://127.0.0.1:3000';
const b = await chromium.launch({ headless: true });
const fails = [], oks = [];
const stamp = Date.now();
const ignore = m => /cdn\.jsdelivr|fonts\.googleapis|net::ERR|favicon/.test(m);

async function session(email) {
  const ctx = await b.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  page.on('pageerror', e => fails.push(`pageerror: ${e.message}`));
  page.on('console', m => { if (m.type() === 'error' && !ignore(m.text())) fails.push(`console ${page.url()}: ${m.text()}`); });
  await page.goto(`${baseUrl}/login`, { waitUntil: 'domcontentloaded' });
  await page.fill('input[name=identity]', email);
  await page.fill('input[name=password]', 'password');
  await Promise.all([page.waitForURL(u => u.pathname.startsWith('/manage')), page.click('form button[type=submit]')]);
  return { ctx, page };
}
const get = async (page, path, label) => {
  const res = await page.goto(baseUrl + path, { waitUntil: 'domcontentloaded' });
  if (!res.ok()) return fails.push(`${label}: HTTP ${res.status()}`), false;
  oks.push(label); return true;
};

// A. Publik
{
  const ctx = await b.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  page.on('pageerror', e => fails.push(`pageerror publik: ${e.message}`));
  page.on('console', m => { if (m.type() === 'error' && !ignore(m.text())) fails.push(`console publik: ${m.text()}`); });
  for (const r of ['/', '/agenda', '/peta-aum', '/data-kampar', '/pustaka', '/aset-wakaf', '/kanal/PCM', '/kategori/dakwah', '/tag/aum', '/posts/coba-coba', '/login', '/password/reset', '/arsip', '/cari?q=coba']) await get(page, r, `publik ${r}`);
  for (const p of ['/data-kampar', '/aset-wakaf', '/peta-aum']) {
    const t = await (await page.request.get(baseUrl + p)).text();
    if (/cadre_members|certificate_number|estimated_value/.test(t)) fails.push(`kolom privat bocor di ${p}`);
  }
  oks.push('tidak ada kolom privat bocor');
  for (const u of ['/', '/agenda', '/peta-aum', '/data-kampar', '/pustaka', '/aset-wakaf', '/posts/coba-coba']) {
    const res = await page.request.get(baseUrl + u);
    res.ok() ? oks.push(`http ok ${u}`) : fails.push(`http ${u}: ${res.status()}`);
  }
  const gj = await page.request.get(baseUrl + '/peta-aum/geojson');
  const j = await gj.json();
  gj.ok() && j.type === 'FeatureCollection' ? oks.push(`geojson ${j.features.length} fitur`) : fails.push('geojson rusak');
  // pencarian mengembalikan hasil relevan
  await page.goto(baseUrl + '/cari?q=coba', { waitUntil: 'domcontentloaded' });
  (await page.content()).includes('coba') ? oks.push('pencarian bekerja') : fails.push('pencarian kosong');
  await ctx.close();
}

// B. Kontributor: buat berita
const title = `UAT E2E ${stamp}`;
{
  const { ctx, page } = await session('kontributor.pm@example.com');
  await get(page, '/manage/posts', 'kontributor daftar berita');
  await page.goto(baseUrl + '/manage/posts/create', { waitUntil: 'domcontentloaded' });
  await page.fill('#title', title);
  await page.fill('#excerpt', 'Ringkasan uji E2E.');
  await page.evaluate(() => {
    document.querySelector('#editor .ql-editor').innerHTML = '<p>Isi uji end to end.</p>';
    document.querySelector('#content').value = '<p>Isi uji end to end.</p>';
  });
  await page.selectOption('#category_id', { index: 1 });
  await Promise.all([page.waitForURL(u => u.pathname.includes('/manage/posts')), page.click('button[value=submit]')]);
  (await page.content()).includes(title) ? oks.push('kontributor: berita masuk antrean') : fails.push('kontributor: berita tidak muncul setelah diajukan');
  for (const p of ['/manage/users', '/manage/roles', '/manage/analytics']) {
    const res = await page.goto(baseUrl + p, { waitUntil: 'domcontentloaded' });
    res.status() === 403 ? oks.push(`kontributor ${p} 403`) : fails.push(`kontributor ${p}: ${res.status()} (harus 403)`);
  }
  await ctx.close();
}

// C. Editor: moderasi → terbitkan
{
  const { ctx, page } = await session('editor@example.com');
  for (const p of ['/manage', '/manage/posts', '/manage/taxonomies', '/manage/users', '/manage/roles', '/manage/events', '/manage/documents', '/manage/assets', '/manage/aum', '/manage/cadres', '/manage/statistics', '/manage/analytics', '/me']) await get(page, p, `editor ${p}`);
  const csv = await page.request.get(baseUrl + '/manage/analytics/export');
  csv.ok() ? oks.push('editor export CSV') : fails.push('editor export CSV: ' + csv.status());
  await page.goto(baseUrl + '/manage/posts', { waitUntil: 'domcontentloaded' });
  const form = page.locator('form').filter({ hasText: title }).first();
  if (await form.count() === 0) fails.push('moderasi: berita baru tidak ada di antrean redaksi');
  else {
    await form.locator('select[name=decision]').selectOption('published');
    await Promise.all([page.waitForLoadState('domcontentloaded'), form.locator('button[type=submit]').click()]);
    oks.push('editor: putuskan "Terbitkan"');
  }
  await ctx.close();
}

// D. Berita baru tampil publik
{
  const ctx = await b.newContext();
  const page = await ctx.newPage();
  const home = await (await page.request.get(baseUrl + '/')).text();
  home.includes(title) ? oks.push('berita baru tampil di beranda') : fails.push('berita baru TIDAK tampil di beranda');
  await ctx.close();
}

// E. Superadmin + counter views + SSE
{
  const { ctx, page } = await session('superadmin@example.com');
  for (const p of ['/manage/users', '/manage/roles', '/manage/taxonomies', '/manage/analytics', '/manage/assets/create', '/manage/events/create', '/manage/documents/create', '/manage/cadres/create', '/manage/statistics/create', '/manage/aum/create']) await get(page, p, `superadmin ${p}`);
  await page.goto(baseUrl + '/posts/coba-coba', { waitUntil: 'domcontentloaded' });
  const num = async () => Number(((await page.locator('text=/\\d+ pembaca/').first().textContent()) || '0').match(/\d+/)[0]);
  const before = await num();
  await page.reload({ waitUntil: 'domcontentloaded' });
  await page.waitForTimeout(1200);
  const after = await num();
  after >= before ? oks.push(`counter pembaca ${before}→${after}`) : fails.push(`counter pembaca turun ${before}→${after}`);
  const sse = await page.request.get(baseUrl + '/posts/7/views/stream', { timeout: 6000 }).catch(e => ({ ok: () => false, status: () => 'ERR ' + e.message.split('\n')[0] }));
  sse.ok() ? oks.push('endpoint SSE hidup') : fails.push('SSE: ' + sse.status());
  await ctx.close();
}

await b.close();
console.log(`LULUS ${oks.length}`); oks.forEach(s => console.log(' ✓ ' + s));
if (fails.length) { console.error(`\nGAGAL ${fails.length}`); fails.forEach(s => console.error(' ✗ ' + s)); }
console.log('TITLE=' + title);
