import { chromium } from 'playwright';

const baseUrl = process.env.UAT_BASE_URL || 'http://127.0.0.1:8000';
const browser = await chromium.launch({ headless: true });
const failures = [];

async function checkPage(name, url, viewport) {
  const context = await browser.newContext({ viewport });
  const page = await context.newPage();
  const errors = [];

  page.on('console', message => {
    if (message.type() === 'error') errors.push(`console: ${message.text()}`);
  });
  page.on('pageerror', error => errors.push(`page: ${error.message}`));

  const response = await page.goto(`${baseUrl}${url}`, { waitUntil: 'networkidle', timeout: 30000 });
  if (!response || !response.ok()) failures.push(`${name}: HTTP ${response?.status() ?? 'no response'}`);
  if (await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth)) {
    failures.push(`${name}: horizontal overflow`);
  }
  if (errors.length) failures.push(`${name}: ${errors.join(' | ')}`);

  await context.close();
}

await checkPage('desktop beranda', '/', { width: 1440, height: 900 });
await checkPage('mobile beranda', '/', { width: 390, height: 844 });
await checkPage('agenda', '/agenda', { width: 1440, height: 900 });
await checkPage('peta', '/peta-aum', { width: 390, height: 844 });
await checkPage('login', '/login', { width: 390, height: 844 });
await checkPage('pustaka', '/pustaka', { width: 390, height: 844 });
await checkPage('data kampar', '/data-kampar', { width: 390, height: 844 });

const loginContext = await browser.newContext({ viewport: { width: 1440, height: 900 } });
const loginPage = await loginContext.newPage();
await loginPage.goto(`${baseUrl}/login`, { waitUntil: 'networkidle' });
await loginPage.fill('#identity', 'superadmin@example.com');
await loginPage.fill('#password', 'password');
await Promise.all([
  loginPage.waitForURL(url => url.pathname.startsWith('/manage'), { timeout: 30000 }),
  loginPage.click('button[type="submit"]'),
]);

await loginPage.goto(`${baseUrl}/manage/posts/create`, { waitUntil: 'networkidle' });
if (await loginPage.locator('h1').textContent() !== 'Tulis berita') failures.push('create berita: judul tidak ditemukan');
if (!(await loginPage.locator('#editor').isVisible())) failures.push('create berita: editor Quill tidak terlihat');

await loginContext.close();
await browser.close();

if (failures.length) {
  console.error(failures.join('\n'));
  process.exit(1);
}

console.log('UAT browser: desktop/mobile route smoke lulus');
