const { chromium } = require('playwright');
const BASE = process.env.TEST_BASE || 'http://127.0.0.1:8080';
const OUT = process.env.SHOTS_DIR || 'shots';
require('fs').mkdirSync(OUT, { recursive: true });

(async () => {
  const browser = await chromium.launch({});
  const report = [];
  const consoleErrors = [];

  // ---- Layout at many widths: no horizontal scroll (NFR-01) ----
  for (const w of [320, 360, 768, 1024, 1440, 1920]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: 800 }, hasTouch: w < 1024, isMobile: w < 768 });
    const page = await ctx.newPage();
    page.on('console', m => { if (m.type() === 'error') consoleErrors.push(`${w}: ${m.text()}`); });
    page.on('pageerror', e => consoleErrors.push(`${w}: ${e.message}`));
    for (const lang of ['kk', 'ru', 'en']) {
      await page.goto(`${BASE}/?lang=${lang}`, { waitUntil: 'networkidle' });
      const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
      report.push(`width ${w} ${lang}: horizontal overflow = ${overflow}px`);
    }
    if ([360, 768, 1440].includes(w)) {
      await page.goto(`${BASE}/?lang=en`, { waitUntil: 'networkidle' });
      // reveal everything for the full-page screenshot
      await page.evaluate(() => document.querySelectorAll('.reveal-pending').forEach(e => e.classList.add('is-visible')));
      await page.waitForTimeout(900);
      await page.screenshot({ path: `${OUT}/home-${w}.png`, fullPage: true });
      await page.screenshot({ path: `${OUT}/hero-${w}.png` });
    }
    // touch targets on mobile
    if (w === 360) {
      const small = await page.evaluate(() => {
        const bad = [];
        document.querySelectorAll('a, button, input, textarea').forEach(el => {
          const r = el.getBoundingClientRect();
          const st = getComputedStyle(el);
          if (r.width === 0 || st.visibility === 'hidden' || el.closest('.hp') || el.closest('[hidden]') || el.closest('.main-nav:not(.is-open)')) return;
          if (el.closest('p, li') && el.tagName === 'A' && !el.classList.contains('btn') && el.closest('.form__notice, .auth-card__alt, .prose')) return; // inline text links
          if (r.height < 44 || r.width < 24) bad.push(`${el.tagName}.${el.className} ${Math.round(r.width)}x${Math.round(r.height)} "${(el.textContent || el.getAttribute('aria-label') || '').trim().slice(0, 30)}"`);
        });
        return bad;
      });
      report.push('touch targets < 44px high on 360: ' + (small.length ? '\n  ' + small.join('\n  ') : 'none'));

      // menu open screenshot
      await page.goto(`${BASE}/?lang=kk`, { waitUntil: 'networkidle' });
      await page.click('[data-menu-toggle]');
      await page.waitForTimeout(400);
      await page.screenshot({ path: `${OUT}/menu-360-kk.png` });
      report.push('menu aria-expanded after click: ' + await page.getAttribute('[data-menu-toggle]', 'aria-expanded'));
      await page.keyboard.press('Escape');
      report.push('menu closed by Esc: ' + await page.getAttribute('[data-menu-toggle]', 'aria-expanded'));

      // swipe the artist carousel (AC-03)
      await page.goto(`${BASE}/?lang=en#interests`, { waitUntil: 'networkidle' });
      const track = await page.$('#music [data-slider-track]');
      await track.evaluate(t => t.scrollBy({ left: t.clientWidth * 0.8, behavior: 'auto' }));
      await page.waitForTimeout(700);
      report.push('AC-03 counter after swipe: ' + await page.textContent('#music [data-slider-counter]'));
      await page.screenshot({ path: `${OUT}/music-360.png` });
    }
    await ctx.close();
  }

  // ---- Desktop interactions (keyboard carousel, play, paw trail, facts) ----
  {
    const ctx = await browser.newContext({ viewport: { width: 1280, height: 860 } });
    const page = await ctx.newPage();
    page.on('pageerror', e => consoleErrors.push('desktop: ' + e.message));
    await page.goto(`${BASE}/?lang=en`, { waitUntil: 'networkidle' });
    // a sticker opens its tab
    await page.click('.sticker--music', { force: true }); // stickers float, so they're never 'stable'
    await page.waitForTimeout(900);
    report.push('DD-29 sticker → tab: interests visible = ' + await page.$eval('#interests', e => !e.hidden) + ', URL hash = ' + await page.evaluate(() => location.hash));
    await page.focus('#music [data-slider-track]');
    await page.keyboard.press('ArrowRight');
    await page.keyboard.press('ArrowRight');
    await page.waitForTimeout(800);
    report.push('AC-05 counter after 2× ArrowRight: ' + await page.textContent('#music [data-slider-counter]'));
    const iframesBefore = await page.$$eval('iframe', f => f.length);
    await page.click('#music .slide.is-active [data-play]');
    await page.waitForTimeout(500);
    const iframeSrc = await page.$eval('#music .slide.is-active iframe', f => f.src).catch(() => 'none');
    report.push(`AC-04 iframes before Play: ${iframesBefore}, after: ${iframeSrc}`);
    await page.waitForTimeout(1500);
    await page.screenshot({ path: `${OUT}/music-playing-1280.png`, clip: { x: 0, y: await page.$eval('#music', e => e.getBoundingClientRect().top + window.scrollY - 0), width: 1280, height: 860 } }).catch(async () => {
      await page.$eval('#music', e => e.scrollIntoView()); await page.screenshot({ path: `${OUT}/music-playing-1280.png` });
    });
    await page.keyboard.press('Escape');
    await page.click('#music [data-slider-next]');
    await page.waitForTimeout(800);
    report.push('switching card closes player: iframes now = ' + await page.$$eval('#music iframe', f => f.length));

    // paw trail
    await page.mouse.move(200, 300);
    for (let i = 0; i < 12; i++) await page.mouse.move(200 + i * 50, 300 + i * 10, { steps: 2 });
    const paws = await page.$$eval('.paw-print.is-on', p => p.length);
    report.push('DD-27 paw prints visible while moving mouse: ' + paws);
    await page.screenshot({ path: `${OUT}/paws-1280.png`, clip: { x: 0, y: 200, width: 1000, height: 300 } });

    // flip a fact card
    // keyboard: arrows move between tabs
    await page.focus('#tab-interests');
    await page.keyboard.press('ArrowLeft');
    report.push('DD-29 ← on tabs selects: ' + await page.evaluate(() => document.activeElement.id) + ', achievements visible = ' + await page.$eval('#achievements', e => !e.hidden));
    await page.click('#achievements [data-fact]');
    await page.waitForTimeout(800);
    report.push('fact flipped aria-pressed: ' + await page.getAttribute('#achievements [data-fact]', 'aria-pressed'));
    await page.screenshot({ path: `${OUT}/achievements-1280.png` });

    // experience tab via menu link
    await page.click('.main-nav a[data-spy="experience"]');
    await page.waitForTimeout(900);
    report.push('menu link opens Experience: ' + await page.$eval('#experience', e => !e.hidden));
    await page.screenshot({ path: `${OUT}/experience-1280.png` });

    // print CV as PDF (DD-26)
    await page.emulateMedia({ media: 'print' });
    await page.evaluate(() => document.querySelectorAll('.reveal-pending').forEach(e => e.classList.add('is-visible')));
    await page.pdf({ path: `${OUT}/cv-en.pdf`, format: 'A4', printBackground: true });
    await page.goto(`${BASE}/?lang=kk`, { waitUntil: 'networkidle' });
    await page.pdf({ path: `${OUT}/cv-kk.pdf`, format: 'A4', printBackground: true });
    await ctx.close();
  }

  // ---- Logged-in pages ----
  {
    const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
    const page = await ctx.newPage();
    await page.goto(`${BASE}/login.php?lang=ru`);
    await page.screenshot({ path: `${OUT}/login-390-ru.png`, fullPage: true });
    await page.fill('#username', 'aizere');
    await page.fill('#password', 'owner-pass-12345');
    await page.click('button[type=submit]');
    await page.waitForLoadState('networkidle');
    report.push('after login URL: ' + page.url());
    await page.screenshot({ path: `${OUT}/gallery-390-ru.png`, fullPage: true });
    await page.click('[data-lightbox-index="0"]').catch(() => {});
    await page.waitForTimeout(700);
    report.push('lightbox open: ' + await page.$eval('[data-lightbox]', b => !b.hidden).catch(() => 'n/a'));
    await page.screenshot({ path: `${OUT}/lightbox-390.png` });
    await ctx.close();
    const ctx2 = await browser.newContext({ viewport: { width: 1280, height: 900 } });
    const p2 = await ctx2.newPage();
    await p2.goto(`${BASE}/login.php?lang=en`);
    await p2.fill('#username', 'aizere'); await p2.fill('#password', 'owner-pass-12345'); await p2.click('button[type=submit]');
    await p2.goto(`${BASE}/admin/`);
    await p2.screenshot({ path: `${OUT}/admin-1280.png`, fullPage: true });
    await ctx2.close();
  }

  // ---- Simple accessibility checks (NFR-03) ----
  {
    const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 } });
    const page = await ctx.newPage();
    for (const path of ['/?lang=en', '/login.php?lang=en', '/register.php?lang=en', '/privacy.php?lang=en']) {
      await page.goto(BASE + path, { waitUntil: 'networkidle' });
      const issues = await page.evaluate(() => {
        const out = [];
        document.querySelectorAll('img').forEach(i => { if (!i.hasAttribute('alt')) out.push('img without alt: ' + i.src); });
        document.querySelectorAll('input:not([type=hidden]), textarea, select').forEach(i => {
          if (i.closest('.hp')) return;
          const lbl = i.id && document.querySelector(`label[for="${i.id}"]`);
          if (!lbl && !i.getAttribute('aria-label')) out.push('field without label: ' + (i.name || i.id));
        });
        document.querySelectorAll('button, a').forEach(b => {
          const name = (b.textContent || '').trim() || b.getAttribute('aria-label') || b.getAttribute('title');
          if (!name) out.push('control without name: ' + b.outerHTML.slice(0, 80));
        });
        const ids = {}; document.querySelectorAll('[id]').forEach(e => { ids[e.id] = (ids[e.id] || 0) + 1; });
        Object.entries(ids).forEach(([k, v]) => { if (v > 1) out.push('duplicate id: ' + k); });
        const h1 = document.querySelectorAll('h1').length; if (h1 !== 1) out.push('h1 count = ' + h1);
        if (!document.documentElement.lang) out.push('missing html lang');
        return out;
      });
      report.push(`a11y ${path}: ${issues.length ? issues.join(' | ') : 'no issues found'}`);
    }
    // reduced motion: everything visible, no reveal hiding
    const rm = await browser.newContext({ viewport: { width: 1280, height: 900 }, reducedMotion: 'reduce' });
    const rp = await rm.newPage();
    await rp.goto(`${BASE}/?lang=en`, { waitUntil: 'networkidle' });
    report.push('reduced motion: hidden reveal sections = ' + await rp.$$eval('.reveal-pending', e => e.length));
    await rp.goto(`${BASE}/?lang=en#achievements`, { waitUntil: 'networkidle' });
    await rp.click('#achievements [data-fact]');
    report.push('reduced motion: fact back visible after tap = ' + await rp.$eval('#achievements [data-fact] .fact__back', e => getComputedStyle(e).opacity));
    await rm.close();
    // keyboard: first Tab focuses skip link
    await page.goto(`${BASE}/?lang=en`);
    await page.keyboard.press('Tab');
    report.push('first Tab focus: ' + await page.evaluate(() => document.activeElement.className + ' ' + document.activeElement.textContent.trim()));
    // page weight
    let bytes = 0;
    const p3 = await ctx.newPage();
    p3.on('response', async r => { try { bytes += (await r.body()).length; } catch (e) {} });
    await p3.goto(`${BASE}/?lang=en`, { waitUntil: 'networkidle' });
    report.push(`NFR-06 initial page weight (uncompressed): ${(bytes / 1024).toFixed(0)} KB`);
    const lcp = await p3.evaluate(() => new Promise(res => {
      new PerformanceObserver(l => { const e = l.getEntries(); res(Math.round(e[e.length - 1].startTime)); }).observe({ type: 'largest-contentful-paint', buffered: true });
      setTimeout(() => res('n/a'), 2000);
    }));
    report.push(`LCP (local): ${lcp} ms`);
    await ctx.close();
  }

  report.push('console/page errors: ' + (consoleErrors.length ? consoleErrors.join(' | ') : 'none'));
  console.log(report.join('\n'));
  await browser.close();
})();
