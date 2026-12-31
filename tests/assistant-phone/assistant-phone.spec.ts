// The assistant button on a phone stays in the window's bottom right corner,
// and covers nothing at the page's end.
//
// At 390 x 844, signed in, on each page the run names (a group's Decisions
// page with no decisions as its member and as its organizer, the front page,
// an event, an event's sign-up list as its organizer, a long text page):
//   1. as the page first loads and at its end, the closed assistant button is
//      16px from the window's right and bottom edges (what it meets as the
//      page loads is only logged);
//   2. scrolled to the end, no line of text is under the button, and the
//      content's last line of text ends above the button's top;
//   3. the button is the round 48px "AI" button: 48 x 48, fully round, its
//      visible text is "AI", and its accessible name ends in "AI" (the label
//      a person sees is in the name a screen reader gets, WCAG 2.5.3).
// Once, as the member at 390: the button opens the assistant (its question
// box shows), closes it (back to the round button) and opens it again.
// Reading down moves the button out of the window; scrolling up, the keyboard
// or either end of the page brings it back.
// The footer keeps its room for the floating button (121px, 141px from 900). At 599, 600 and 1280 the closed launcher's box and computed look are
// written to AP_OUT/launcher-<width>.json; with AP_BEFORE=<dir of the run
// before the change>, 600 and 1280 must equal that run's (desktop unchanged).
// Pictures of each page at 390 and 1280 go to AP_OUT.
//
// Environment (tests/assistant-phone/run.sh sets it from a walk site):
//   AP_BASE_URL, AP_LINK_MEMBER, AP_LINK_ORGANIZER, AP_LINK_EVENTOWNER (one-time
//   sign-in links), AP_PAGES (JSON: [{ who: 'member'|'organizer'|'eventowner',
//   path, name }]), AP_OUT,
//   AP_BEFORE (optional).
import { mkdirSync, readFileSync, writeFileSync, existsSync } from 'node:fs';
import { join } from 'node:path';
import { test, expect, type Browser, type Page } from '@playwright/test';
import { isAiEndpoint } from '../a11y/helpers/ai-guard';

const BASE = process.env.AP_BASE_URL ?? 'http://127.0.0.1:38080';
const OUT = process.env.AP_OUT ?? 'test-results/assistant-phone';
const BEFORE = process.env.AP_BEFORE;
const RUN = process.env.AP_RUN ?? String(process.pid);
// Saved sign-ins (session cookies of the throwaway site's accounts) stay in
// the ignored test-results folder, never beside the pictures.
const STATE_DIR = join(import.meta.dirname, '..', '..', 'test-results', 'assistant-phone-state');
mkdirSync(STATE_DIR, { recursive: true });
const PAGES: { who: 'member' | 'organizer' | 'eventowner'; path: string; name: string }[] = JSON.parse(process.env.AP_PAGES ?? '[]');
const LINKS: Record<string, string | undefined> = {
  member: process.env.AP_LINK_MEMBER,
  organizer: process.env.AP_LINK_ORGANIZER,
  eventowner: process.env.AP_LINK_EVENTOWNER,
};
const PHONE = { width: 390, height: 844 };
const DESKTOP = { width: 1280, height: 900 };

const CONTAINER = '.ai-deepchat.chat-container';
const HEADER = `${CONTAINER} .ai-deepchat--header`;
// The closed button: the bar that holds the header (the options menu is
// hidden while closed).
const BUTTON = `${CONTAINER} .ln-chat-bar`;

mkdirSync(OUT, { recursive: true });

const states: Record<string, string> = {};

async function signIn(browser: Browser, who: string): Promise<string> {
  if (states[who]) return states[who];
  // Kept on disk: after a failed test Playwright starts a new worker, and a
  // one-time link works only once.
  // Named for this run (AP_RUN), so a file from an earlier run is never used.
  const saved = join(STATE_DIR, `${RUN}-${who}.json`);
  if (existsSync(saved)) return (states[who] = saved);
  const link = LINKS[who];
  expect(link, `a one-time sign-in link for the ${who}`).toBeTruthy();
  const context = await browser.newContext({ viewport: PHONE });
  const page = await context.newPage();
  await page.goto(link!);
  // A one-time link may land on a form with a "Log in" button.
  const login = page.locator('form[id^="user-pass-reset"] [type=submit], #edit-submit').first();
  if (await login.isVisible().catch(() => false)) await login.click();
  await page.waitForLoadState('load');
  const file = saved;
  await context.storageState({ path: file });
  await context.close();
  states[who] = file;
  return file;
}

async function settle(page: Page): Promise<void> {
  await page.waitForLoadState('load');
  await expect(page.locator(HEADER)).toHaveAttribute('aria-expanded', 'false');
  await page.evaluate(() => document.fonts.ready);
  await page.waitForTimeout(300);
}

/** Visible controls, headings and tabs the button's box meets, as the page is now. */
async function covered(page: Page): Promise<{ button: DOMRectInit; hits: string[] }> {
  return page.evaluate(([buttonSel]) => {
    const b = document.querySelector(buttonSel)!.getBoundingClientRect();
    const label = (el: Element) => {
      const text = (el.textContent ?? '').trim().replace(/\s+/g, ' ').slice(0, 40);
      const cls = String((el as HTMLElement).className || '').split(' ')[0];
      return `${el.tagName.toLowerCase()}${cls ? '.' + cls : ''} "${text}"`;
    };
    // The part of an element that can be seen: its box cut by every ancestor
    // that clips, and by the window.
    const seen = (el: Element) => {
      let r = el.getBoundingClientRect();
      let left = r.left, top = r.top, right = r.right, bottom = r.bottom;
      for (let p = el.parentElement; p && p !== document.documentElement; p = p.parentElement) {
        const s = getComputedStyle(p);
        if (s.overflowX !== 'visible' || s.overflowY !== 'visible') {
          const q = p.getBoundingClientRect();
          if (s.overflowX !== 'visible') { left = Math.max(left, q.left); right = Math.min(right, q.right); }
          if (s.overflowY !== 'visible') { top = Math.max(top, q.top); bottom = Math.min(bottom, q.bottom); }
        }
      }
      left = Math.max(left, 0); top = Math.max(top, 0);
      right = Math.min(right, window.innerWidth); bottom = Math.min(bottom, window.innerHeight);
      return { left, top, right, bottom };
    };
    const shown = (el: Element) => {
      const s = getComputedStyle(el);
      const r = el.getBoundingClientRect();
      return r.width > 0 && r.height > 0 && s.visibility !== 'hidden' && s.display !== 'none' && Number(s.opacity) > 0;
    };
    const meets = (v: { left: number; top: number; right: number; bottom: number }) =>
      Math.min(v.right, b.right) - Math.max(v.left, b.left) > 0.5 && Math.min(v.bottom, b.bottom) - Math.max(v.top, b.top) > 0.5;
    const at = (v: { left: number; top: number; right: number; bottom: number }) =>
      `${Math.round(v.left)},${Math.round(v.top)}..${Math.round(v.right)},${Math.round(v.bottom)}`;
    const hits: string[] = [];
    // Controls and tabs: their whole box (a tab cut by its scrolling strip
    // counts only where it shows).
    const controls = 'a[href], button, input:not([type=hidden]), select, textarea, [role=button], [role=tab], [role=link], .nav-tabs li, .navbar-secondary li';
    for (const el of Array.from(document.querySelectorAll(controls))) {
      if (el.closest('.ai-deepchat') || !shown(el)) continue;
      const v = seen(el);
      if (meets(v)) hits.push(`${label(el)} at ${at(v)}`);
    }
    // Every line of text in the window (body text included).
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
    for (let n = walker.nextNode(); n; n = walker.nextNode()) {
      const host = n.parentElement;
      if (!host || !(n.textContent ?? '').trim() || host.closest('.ai-deepchat, script, style, noscript, template, .visually-hidden') || !shown(host)) continue;
      const range = document.createRange();
      range.selectNodeContents(n);
      for (const r of Array.from(range.getClientRects())) {
        if (r.width < 1 || r.height < 1) continue;
        const c = seen(host);
        const v = { left: Math.max(r.left, c.left), top: Math.max(r.top, c.top), right: Math.min(r.right, c.right), bottom: Math.min(r.bottom, c.bottom) };
        if (meets(v)) { hits.push(`the text "${(n.textContent ?? '').trim().slice(0, 40)}" at ${at(v)}`); break; }
      }
    }
    // Headings: their words (a heading's block runs the full width; its
    // words are what the button would cover).
    for (const el of Array.from(document.querySelectorAll('h1, h2, h3, h4, h5, h6'))) {
      if (el.closest('.ai-deepchat') || !shown(el)) continue;
      const range = document.createRange();
      range.selectNodeContents(el);
      for (const r of Array.from(range.getClientRects())) {
        if (r.width < 1 || r.height < 1) continue;
        const c = seen(el);
        const v = { left: Math.max(r.left, c.left), top: Math.max(r.top, c.top), right: Math.min(r.right, c.right), bottom: Math.min(r.bottom, c.bottom) };
        if (meets(v)) { hits.push(`${label(el)} (its words) at ${at(v)}`); break; }
      }
    }
    return { button: { x: b.left, y: b.top, width: b.width, height: b.height }, hits };
  }, [BUTTON]);
}

/** Scrolled to the end: the lowest line of text outside the assistant, and the button's top. */
async function lastLine(page: Page): Promise<{ textBottom: number; text: string; buttonTop: number; under: string[] }> {
  await page.evaluate(() => window.scrollTo(0, document.documentElement.scrollHeight));
  await page.waitForTimeout(300);
  return page.evaluate(([buttonSel]) => {
    const buttonTop = document.querySelector(buttonSel)!.getBoundingClientRect().top;
    const b = document.querySelector(buttonSel)!.getBoundingClientRect();
    let textBottom = -Infinity;
    let text = '';
    const under: string[] = [];
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
    for (let n = walker.nextNode(); n; n = walker.nextNode()) {
      if (!(n.textContent ?? '').trim()) continue;
      const el = n.parentElement!;
      if (el.closest('.ai-deepchat, script, style, noscript, template, .visually-hidden')) continue;
      const s = getComputedStyle(el);
      if (s.visibility === 'hidden' || s.display === 'none') continue;
      const range = document.createRange();
      range.selectNodeContents(n);
      for (const r of Array.from(range.getClientRects())) {
        if (r.width < 1 || r.height < 1 || r.bottom > window.innerHeight + 1 || r.right < 0 || r.left > window.innerWidth) continue;
        if (Math.min(r.right, b.right) - Math.max(r.left, b.left) > 0.5 && Math.min(r.bottom, b.bottom) - Math.max(r.top, b.top) > 0.5) {
          under.push((n.textContent ?? '').trim().slice(0, 40));
        }
        // The page's last line of text above the footer: the content's.
        if (el.closest('.main-container') && r.bottom > textBottom) { textBottom = r.bottom; text = (n.textContent ?? '').trim().slice(0, 40); }
      }
    }
    return { textBottom, text, buttonTop, under };
  }, [BUTTON]);
}

/** How far the closed button is from the window's right and bottom edges. */
async function corner(page: Page): Promise<[number, number]> {
  return page.locator(BUTTON).evaluate((e) => {
    const r = e.getBoundingClientRect();
    return [Math.round(document.documentElement.clientWidth - r.right), Math.round(window.innerHeight - r.bottom)];
  });
}

/** The closed launcher's box and look, to compare before and after. */
async function launcherLook(page: Page) {
  return page.evaluate(([c, bar, header]) => {
    const pick = (sel: string, props: string[]) => {
      const el = document.querySelector(sel)!;
      const r = el.getBoundingClientRect();
      const s = getComputedStyle(el);
      return { box: [r.left, r.top, r.width, r.height].map((v) => Math.round(v * 10) / 10), ...Object.fromEntries(props.map((p) => [p, s.getPropertyValue(p)])) };
    };
    const common = ['position', 'right', 'bottom', 'border-radius', 'background-color', 'color', 'padding', 'display', 'font-size'];
    return {
      container: pick(c, common),
      bar: pick(bar, common),
      header: pick(header, common),
      name: pick(`${header} .ln-assistant-name`, ['display', 'font-size']),
      label: pick(`${header} .ln-ai-label`, ['border-top-width', 'font-size', 'padding']),
    };
  }, [CONTAINER, BUTTON, HEADER]);
}

test.describe('the assistant button at 390 stays in the corner', () => {
  for (const p of PAGES) {
    test(`${p.name} (${p.who})`, async ({ browser }) => {
      const context = await browser.newContext({ viewport: PHONE, storageState: await signIn(browser, p.who) });
      const page = await context.newPage();
      await page.goto(`${BASE}${p.path}`);
      await settle(page);
      await page.screenshot({ path: join(OUT, `${p.name}-${p.who}-phone.png`) });
      const atLoad = await covered(page);
      const cornerAtLoad = await corner(page);
      console.log(`AT LOAD ${p.name} ${p.who}: button ${JSON.stringify(atLoad.button)}; meets ${atLoad.hits.length ? atLoad.hits.join(' | ') : 'nothing'}`);
      const end = await lastLine(page);
      const cornerAtEnd = await corner(page);
      await page.screenshot({ path: join(OUT, `${p.name}-${p.who}-phone-end.png`) });
      console.log(`AT END ${p.name} ${p.who}: last text "${end.text}" ends at ${end.textBottom.toFixed(1)}, button top ${end.buttonTop.toFixed(1)}; text under the button: ${end.under.length ? end.under.join(' | ') : 'none'}`);
      // What a person sees: the rendered text without the visually hidden spoken name.
      const name = await page.locator(HEADER).evaluate((e) => {
        const hidden = e.querySelector('.visually-hidden') as HTMLElement | null;
        const spoken = hidden?.innerText ?? '';
        return (e as HTMLElement).innerText.replace(spoken, '').replace(/\s+/g, ' ').trim();
      });
      const accName = await page.locator(HEADER).evaluate((e) => {
        // The header's name is its content (template): every text node that
        // is not aria-hidden.
        let s = '';
        const walk = (n: Node) => {
          if (n.nodeType === Node.ELEMENT_NODE && (n as Element).getAttribute('aria-hidden') === 'true') return;
          if (n.nodeType === Node.TEXT_NODE) s += n.textContent;
          n.childNodes.forEach(walk);
        };
        walk(e);
        return s.replace(/\s+/g, ' ').trim();
      });
      const shape = await page.locator(BUTTON).evaluate((e) => {
        const r = e.getBoundingClientRect();
        return { width: r.width, height: r.height, radius: getComputedStyle(e).borderTopLeftRadius };
      });
      console.log(`BUTTON ${p.name} ${p.who}: visible "${name}", accessible name "${accName}", ${JSON.stringify(shape)}`);
      // Desktop picture of the same page.
      await page.setViewportSize(DESKTOP);
      await page.evaluate(() => window.scrollTo(0, 0));
      await page.waitForTimeout(300);
      await page.screenshot({ path: join(OUT, `${p.name}-${p.who}-desktop.png`) });
      await context.close();

      expect.soft(cornerAtLoad, 'as the page loads, the button is in the bottom right corner').toEqual([16, 16]);
      expect.soft(cornerAtEnd, 'scrolled to the end, it is still there').toEqual([16, 16]);
      expect.soft(end.under, 'scrolled to the end, no line of text is under the button').toEqual([]);
      expect.soft(end.textBottom, `scrolled to the end, the last line ("${end.text}") ends above the button`).toBeLessThanOrEqual(end.buttonTop);
      expect.soft(name, 'the button reads "AI"').toBe('AI');
      expect.soft(accName, 'the accessible name ends in the visible "AI"').toMatch(/AI$/);
      expect.soft([Math.round(shape.width), Math.round(shape.height)], 'the button is 48 x 48').toEqual([48, 48]);
      expect.soft(parseFloat(shape.radius), 'the button is round').toBeGreaterThanOrEqual(24);
    });
  }
});

for (const width of [390, 320]) {
  test(`"Post" stays out of the button's column at ${width} (member)`, async ({ browser }) => {
    const context = await browser.newContext({ viewport: { ...PHONE, width }, storageState: await signIn(browser, 'member') });
    const page = await context.newPage();
    await page.goto(`${BASE}/stream`);
    await settle(page);
    const post = page.locator('form.form--post-create > .form-submit');
    await expect(post).toBeVisible();
    const [postBox, button] = [(await post.boundingBox())!, (await page.locator(BUTTON).boundingBox())!];
    await context.close();
    expect(postBox.x + postBox.width, 'wherever the page is scrolled, the button can not cover "Post"').toBeLessThanOrEqual(button.x);
  });
}

test('the button moves aside while the page is read down at 390 (member)', async ({ browser }) => {
  const context = await browser.newContext({ viewport: PHONE, storageState: await signIn(browser, 'member') });
  const page = await context.newPage();
  await page.goto(`${BASE}/stream`);
  await settle(page);
  // Room to scroll, whatever the throwaway site holds.
  await page.evaluate(() => { document.querySelector<HTMLElement>('.main-container')!.style.minHeight = '3000px'; });
  const top = () => page.locator(BUTTON).evaluate((e) => Math.round(e.getBoundingClientRect().top));
  const to = (y: number) => page.evaluate((v) => window.scrollTo(0, v), y);
  const corner = PHONE.height - 16 - 48;
  expect(await top(), 'as the page loads it is in the corner').toBe(corner);
  await to(600);
  await expect.poll(top, 'reading down, it is out of the window').toBeGreaterThanOrEqual(PHONE.height);
  await page.locator(HEADER).focus();
  await page.keyboard.press('Shift');
  await expect.poll(top, 'the keyboard brings it back').toBe(corner);
  await page.locator(HEADER).evaluate((e) => (e as HTMLElement).blur());
  await expect.poll(top).toBeGreaterThanOrEqual(PHONE.height);
  await to(400);
  await expect.poll(top, 'scrolling up brings it back').toBe(corner);
  await context.close();
});

test('the button opens and closes the assistant at 390 (member)', async ({ browser }) => {
  const p = PAGES.find((x) => x.who === 'member')!;
  const context = await browser.newContext({ viewport: PHONE, storageState: await signIn(browser, 'member') });
  const page = await context.newPage();
  // Only the AI endpoints are stopped (nothing is asked); the chatbot's own
  // scripts load, so the panel really works.
  await page.route((url) => isAiEndpoint(url.toString()), (r) => r.abort());
  await page.goto(`${BASE}${p.path}`);
  await settle(page);
  await page.locator(HEADER).click();
  await expect(page.locator(HEADER)).toHaveAttribute('aria-expanded', 'true');
  await expect(page.locator(`${CONTAINER} deep-chat`)).toBeVisible();
  // The chat has started: its question box shows.
  await expect(page.locator(`${CONTAINER} deep-chat #text-input`), 'open, the question box shows').toBeVisible();
  const open = await page.locator(CONTAINER).evaluate((e) => { const r = e.getBoundingClientRect(); return { left: r.left, right: r.right, top: r.top, bottom: r.bottom }; });
  console.log(`OPEN 390: panel ${JSON.stringify(open)}`);
  await page.screenshot({ path: join(OUT, 'open-member-phone.png') });
  expect(open.left, 'the open panel starts inside the window').toBeGreaterThanOrEqual(0);
  expect(open.right, 'the open panel ends inside the window').toBeLessThanOrEqual(PHONE.width + 0.5);
  await page.locator(HEADER).click();
  await expect(page.locator(HEADER)).toHaveAttribute('aria-expanded', 'false');
  await page.waitForTimeout(400);
  const closed = await page.locator(BUTTON).evaluate((e) => { const r = e.getBoundingClientRect(); return [Math.round(r.width), Math.round(r.height)]; });
  console.log(`CLOSED AGAIN 390: button ${closed.join('x')}`);
  expect(closed, 'closed again, the button is the round 48px button').toEqual([48, 48]);
  // And it is there to press again: shown, and on top at its middle.
  await page.locator(HEADER).scrollIntoViewIfNeeded();
  await expect(page.locator(HEADER)).toBeVisible();
  const onTop = await page.locator(HEADER).evaluate((e) => {
    const r = e.getBoundingClientRect();
    const hit = document.elementFromPoint(r.left + r.width / 2, r.top + r.height / 2);
    return !!hit && e.contains(hit);
  });
  expect(onTop, 'closed again, nothing sits on the button').toBe(true);
  await page.locator(HEADER).click();
  await expect(page.locator(HEADER), 'closed again, it opens the assistant again').toHaveAttribute('aria-expanded', 'true');
  await expect(page.locator(`${CONTAINER} deep-chat #text-input`), 'opened again, the question box shows').toBeVisible();
  await page.screenshot({ path: join(OUT, 'reopen-member-phone.png') });
  await context.close();
});

test('the launcher at 599, 600 and 1280 (desktop unchanged)', async ({ browser }) => {
  const p = PAGES.find((x) => x.who === 'member')!;
  const looks: Record<number, unknown> = {};
  const footers: Record<number, string> = {};
  for (const width of [599, 600, 1280]) {
    const context = await browser.newContext({ viewport: { width, height: 900 }, storageState: await signIn(browser, 'member') });
    const page = await context.newPage();
    await page.goto(`${BASE}${p.path}`);
    await settle(page);
    looks[width] = await launcherLook(page);
    footers[width] = await page.evaluate(() => getComputedStyle(document.querySelector('.site-footer')!).paddingBottom);
    console.log(`FOOTER PADDING ${width}: ${footers[width]}`);
    writeFileSync(join(OUT, `launcher-${width}.json`), JSON.stringify(looks[width], null, 2) + '\n');
    console.log(`LAUNCHER ${width}: ${JSON.stringify(looks[width])}`);
    await context.close();
  }
  // The footer keeps the room for the floating button at every width
  // (ln-overrides.css: socialblue's 25px, 45px from 900, plus 96px).
  expect(footers[599], 'at 599 the footer keeps its room').toBe('121px');
  expect(footers[600], 'at 600 the footer keeps its room').toBe('121px');
  expect(footers[1280], 'at 1280 the footer keeps its room').toBe('141px');
  if (BEFORE) {
    for (const width of [600, 1280]) {
      const file = join(BEFORE, `launcher-${width}.json`);
      expect(existsSync(file), `the run before the change wrote ${file}`).toBe(true);
      expect(looks[width], `at ${width} the launcher is as before the change`).toEqual(JSON.parse(readFileSync(file, 'utf8')));
    }
  }
});
