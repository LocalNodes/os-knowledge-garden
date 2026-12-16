// Phone-width layout of the fund, payment and voting screens.
//
// At 320, 360 and 390 px wide, on each screen:
//   1. the page doesn't scroll sideways (scrollWidth <= clientWidth);
//   2. nothing is cut off: no box ends past the right edge of a box that
//      clips it (overflow hidden or clip), and no box in the content has to
//      be scrolled sideways to show all of it (a table wider than its
//      scroll box);
//   3. the floating chat bar covers nothing a person must read or press:
//      every link, button, field and line of text in the content and the
//      footer can be scrolled to a place where the bar isn't over it, and
//      every control is clear of the bar once it has keyboard focus;
//   4. on the link form, the intro line and the "Network" label have space
//      between them.
// Then axe (WCAG 2.2 AA tags, the content block) must find nothing serious
// or critical. At 390 a viewport screenshot of each screen goes to
// PHONE_SHOTS_DIR (LN_PHONE_SHOTS=<dir>), for the before and after record.
//
// Runs in the steward project and opens each screen in a context of its
// own persona. Needs the lane site's web3 fixtures and seeds
// (seed-treasury.php, seed-governance.php), as treasury.spec.ts and
// governance.spec.ts do.
import { mkdirSync } from 'node:fs';
import { join } from 'node:path';
import { test, expect, type Browser, type Page } from '@playwright/test';
import { checkA11y } from './helpers/axe';
import { seedTreasury, type Treasury } from './helpers/treasury';
import {
  PERSONA_USERS,
  authFile,
  seedGovernance,
  sessionFor,
  setSponsor,
  type Governance,
  type Persona,
} from './helpers/governance-states';

const BASE_URL = process.env.LN_BASE_URL ?? 'https://fresh3.ddev.site';
const RESULTS_DIR = join(
  import.meta.dirname, '..', '..', '.planning', 'phases', '22.1-localnodes-brand-design-system', 'a11y', '22.1-phone',
);
const SHOTS_DIR = process.env.LN_PHONE_SHOTS;
const WIDTHS = [320, 360, 390];

interface Screen {
  key: string;
  persona: Persona;
  path: (t: Treasury, g: Governance) => string;
  /** Text that proves the screen is the right one. */
  expect: string | RegExp;
  /** The axe scope (default: the content block and the h1). */
  scope?: string[];
  /** Check 4, the link form's intro and its first field. */
  linkForm?: boolean;
  /** The chat bar is on this screen (default true; the admin theme has none). */
  chat?: boolean;
}

const SCREENS: Screen[] = [
  { key: 'fund-filled-organizer', persona: 'steward', path: (t) => `/group/${t.groups.filled}/treasury`, expect: 'Group fund' },
  { key: 'fund-filled-member', persona: 'member', path: (t) => `/group/${t.groups.filled}/treasury`, expect: 'Group fund' },
  { key: 'payment-approve-organizer', persona: 'steward', path: (t) => `/group/${t.groups.filled}/treasury/transaction/${t.payments.approve}`, expect: 'Approve' },
  { key: 'payment-ready-member', persona: 'member', path: (t) => `/group/${t.groups.filled}/treasury/transaction/${t.payments.ready}`, expect: 'Ready to send' },
  { key: 'link-empty-organizer', persona: 'steward', path: (t) => `/group/${t.groups.empty}/treasury/link`, expect: 'Linking only reads the account.', linkForm: true },
  { key: 'link-replace-organizer', persona: 'steward', path: (t) => `/group/${t.groups.filled}/treasury/link`, expect: 'Linking only reads the account.', linkForm: true },
  { key: 'votes-list-member', persona: 'member', path: (_t, g) => `/group/${g.groups.ready}/votes`, expect: 'How this group votes' },
  { key: 'proposal-open-voter', persona: 'voter', path: (_t, g) => `/group/${g.groups.ready}/votes/${g.proposals.open_payment}`, expect: 'How do you vote?' },
  { key: 'approve-members-organizer', persona: 'steward', path: (_t, g) => `/group/${g.groups.ready}/votes/members`, expect: 'Waiting for approval' },
  { key: 'network-fees-sitemanager', persona: 'sitemanager', path: () => '/admin/community/network-fees', expect: 'Spent in the last 24 hours', scope: ['main'], chat: false },
];

interface Faults {
  sideways: { scrollWidth: number; clientWidth: number; wider: string[] };
  clipped: string[];
  covered: string[];
  coveredOnFocus: string[];
  linkGap: number | null;
  chatBar: boolean;
}

/** Checks 1 to 4, measured in the page. */
async function measure(page: Page, linkForm: boolean): Promise<Faults> {
  return page.evaluate(async (linkForm) => {
    const doc = document.documentElement;
    const label = (el: Element) => {
      const text = (el.textContent ?? '').trim().replace(/\s+/g, ' ').slice(0, 40);
      const cls = String((el as HTMLElement).className || '').split(' ')[0];
      return `${el.tagName.toLowerCase()}${cls ? '.' + cls : ''} "${text}"`;
    };
    const visible = (el: Element) => {
      const r = el.getBoundingClientRect();
      const s = getComputedStyle(el);
      return r.width > 0 && r.height > 0 && s.visibility !== 'hidden' && s.display !== 'none';
    };

    // 1. Sideways scroll, with the boxes that cause it.
    const wider = Array.from(document.querySelectorAll('body *'))
      .filter((el) => {
        const r = el.getBoundingClientRect();
        if (r.width === 0 || r.right <= doc.clientWidth + 1) return false;
        for (let p = el.parentElement; p && p !== document.body; p = p.parentElement) {
          const o = getComputedStyle(p).overflowX;
          if (o !== 'visible') return false;
        }
        return getComputedStyle(el).position !== 'fixed';
      })
      .slice(0, 10)
      .map((el) => `${label(el)} right=${Math.round(el.getBoundingClientRect().right)}`);

    // 2. Cut off: a box past the right edge of the nearest ancestor that
    // clips without scrolling. Content and footer only.
    const roots = Array.from(document.querySelectorAll('main, #block-socialblue-content, footer'));
    const clipped: string[] = [];
    for (const root of roots) {
      for (const el of Array.from(root.querySelectorAll('*'))) {
        if (!visible(el) || el.closest('.ai-deepchat')) continue;
        const r = el.getBoundingClientRect();
        for (let p = el.parentElement; p && p !== document.body; p = p.parentElement) {
          const o = getComputedStyle(p).overflowX;
          if (o === 'visible') continue;
          // A visually hidden box (1px, clipped) is for screen readers only.
          const pr = p.getBoundingClientRect();
          if (pr.width <= 1 || pr.height <= 1) break;
          if ((o === 'hidden' || o === 'clip') && r.right > pr.right + 1) {
            clipped.push(`${label(el)} right=${Math.round(r.right)} > ${label(p).split(' ')[0]} right=${Math.round(p.getBoundingClientRect().right)}`);
          }
          break;
        }
      }
    }

    // 2b. A box inside the content that has to be scrolled sideways to see
    // all of it (a table wider than its scroll box): a phone reader rarely
    // finds the hidden part, so it counts as cut off too. The group tab bar
    // is meant to scroll; it isn't inside the content block.
    const content = document.querySelector('#block-socialblue-content') ?? document.querySelector('main');
    for (const el of content ? [content, ...Array.from(content.querySelectorAll('*'))] : []) {
      if (!visible(el)) continue;
      const o = getComputedStyle(el).overflowX;
      if ((o === 'auto' || o === 'scroll') && el.scrollWidth > el.clientWidth + 1) {
        clipped.push(`${label(el).split(' ')[0]} scrolls sideways: ${el.scrollWidth} > ${el.clientWidth}`);
      }
    }

    // 3. The chat bar over something a person must read or press.
    const bar = document.querySelector('.ai-deepchat.chat-container');
    const targets = roots.flatMap((root) => Array.from(root.querySelectorAll(
      'a[href], button, input:not([type=hidden]), select, textarea, label, legend, h1, h2, h3, h4, p, li, td, th, dt, dd, .description, .help-block',
    ))).filter((el) => visible(el) && !el.closest('.ai-deepchat') && !el.closest('.visually-hidden'));
    const overBar = (el: Element) => {
      if (!bar) return false;
      const r = el.getBoundingClientRect();
      const b = bar.getBoundingClientRect();
      // Any overlap of the element's box with the bar's box, inside the window.
      const top = Math.max(r.top, b.top, 0);
      const bottom = Math.min(r.bottom, b.bottom, window.innerHeight);
      const left = Math.max(r.left, b.left);
      const right = Math.min(r.right, b.right);
      return bottom - top > 1 && right - left > 1;
    };
    const covered: string[] = [];
    const coveredOnFocus: string[] = [];
    if (bar && visible(bar)) {
      const end = doc.scrollHeight - window.innerHeight;
      for (const el of targets) {
        // Clear in at least one place: element centred, its bottom at the
        // window's bottom less nothing, or the page at its very end.
        const r = el.getBoundingClientRect();
        const absTop = r.top + window.scrollY;
        const tries = [
          absTop - (window.innerHeight - r.height) / 2,
          absTop - 80,
          end,
        ];
        let clear = false;
        for (const y of tries) {
          window.scrollTo(0, Math.max(0, Math.min(end, y)));
          const now = el.getBoundingClientRect();
          if (now.top >= 0 && now.bottom <= window.innerHeight && !overBar(el)) { clear = true; break; }
          // Taller than the window: clear if its last line is clear at the end.
          if (now.height > window.innerHeight - 100 && !overBar(el)) { clear = true; break; }
        }
        if (!clear) covered.push(label(el));
      }
      // Keyboard focus scrolls the control into view (scroll-padding).
      window.scrollTo(0, 0);
      for (const el of targets.filter((e) => e.matches('a[href], button, input, select, textarea'))) {
        (el as HTMLElement).focus();
        if (document.activeElement !== el) continue;
        if (overBar(el)) coveredOnFocus.push(label(el));
      }
      (document.activeElement as HTMLElement | null)?.blur();
      window.scrollTo(0, 0);
    }

    // 4. Space between the link form's intro and its first field.
    let linkGap: number | null = null;
    if (linkForm) {
      const intro = Array.from(document.querySelectorAll('form p')).find((p) => /Linking only reads the account/.test(p.textContent ?? ''));
      const next = intro?.nextElementSibling;
      if (intro && next) {
        const field = next.querySelector('legend, label') ?? next;
        linkGap = Math.round(field.getBoundingClientRect().top - intro.getBoundingClientRect().bottom);
      }
    }

    return {
      sideways: { scrollWidth: doc.scrollWidth, clientWidth: doc.clientWidth, wider },
      clipped: Array.from(new Set(clipped)).slice(0, 15),
      covered: covered.slice(0, 15),
      coveredOnFocus: coveredOnFocus.slice(0, 15),
      linkGap,
      chatBar: !!bar && visible(bar),
    };
  }, linkForm);
}

let treasury: Treasury;
let gov: Governance;

test.beforeAll(async () => {
  test.setTimeout(300_000);
  treasury = seedTreasury();
  gov = seedGovernance();
  setSponsor('configured');
  for (const persona of ['voter', 'sitemanager'] as const) {
    await sessionFor(PERSONA_USERS[persona], persona, BASE_URL);
  }
});

async function open(browser: Browser, s: Screen, width: number) {
  const context = await browser.newContext({
    baseURL: BASE_URL,
    storageState: authFile(s.persona),
    ignoreHTTPSErrors: true,
    viewport: { width, height: 740 },
    reducedMotion: 'reduce',
  });
  const page = await context.newPage();
  const response = await page.goto(s.path(treasury, gov));
  expect(response?.status(), `${s.key} answers 200`).toBe(200);
  // No redirect: the screen measured is the one asked for.
  expect(new URL(page.url()).pathname, `${s.key} stays on its own path`).toBe(s.path(treasury, gov));
  await expect(page.getByText(s.expect).first()).toBeVisible();
  // Streamed fund cards and the chat bar settle.
  await expect(page.locator('.group-fund-card--loading')).toHaveCount(0, { timeout: 30_000 });
  await page.waitForTimeout(500);
  return { context, page };
}

for (const s of SCREENS) {
  for (const width of WIDTHS) {
    test(`${s.key} at ${width}: fits, nothing cut off or covered`, async ({ browser }, testInfo) => {
      test.skip(testInfo.project.name !== 'steward', 'runs once, in the steward project');
      test.setTimeout(180_000);
      const { context, page } = await open(browser, s, width);
      try {
        if (SHOTS_DIR && width === 390) {
          mkdirSync(SHOTS_DIR, { recursive: true });
          await page.screenshot({ path: join(SHOTS_DIR, `${s.key}-390-full.png`), fullPage: true });
        }
        const f = await measure(page, !!s.linkForm);
        if (SHOTS_DIR && width === 390) {
          await page.evaluate(() => window.scrollTo(0, document.documentElement.scrollHeight));
          await page.screenshot({ path: join(SHOTS_DIR, `${s.key}-390-end.png`) });
          await page.evaluate(() => window.scrollTo(0, 0));
        }
        await checkA11y(page, `phone-${s.key}`, String(width), { include: s.scope ?? ['#block-socialblue-content', 'h1'], resultsDir: RESULTS_DIR });
        expect.soft(f.sideways.scrollWidth, `no sideways scroll ${JSON.stringify(f.sideways.wider)}`).toBeLessThanOrEqual(f.sideways.clientWidth);
        expect.soft(f.clipped, 'nothing cut off').toEqual([]);
        // Checks 3 only mean something with the bar on the page.
        expect.soft(f.chatBar, s.chat === false ? 'no chat bar on this screen' : 'the chat bar is on the page').toBe(s.chat !== false);
        expect.soft(f.covered, 'the chat bar covers nothing for good').toEqual([]);
        expect.soft(f.coveredOnFocus, 'a focused control is clear of the chat bar').toEqual([]);
        if (s.linkForm) {
          expect.soft(f.linkGap, 'space between the intro and the Network label').toBeGreaterThanOrEqual(8);
        }
      }
      finally {
        await context.close();
      }
    });
  }
}
