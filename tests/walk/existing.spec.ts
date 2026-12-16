// The cut walk's existing-site leg: a cut's new or changed pages, opened
// signed in as a group's member and organizer on a site that was installed
// before the cut and then started on it (tests/walk/existing.sh sets all of it).
//
// For each page and walker: the answer (status, where it ended, the h1), a
// desktop and a phone-width (390 px) screenshot, and the look checks a script
// can make, against a neighbouring page of the same kind when the list names one:
//   - the group header is there (a group page);
//   - the page's own tab is there, active, and in view in the tab strip;
//   - the title is there, visible, and not covered by another element;
//   - there is at least one button or button-styled link in the page's content.
// At phone width (390 px), on every listed page, nothing fixed or stuck (the
// assistant button first of all) may sit over a heading, a tab, a link or a
// button, at the first screen and at the end of the page; at the end no text
// line may be under it and the last text line must end above it. An overlap is a BROKEN LOOK line and
// fails the leg (the laptop lead, 11-26).
// A miss on the first three is a BROKEN LOOK line. The fourth, and whatever a
// script cannot see, is a "look required" line naming the screenshots: a
// person looks at each one before the cut is handed over (README).
//
// The approved canvas is the acceptance test. A page that names its approved
// canvas screen (`canvas`) is drawn beside it in one picture at each width,
// and every visitor word (`word`) and control (`control`) the list names for
// it is looked for on the built page. A missing word or control, or a link
// that leads elsewhere than the list says, is a NOT AS CANVAS line unless a
// `named` line gives it as a NAMED CHANGE with its reason. The layout and what
// each control does when used are a person's look (a "look required" line).
// A page with no canvas line falls back to its neighbour and says
// "no approved screen".
//
// Read-only: every request that is not a GET, every outside host and every
// WebSocket is stopped. The one exception is a people-list step (`action`
// under /admin/people): the list's form and its bulk-action pages may be sent,
// never with a group chosen, so nobody is added to a group. The one-time sign-in links are never printed.
import { test, expect, type Page, type BrowserContext, type Browser } from '@playwright/test';
import { existsSync, mkdirSync, readFileSync, appendFileSync, writeFileSync } from 'node:fs';
import { join, resolve } from 'node:path';
import { pathToFileURL } from 'node:url';

function need(name: string): string {
  const v = process.env[name];
  if (!v) {
    throw new Error(`${name} is not set; run tests/walk/existing.sh.`);
  }
  return v;
}

// The group's member and organizer; the member and organizer of a group whose
// every way in needs approval ({approval_group}); an administrator who runs no
// group, one who runs the walked group, a site manager in no group, and the
// site's first account (uid 1), which only opens pages: no step runs as it.
const WALKERS = ['member', 'organizer', 'approval-member', 'approval-organizer', 'admin-none', 'admin-runs', 'sitemanager', 'first-account'] as const;
type Walker = typeof WALKERS[number];
const BASE = need('WALK_BASE_URL').replace(/\/+$/, '');
const ORIGIN = new URL(BASE).origin;
const OUT = need('WALK_OUT');
const GROUP = need('WALK_GROUP');
const LINKS: Record<Walker, string> = {
  member: 'WALK_LINK_MEMBER', organizer: 'WALK_LINK_ORGANIZER',
  'approval-member': 'WALK_LINK_APPROVAL_MEMBER', 'approval-organizer': 'WALK_LINK_APPROVAL_ORGANIZER',
  'admin-none': 'WALK_LINK_ADMIN_NONE', 'admin-runs': 'WALK_LINK_ADMIN_RUNS', sitemanager: 'WALK_LINK_SITEMANAGER',
  'first-account': 'WALK_LINK_FIRST_ACCOUNT',
};
// Which site this is: "fresh" (installed from the cut itself) or "moved" (a
// site of the cut before, started on the cut). An expect line may name one;
// it then applies only there.
const KIND = process.env.WALK_SITE_KIND === 'fresh' ? 'fresh' : 'moved';

// Canvas screens are found under WALK_CANVAS_DIR (default the lead-handoff
// folder), then under the repository (the house canvas sits in .planning/).
const CANVAS_DIRS = [process.env.WALK_CANVAS_DIR || join(process.env.HOME ?? '', 'Code/localnodes/lead-handoff'), process.cwd()];

interface Control { label: string; to: string | null }
interface Entry {
  walkers: Walker[]; path: string; neighbour: string | null;
  canvas: { desktop: string; phone: string } | null; state: string;
  words: string[]; controls: Control[]; named: Map<string, string>;
  // A people-list step (`action`): the bulk action to choose, what is expected,
  // and the button pressed with no group chosen.
  action: string | null; expect: string[]; submit: string | null;
}
// Expect lines that hold for the page itself (any page): how it answers, and
// form fields that must or must not be on it.
const PAGE_EXPECT = /^(open|refused|sent away|not found|field .+|no field .+)$/;
const EVENT = process.env.WALK_EVENT ?? '';
const APPROVAL_GROUP = process.env.WALK_APPROVAL_GROUP ?? '';
const ROUND = process.env.WALK_ROUND ?? '';
const MEMBER_UID = process.env.WALK_MEMBER_UID ?? '';
const MEMBERS_ONLY_GROUP = process.env.WALK_MEMBERS_ONLY_GROUP ?? '';
// Ids the cut's own seed prints (WALK_SEED_AFTER): a site page, a topic in a group
// anyone can read, a topic in a members-only group, a post a member has not reported.
const SEEDED: Array<[string, string, string]> = [
  ['site_page', process.env.WALK_SITE_PAGE ?? '', 'WALK_SITE_PAGE'],
  ['open_topic', process.env.WALK_OPEN_TOPIC ?? '', 'WALK_OPEN_TOPIC'],
  ['closed_topic', process.env.WALK_CLOSED_TOPIC ?? '', 'WALK_CLOSED_TOPIC'],
  ['post', process.env.WALK_POST ?? '', 'WALK_POST'],
];
const fill = (p: string) => {
  if (p.includes('{event}') && !EVENT) throw new Error('{event} in the pages file, but no event was found or made (WALK_EVENT).');
  if (p.includes('{approval_group}') && !APPROVAL_GROUP) throw new Error('{approval_group} in the pages file, but no group whose every way in needs approval was found (WALK_APPROVAL_GROUP).');
  if (p.includes('{round}') && !ROUND) throw new Error('{round} in the pages file, but no open decision was found or made (WALK_ROUND).');
  if (p.includes('{member_uid}') && !MEMBER_UID) throw new Error('{member_uid} in the pages file, but the member\'s account was not read (WALK_MEMBER_UID).');
  if (p.includes('{members_only_group}') && !MEMBERS_ONLY_GROUP) throw new Error('{members_only_group} in the pages file, but no members-only group was found on the site (WALK_MEMBERS_ONLY_GROUP).');
  for (const [token, value, setting] of SEEDED) {
    if (p.includes(`{${token}}`) && !value) throw new Error(`{${token}} in the pages file, but the cut's seed gave none (${setting}).`);
  }
  return SEEDED.reduce((out, [token, value]) => out.replace(new RegExp(`\\{${token}\\}`, 'g'), value),
    p.replace(/\{members_only_group\}/g, MEMBERS_ONLY_GROUP).replace(/\{member_uid\}/g, MEMBER_UID).replace(/\{group\}/g, GROUP).replace(/\{event\}/g, EVENT).replace(/\{approval_group\}/g, APPROVAL_GROUP).replace(/\{round\}/g, ROUND));
};
const ENTRIES: Entry[] = [];
for (const raw of readFileSync(need('WALK_PAGES'), 'utf8').split('\n')) {
  const l = raw.trim();
  if (!l || l.startsWith('#')) {
    continue;
  }
  if (/^\s/.test(raw)) {
    // An indented line belongs to the page above it.
    const last = ENTRIES[ENTRIES.length - 1];
    const m = /^(canvas|state|word|control|named|action|expect|submit)\s+(.+)$/.exec(l);
    if (!last || !m) {
      throw new Error(`Page list line not understood: "${l}" (indented lines: canvas <desktop screen> <phone screen> | state <words> | word <text> | control <label> [-> /path] | named <word or control> -- <reason> | action <bulk action> | expect [fresh|moved] <what> | submit <button>).`);
    }
    const [, key, rest] = m;
    if (key === 'action') {
      if (last.path !== '/admin/people') {
        throw new Error(`An action line belongs under /admin/people only: "${l}".`);
      }
      if (last.walkers.includes('first-account')) {
        throw new Error(`No step runs as the first account: "${l}".`);
      }
      last.action = rest;
    }
    else if (key === 'expect') {
      const sm = /^(?:(fresh|moved)\s+)?(.+)$/.exec(rest)!;
      const what = sm[2];
      if (!/^(not offered|no action .+|choices none|choices( \{[a-z_]+\})+|message .+)$/.test(what) && !PAGE_EXPECT.test(what)) {
        throw new Error(`Expect line not understood: "${l}" (expect [fresh|moved] then: open | refused | sent away | not found | field <css> | no field <css> | not offered | no action <label> | choices none | choices {group} | message <text>).`);
      }
      if (!sm[1] || sm[1] === KIND) {
        last.expect.push(what);
      }
    }
    else if (key === 'submit') {
      last.submit = rest;
    }
    else if (key === 'canvas') {
      const [desktop, phone] = rest.split(/\s+/);
      last.canvas = { desktop, phone: phone ?? desktop };
    }
    else if (key === 'state') {
      last.state = rest;
    }
    else if (key === 'word') {
      last.words.push(rest);
    }
    else if (key === 'control') {
      const [label, to] = rest.split(/\s+->\s+/);
      last.controls.push({ label: label.trim(), to: to ? fill(to.trim()) : null });
    }
    else {
      const [what, why] = rest.split(/\s+--\s+/);
      if (!why) {
        throw new Error(`A named change needs its reason: "${l}" (named <word or control> -- <reason>).`);
      }
      last.named.set(what.trim(), why.trim());
    }
    continue;
  }
  const [who, path, neighbour] = l.split(/\s+/);
  const names = who === 'both' ? ['member', 'organizer'] : who.split(',');
  const walkers = names.filter((w): w is Walker => (WALKERS as readonly string[]).includes(w));
  if (!path || !path.startsWith('/') || walkers.length !== names.length || walkers.length === 0) {
    throw new Error(`Page list line not understood: "${l}" (want: <walkers> /path [/neighbour]; walkers: both, or ${WALKERS.join(', ')}, comma-separated).`);
  }
  ENTRIES.push({ walkers, path: fill(path), neighbour: neighbour ? fill(neighbour) : null, canvas: null, state: '', words: [], controls: [], named: new Map(), action: null, expect: [], submit: null });
}

// A message is read only after a `submit` button is pressed.
for (const e of ENTRIES) {
  if (e.expect.some((x) => x.startsWith('message ')) && e.submit === null) {
    throw new Error(`An "expect message" line needs a "submit" line under the same page (${e.path}).`);
  }
}

interface Look { header: boolean; tabHref: string; tab: string; tabActive: boolean; tabInView: boolean; title: string; titleVisible: boolean; titleCovered: string; actions: number }

async function look(page: Page): Promise<Look> {
  return page.evaluate(() => {
    const visible = (el: Element | null) => {
      if (!el) {
        return false;
      }
      const r = el.getBoundingClientRect();
      const s = getComputedStyle(el);
      return r.width > 0 && r.height > 0 && s.visibility !== 'hidden' && s.display !== 'none' && Number(s.opacity) > 0;
    };
    const hero = document.querySelector('.block-group-hero-block, .hero__group');
    const header = visible(hero);
    const strip = document.querySelector('#block-socialblue-local-tasks');
    const active = strip?.querySelector('li.active a, a.is-active') ?? null;
    let tabInView = false;
    if (active && visible(active)) {
      const a = active.getBoundingClientRect();
      const box = (active.closest('.navbar-scrollable') ?? strip)!.getBoundingClientRect();
      tabInView = a.left >= box.left - 1 && a.right <= box.right + 1 && a.right <= window.innerWidth;
    }
    const h1 = document.querySelector('h1');
    let titleCovered = '';
    if (h1 && visible(h1)) {
      const r = h1.getBoundingClientRect();
      window.scrollTo(0, Math.max(0, window.scrollY + r.top - 100));
      const r2 = h1.getBoundingClientRect();
      if (r2.right <= 0 || r2.left >= window.innerWidth || r2.bottom <= 0 || r2.top >= window.innerHeight) {
        titleCovered = 'the edge of the screen (the title is outside the view)';
      }
      for (const [x, y] of [[r2.left + 4, r2.top + r2.height / 2], [r2.left + Math.min(r2.width, 120) / 2, r2.top + r2.height / 2]]) {
        const top = document.elementFromPoint(x, y);
        if (!top) {
          titleCovered = titleCovered || 'nothing at its place (the title is outside the view)';
          continue;
        }
        if (top === h1 || h1.contains(top)) {
          continue;
        }
        // Covered means something painted sits over the title: an element
        // with a background, or a control. A see-through box in front is not.
        let painted: Element | null = null;
        for (let el: Element | null = top; el && !el.contains(h1); el = el.parentElement) {
          const bg = getComputedStyle(el).backgroundColor;
          if (el.matches('a, button, input, select, textarea, img, svg') || !/^(transparent|rgba\(0, 0, 0, 0\))$/.test(bg)) {
            painted = el;
            break;
          }
        }
        if (top && painted && !titleCovered) {
          titleCovered = `${top.tagName.toLowerCase()}${top.id ? `#${top.id}` : ''}${top.classList.length ? `.${[...top.classList].slice(0, 3).join('.')}` : ''}`;
        }
      }
      window.scrollTo(0, 0);
    }
    // Buttons in the page, leaving out the site's top bar, the tab strip and the footer.
    const actions = Array.from(document.querySelectorAll('a.btn, button, input[type="submit"], a.button'))
      .filter((el) => visible(el) && !el.closest('header, .navbar-fixed-top, #block-socialblue-local-tasks, footer, .ln-liaison, [class*="chat"]')).length;
    return {
      header,
      tabHref: active ? new URL((active as HTMLAnchorElement).href, location.href).pathname : '',
      tab: (active?.textContent ?? '').replace(/\s+/g, ' ').trim(),
      tabActive: !!active,
      tabInView,
      title: (h1?.textContent ?? '').replace(/\s+/g, ' ').trim(),
      titleVisible: visible(h1),
      titleCovered,
      actions,
    };
  });
}

// A one-time link signs in once: the desktop context signs in and the phone
// context is given its session.
// Two walkers who are the same person are given the same link (existing.sh),
// so they share one sign-in: a used link no longer works.
const sessions: Record<string, Awaited<ReturnType<BrowserContext['storageState']>>> = {};

// The one exception to read-only: during a people-list step, the list's own
// form (/admin/people) and the bulk-action pages (/views-bulk-operations/...)
// may be sent. A form that names a group is never sent, so nobody is added.
let stepPosts = false;
const postAllowed = (r: { url(): string; postData(): string | null }) => {
  const u = new URL(r.url());
  if (!stepPosts || u.origin !== ORIGIN || !(u.pathname === '/admin/people' || u.pathname.startsWith('/views-bulk-operations/'))) {
    return false;
  }
  if (r.method() !== 'POST') {
    return false;
  }
  const body = r.postData() ?? '';
  // Any field whose name begins with "groups" (groups, groups[], groups%00 ...)
  // must be empty, in a url-encoded body or in any multipart part.
  const named = (n: string) => /^groups/i.test(n.replace(/\0/g, ''));
  const urlencoded = Array.from(new URLSearchParams(body)).filter(([n]) => named(n)).map(([, v]) => v);
  const multipart = Array.from(body.matchAll(/name="([^"]*)"[^]*?\r?\n\r?\n([^]*?)\r?\n--/g)).filter((m) => named(m[1])).map((m) => m[2]);
  return [...urlencoded, ...multipart].every((v) => v.trim() === '');
};

async function guard(context: BrowserContext): Promise<void> {
  await context.routeWebSocket(/.*/, (ws) => ws.close());
  await context.route('**/*', (route) => {
    const r = route.request();
    if (new URL(r.url()).origin !== ORIGIN || (r.method() !== 'GET' && !postAllowed(r))) {
      return route.abort();
    }
    return route.fallback();
  });
}

async function signIn(browser: Browser, who: Walker, width: number): Promise<BrowserContext> {
  const size = { viewport: { width, height: width < 600 ? 844 : 900 }, isMobile: width < 600 };
  const link = need(LINKS[who]);
  if (sessions[link]) {
    const again = await browser.newContext({ ...size, storageState: sessions[link] });
    await guard(again);
    return again;
  }
  const context = await browser.newContext(size);
  await guard(context);
  const page = await context.newPage();
  try {
    await page.goto(link, { timeout: 60_000 });
  }
  catch {
    await context.close();
    throw new Error(`The one-time sign-in link for the ${who} did not open.`);
  }
  await page.close();
  sessions[link] = await context.storageState();
  return context;
}

// What a fixed or stuck control covers at phone width. A control is a fixed
// element, or a sticky one while it is stuck, measured by its painted parts (a
// see-through wrapper does not count). The site's top bar (a full-width bar on
// the top edge) is left out: content scrolls under it by design. Checked at the
// first screen and at the end of the page, once the controls have stopped
// moving: headings, tabs, links and buttons at both; at the end every text line
// too, and the last text line must end above each control. A hit is confirmed
// by what the browser paints on top at points inside the overlap.
async function overlaps(page: Page): Promise<string[]> {
  return page.evaluate(async () => {
    const shown = (el: Element) => {
      const r = el.getBoundingClientRect();
      const s = getComputedStyle(el);
      return r.width > 0 && r.height > 0 && s.visibility !== 'hidden' && s.display !== 'none' && Number(s.opacity) > 0;
    };
    const name = (el: Element) => {
      const text = (el.textContent ?? '').replace(/\s+/g, ' ').trim().slice(0, 50);
      const label = text || el.getAttribute('aria-label') || el.getAttribute('title') || '';
      return `${el.tagName.toLowerCase()}${el.classList.length ? `.${[...el.classList].slice(0, 2).join('.')}` : ''}${label ? ` "${label}"` : ''}`;
    };
    const paints = (el: Element) => {
      const st = getComputedStyle(el);
      return el.matches('a, button, input, select, textarea, img, svg, canvas, video')
        || !/^(transparent|rgba\(0, 0, 0, 0\))$/.test(st.backgroundColor)
        || st.backgroundImage !== 'none'
        || Array.from(el.childNodes).some((n) => n.nodeType === Node.TEXT_NODE && (n.textContent ?? '').trim() !== '');
    };
    const floats = (el: Element) => {
      const st = getComputedStyle(el);
      if (st.position === 'fixed') {
        return true;
      }
      if (st.position !== 'sticky') {
        return false;
      }
      // A sticky element counts while it is stuck at its top or bottom offset.
      const r = el.getBoundingClientRect();
      return (st.top !== 'auto' && Math.abs(r.top - parseFloat(st.top)) < 1) || (st.bottom !== 'auto' && Math.abs(innerHeight - r.bottom - parseFloat(st.bottom)) < 1);
    };
    const floatingAncestor = (el: Element | null) => {
      for (; el; el = el.parentElement) {
        if (floats(el)) {
          return el;
        }
      }
      return null;
    };
    // The box a control paints: itself when it paints, else its painted parts.
    const paintedBox = (f: Element): DOMRect | null => {
      const parts = [f, ...Array.from(f.querySelectorAll('*'))].filter((el) => shown(el) && paints(el)).map((el) => el.getBoundingClientRect());
      if (!parts.length) {
        return null;
      }
      const left = Math.max(0, Math.min(...parts.map((r) => r.left)));
      const top = Math.max(0, Math.min(...parts.map((r) => r.top)));
      const right = Math.min(innerWidth, Math.max(...parts.map((r) => r.right)));
      const bottom = Math.min(innerHeight, Math.max(...parts.map((r) => r.bottom)));
      return right > left && bottom > top ? new DOMRect(left, top, right - left, bottom - top) : null;
    };
    const topBar = (f: Element, box: DOMRect) => box.top <= 2 && box.height <= 120 && box.width >= innerWidth * 0.9 && !!f;
    const controls = () => Array.from(document.querySelectorAll('body *'))
      .filter((el) => floats(el) && !floatingAncestor(el.parentElement) && shown(el))
      .map((el) => ({ el, box: paintedBox(el) }))
      .filter((c): c is { el: Element; box: DOMRect } => c.box !== null && !topBar(c.el, c.box));
    const meet = (a: DOMRect, b: DOMRect) => {
      const left = Math.max(a.left, b.left);
      const right = Math.min(a.right, b.right);
      const top = Math.max(a.top, b.top);
      const bottom = Math.min(a.bottom, b.bottom);
      return right - left > 2 && bottom - top > 2 ? new DOMRect(left, top, right - left, bottom - top) : null;
    };
    // Covered: at a point inside the overlap, the browser paints the control on top.
    const onTop = (f: Element, area: DOMRect) => {
      for (const fx of [0.2, 0.5, 0.8]) {
        for (const fy of [0.2, 0.5, 0.8]) {
          let hit = document.elementFromPoint(area.left + area.width * fx, area.top + area.height * fy);
          if (!hit || !f.contains(hit)) {
            continue;
          }
          for (; hit && hit !== f.parentElement; hit = hit.parentElement) {
            if (paints(hit)) {
              return true;
            }
          }
        }
      }
      return false;
    };
    const targets = () => Array.from(document.querySelectorAll('h1, h2, h3, h4, h5, h6, a[href], button, input[type="submit"], input[type="button"], [role="tab"], summary, .btn'))
      .filter((el) => shown(el));
    const textLines = () => {
      const lines: { text: string; rect: DOMRect; host: Element }[] = [];
      const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
      for (let n = walker.nextNode(); n; n = walker.nextNode()) {
        const host = n.parentElement;
        if (!host || !(n.textContent ?? '').trim() || !shown(host) || host.closest('script, style, noscript, template')) {
          continue;
        }
        const range = document.createRange();
        range.selectNodeContents(n);
        for (const rect of Array.from(range.getClientRects())) {
          if (rect.width > 0 && rect.height > 0 && rect.bottom > 0 && rect.top < innerHeight) {
            lines.push({ text: (n.textContent ?? '').replace(/\s+/g, ' ').trim().slice(0, 50), rect, host });
          }
        }
      }
      return lines;
    };
    const sleep = (ms: number) => new Promise((done) => setTimeout(done, ms));
    // Wait (up to 3 s) until the controls stop moving: a late launcher or a transition.
    const settle = async () => {
      let last = '';
      for (let i = 0; i < 15; i++) {
        await new Promise((done) => requestAnimationFrame(() => requestAnimationFrame(done)));
        const now = controls().map((c) => `${c.box.left},${c.box.top},${c.box.width},${c.box.height}`).join(';');
        if (i > 0 && now === last) {
          return;
        }
        last = now;
        await sleep(200);
      }
    };
    const found: string[] = [];
    // The laptop lead's ruling (11-26): on an administration page, the
    // administration theme's sticky page title (header.region.region-sticky)
    // is a bar the rows scroll under by design. It is left out only once the
    // page is scrolled; at the first screen it is still checked. The same
    // ruling (11-26) for its sticky table header (table.gin--sticky-table-header,
    // the copy of a long table's column heads that stays at the top while the
    // rows scroll under it).
    const adminTitleBar = (f: Element) => location.pathname.startsWith('/admin') && f.matches('header.region.region-sticky, table.gin--sticky-table-header');
    const check = (where: string, end: boolean) => {
      const lines = end ? textLines() : [];
      for (const { el: f, box } of controls()) {
        if (end && adminTitleBar(f)) {
          continue;
        }
        for (const t of targets()) {
          if (f.contains(t) || t.contains(f)) {
            continue;
          }
          const area = meet(box, t.getBoundingClientRect());
          if (area && onTop(f, area)) {
            found.push(`${where}: ${name(f)} covers ${name(t)}`);
          }
        }
        if (!end) {
          continue;
        }
        const own = lines.filter((l) => !f.contains(l.host) && !l.host.contains(f));
        for (const l of own) {
          const area = meet(box, l.rect);
          if (area && onTop(f, area)) {
            found.push(`${where}: ${name(f)} covers the text "${l.text}"`);
          }
        }
        // The last text line of the page ends above the control.
        const outside = own.filter((l) => !controls().some((c) => c.el.contains(l.host)));
        const last = outside.sort((a, b) => b.rect.bottom - a.rect.bottom)[0];
        if (last && last.rect.bottom > box.top + 1) {
          found.push(`${where}: the last text line "${last.text}" ends below the top of ${name(f)}`);
        }
      }
    };
    window.scrollTo(0, 0);
    await settle();
    check('at the first screen', false);
    window.scrollTo(0, document.documentElement.scrollHeight);
    await settle();
    check('at the end of the page', true);
    window.scrollTo(0, 0);
    return [...new Set(found)];
  });
}

async function visit(page: Page, path: string) {
  const response = await page.goto(BASE + path, { waitUntil: 'load', timeout: 90_000 }).catch(() => null);
  await page.waitForLoadState('networkidle', { timeout: 10_000 }).catch(() => undefined);
  const status = response?.status() ?? 0;
  const ended = new URL(page.url()).pathname;
  // A page asked for with a query (a filter in its address) is compared by
  // its path alone: the address the browser ends at carries no query here.
  const stayed = ended.replace(/\/+$/, '') === path.split(/[?#]/)[0].replace(/\/+$/, '');
  return { status, ended, stayed, opened: status > 0 && status < 400 && stayed };
}

// Words are compared with spaces folded and curly quotes made straight.
const plain = (t: string) => t.replace(/[\u2018\u2019]/g, "'").replace(/[\u201c\u201d]/g, '"').replace(/\s+/g, ' ').trim();

function findCanvas(ref: string): { file: string; hash: string } | null {
  const m = /^([^#?]+)([#?].*)?$/.exec(ref)!;
  for (const dir of CANVAS_DIRS) {
    const f = resolve(dir, m[1]);
    if (existsSync(f)) {
      return { file: f, hash: m[2] ?? '' };
    }
  }
  return null;
}

// The canvas screen as a picture at this width: a PNG as it is, an HTML canvas
// drawn at this width (its route after # or ?) with no network at all.
async function canvasPicture(browser: Browser, ref: string, width: number, out: string): Promise<string | null> {
  const found = findCanvas(ref);
  if (!found) {
    return null;
  }
  if (/\.png$/i.test(found.file)) {
    return found.file;
  }
  const context = await browser.newContext({ viewport: { width, height: width < 600 ? 844 : 900 } });
  await context.routeWebSocket(/.*/, (ws) => ws.close());
  await context.route('**/*', (route) => (/^(file|data):/.test(route.request().url()) ? route.fallback() : route.abort()));
  try {
    const page = await context.newPage();
    await page.goto(pathToFileURL(found.file).href + found.hash, { waitUntil: 'load', timeout: 30_000 });
    await page.waitForTimeout(500);
    await page.screenshot({ path: out, fullPage: true });
    // The canvas screen's own text, line by line, to help whoever lists its words.
    writeFileSync(out.replace(/\.png$/, '.txt'), `${await page.evaluate(() => document.body.innerText)}\n`);
    return out;
  }
  finally {
    await context.close();
  }
}

// One picture: the approved screen on the left, the built page on the right.
async function beside(browser: Browser, canvasPng: string, builtPng: string, title: string, width: number, out: string): Promise<void> {
  const data = (f: string) => `data:image/png;base64,${readFileSync(f).toString('base64')}`;
  const context = await browser.newContext({ viewport: { width: width * 2 + 48, height: 900 } });
  await context.routeWebSocket(/.*/, (ws) => ws.close());
  await context.route('**/*', (route) => (/^data:/.test(route.request().url()) ? route.fallback() : route.abort()));
  try {
    const page = await context.newPage();
    const esc = (t: string) => t.replace(/&/g, '&amp;').replace(/</g, '&lt;');
    await page.setContent(`<body style="margin:0;font:14px sans-serif;background:#fff"><p style="margin:8px 16px">${esc(title)}</p><div style="display:flex;gap:16px;padding:0 16px;align-items:flex-start"><figure style="margin:0;width:${width}px"><figcaption><b>Approved canvas</b></figcaption><img style="width:${width}px" src="${data(canvasPng)}"></figure><figure style="margin:0;width:${width}px"><figcaption><b>Built</b></figcaption><img style="width:${width}px" src="${data(builtPng)}"></figure></div></body>`);
    await page.screenshot({ path: out, fullPage: true });
  }
  finally {
    await context.close();
  }
}

// What the list names for the page, looked for on the built page (read only:
// nothing is clicked; a link's address is read, a button's effect is a person's
// look). Both sides are folded the same way: spaces, curly quotes, case for labels.
async function canvasChecks(page: Page, entry: Entry): Promise<{ missing: string[]; found: string[] }> {
  const wanted = entry.controls.filter((c) => !entry.named.has(c.label)).map((c) => ({ label: c.label, to: c.to }));
  const got = await page.evaluate((controls) => {
    const fold = (t: string) => t.replace(/[\u2018\u2019]/g, "'").replace(/[\u201c\u201d]/g, '"').replace(/\s+/g, ' ').trim();
    const visible = (el: Element) => {
      const r = el.getBoundingClientRect();
      const st = getComputedStyle(el);
      return r.width > 0 && r.height > 0 && st.visibility !== 'hidden' && st.display !== 'none';
    };
    // Controls only: links, buttons, and checkboxes or radios by their label.
    const els = Array.from(document.querySelectorAll('a[href], button, input[type="submit"], input[type="button"], input[type="checkbox"], input[type="radio"], summary, [role="button"]'))
      // A control counts only if a visitor can see it; a checkbox or radio
      // the theme draws through its label counts when that label is visible.
      .filter((el) => visible(el) || ((el instanceof HTMLInputElement) && ['checkbox', 'radio'].includes(el.type) && Array.from(el.labels ?? []).some(visible)));
    const said = (el: Element) => {
      if (el instanceof HTMLInputElement) {
        return ['submit', 'button'].includes(el.type) ? el.value : Array.from(el.labels ?? []).map((l) => l.textContent ?? '').join(' ');
      }
      return el.textContent || el.getAttribute('aria-label') || '';
    };
    return {
      text: fold(document.body.innerText),
      controls: controls.map((c) => {
        const label = fold(c.label).toLowerCase();
        const matches = els.filter((e) => fold(said(e)).toLowerCase().includes(label));
        const describe = (e: Element) => ({ tag: e.tagName.toLowerCase(), href: e instanceof HTMLAnchorElement ? e.href : '' });
        if (!c.to) {
          return { ok: matches.length > 0, seen: matches.map(describe) };
        }
        // A listed destination needs a link on this site that leads there.
        const want = new URL(c.to, location.href);
        // On this site only; a listed query or #part must match too.
        const hit = want.origin === location.origin ? matches.find((e) => {
          if (!(e instanceof HTMLAnchorElement)) {
            return false;
          }
          const u = new URL(e.href);
          return u.origin === location.origin && u.pathname.replace(/\/+$/, '') === want.pathname.replace(/\/+$/, '')
            && (!want.search || u.search === want.search) && (!want.hash || u.hash === want.hash);
        }) : undefined;
        return { ok: !!hit, seen: (hit ? [hit] : matches).map(describe) };
      }),
    };
  }, wanted);
  const missing: string[] = [];
  const found: string[] = [];
  for (const w of entry.words) {
    if (!entry.named.has(w)) {
      (got.text.includes(plain(w)) ? found : missing).push(`word "${w}"`);
    }
  }
  wanted.forEach((c, i) => {
    const g = got.controls[i];
    const seen = g.seen.map((x) => `${x.tag}${x.href ? ` to ${x.href}` : ''}`).join(', ');
    if (g.ok) {
      found.push(`control "${c.label}" (${seen}${c.to ? '' : "; what it does is a person's look"})`);
    }
    else if (g.seen.length) {
      missing.push(`control "${c.label}" is not a link to ${c.to} (found: ${seen})`);
    }
    else {
      missing.push(`control "${c.label}"`);
    }
  });
  return { missing, found };
}

// A people-list step: on /admin/people the walker ticks the first person on
// the list, chooses the bulk action and presses Apply; the page that follows
// is recorded with the groups it offers. With a `submit` line the named button
// is pressed with no group chosen, and the messages are recorded. A form that
// names a group is never sent (the guard stops it), so nobody is added.
async function peopleStep(page: Page, entry: Entry, who: Walker, width: number): Promise<{ line: string; misses: string[] }> {
  const action = entry.action!;
  const phone = width < 600 ? '-phone' : '';
  const parts: string[] = [];
  const misses: string[] = [];
  // "Not offered" counts only on a people list the walk recognises: its table
  // of people with their tick boxes is on the page.
  const rows = await page.locator('tbody input[type="checkbox"][name^="views_bulk_operations_bulk_form"]').count();
  if (!rows) {
    return { line: 'the people list was not recognised (no person with a tick box)', misses: ['the people list was not recognised'] };
  }
  const offered = await page.locator('select[name="action"] option').evaluateAll((os) => os.filter((o) => (o as HTMLOptionElement).value !== '').map((o) => (o.textContent ?? '').trim()));
  parts.push(`actions offered: ${offered.join(', ') || '(none)'}`);
  for (const e of entry.expect.filter((x) => x.startsWith('no action '))) {
    if (offered.includes(e.slice('no action '.length))) {
      misses.push(`"${e.slice('no action '.length)}" is offered`);
    }
  }
  if (!offered.includes(action)) {
    parts.push(`"${action}" not offered`);
    if (entry.expect.some((e) => e !== 'not offered')) {
      misses.push(`"${action}" is not offered`);
    }
    return { line: parts.join('; '), misses };
  }
  if (entry.expect.includes('not offered')) {
    misses.push(`"${action}" is offered`);
  }
  stepPosts = true;
  try {
    const box = page.locator('tbody input[type="checkbox"][name^="views_bulk_operations_bulk_form"]').first();
    if (!(await box.count())) {
      misses.push('no person to tick on the list');
      return { line: parts.join('; '), misses };
    }
    // Ticked and pressed from inside the page: the list's controls can sit
    // outside the viewport, where a pointer click is refused.
    await box.evaluate((b) => { (b as HTMLInputElement).checked = true; b.dispatchEvent(new Event('change', { bubbles: true })); });
    await page.waitForLoadState('networkidle', { timeout: 10_000 }).catch(() => undefined);
    await page.selectOption('select[name="action"]', { label: action });
    const apply = page.locator('input[type="submit"][value="Apply to selected items"], button:has-text("Apply to selected items")').first();
    await Promise.all([page.waitForNavigation({ timeout: 60_000 }).catch(() => null), apply.evaluate((b) => (b as HTMLElement).click())]);
    await page.waitForLoadState('networkidle', { timeout: 10_000 }).catch(() => undefined);
    const choice = new URL(page.url()).pathname;
    const h1 = ((await page.locator('h1').first().textContent({ timeout: 5_000 }).catch(() => '')) ?? '').replace(/\s+/g, ' ').trim();
    const groups = await page.locator('select[name="groups"] option').evaluateAll((os) => os.map((o) => ({ v: (o as HTMLOptionElement).value, t: (o.textContent ?? '').trim() })));
    const real = groups.filter((g) => g.v !== '');
    const shot = `${who}-admin_people-step-choice${phone}.png`;
    await page.screenshot({ path: join(OUT, shot), fullPage: true });
    parts.push(`after Apply: ${choice}, h1 "${h1 || '(none)'}", ${groups.length ? `groups offered: ${real.length ? real.map((g) => `${g.t} (${g.v})`).join(', ') : 'none'}` : 'NO GROUP CHOICE on the page'} (${shot})`);
    for (const e of entry.expect.filter((x) => x.startsWith('choices'))) {
      const want = e === 'choices none' ? [] : e.slice('choices '.length).split(' ').map(fill);
      const got = real.map((g) => g.v);
      if (!groups.length || want.length !== got.length || want.some((w) => !got.includes(w))) {
        misses.push(`groups offered ${got.length ? got.join(', ') : 'none'}, expected ${want.length ? want.join(', ') : 'none'}`);
      }
    }
    if (entry.submit) {
      if (groups.length) {
        await page.selectOption('select[name="groups"]', '');
      }
      const button = page.locator(`input[type="submit"][value="${entry.submit}"], button:has-text("${entry.submit}")`).first();
      if (!(await button.count())) {
        misses.push(`no "${entry.submit}" button`);
      }
      else {
        await Promise.all([page.waitForNavigation({ timeout: 60_000 }).catch(() => null), button.evaluate((b) => (b as HTMLElement).click())]);
        await page.waitForLoadState('networkidle', { timeout: 10_000 }).catch(() => undefined);
        const said = await page.evaluate(() => Array.from(document.querySelectorAll('[role="alert"], .messages, .form-item--error-message, .invalid-feedback, .form-item--error .description'))
          .map((el) => (el as HTMLElement).innerText.replace(/\s+/g, ' ').trim()).filter(Boolean));
        const sshot = `${who}-admin_people-step-submitted${phone}.png`;
        await page.screenshot({ path: join(OUT, sshot), fullPage: true });
        parts.push(`pressed "${entry.submit}" with no group chosen: ended at ${new URL(page.url()).pathname}, messages: ${said.length ? said.map((m) => `"${m}"`).join(' | ') : 'none'} (${sshot})`);
        const text = plain(await page.evaluate(() => document.body.innerText));
        for (const e of entry.expect.filter((x) => x.startsWith('message '))) {
          if (!text.includes(plain(e.slice('message '.length)))) {
            misses.push(`no message "${e.slice('message '.length)}"`);
          }
        }
      }
    }
  }
  catch (e) {
    // A step that cannot be finished is a miss, and the walk goes on.
    misses.push(`the step stopped: ${String((e as Error).message).split('\n')[0]}`);
  }
  finally {
    stepPosts = false;
  }
  return { line: parts.join('; '), misses };
}

const file = (who: string, path: string, width: number) => `${who}-${path.replace(/^\//, '').replace(/[/?=&]+/g, '_') || 'front'}${width < 600 ? '-phone' : ''}.png`;

test('existing-site leg: the cut\'s pages as each listed walker', async ({ browser }) => {
  mkdirSync(OUT, { recursive: true });
  writeFileSync(join(OUT, 'pages.txt'), '');
  writeFileSync(join(OUT, 'look.txt'), '');
  writeFileSync(join(OUT, 'canvas.txt'), '');
  writeFileSync(join(OUT, 'steps.txt'), '');
  for (const who of WALKERS.filter((w) => ENTRIES.some((e) => e.walkers.includes(w)))) {
    for (const width of [1280, 390]) {
      const context = await signIn(browser, who, width);
      const page = await context.newPage();
      try {
        for (const entry of ENTRIES.filter((e) => e.walkers.includes(who))) {
          const r = await visit(page, entry.path);
          const shot = file(who, entry.path, width);
          await page.screenshot({ path: join(OUT, shot), fullPage: true });
          const view = width < 600 ? 'phone 390 px' : 'desktop';
          const l = r.opened ? await look(page) : null;
          appendFileSync(join(OUT, 'pages.txt'), `${who} ${entry.path} (${width < 600 ? 'phone' : 'desktop'}): ${r.status ? `status ${r.status}` : 'NO ANSWER (the page did not load)'}${!r.stayed ? `, ended at ${r.ended}` : ''}${l ? `, h1 "${l.title || '(none)'}"` : ''} -> ${shot}\n`);
          // What the page itself must do for this walker on this kind of site.
          const pageExpects = entry.expect.filter((x) => PAGE_EXPECT.test(x));
          // A page the cut adds that answers 404, a server error, or nothing fails the leg,
          // unless the list expects "not found" for this walker (then only a 404 passes).
          const wantsNotFound = pageExpects.includes('not found');
          expect.soft(r.status === 0 || (r.status === 404 && !wantsNotFound) || r.status >= 500, `${who} ${entry.path} (${width}px) answered ${r.status || 'nothing'}`).toBe(false);
          if (pageExpects.length) {
            const pm: string[] = [];
            const got: string[] = [];
            for (const x of pageExpects) {
              if (x === 'open' && !r.opened) {
                pm.push(`expected open, answered ${r.status}${!r.stayed ? ` and ended at ${r.ended}` : ''}`);
              }
              else if (x === 'refused' && r.status !== 403) {
                pm.push(`expected refused (403), answered ${r.status}${!r.stayed ? ` and ended at ${r.ended}` : ''}`);
              }
              else if (x === 'sent away' && (r.status !== 200 || r.stayed)) {
                // The visitor ends at another address than the one asked for.
                pm.push(`expected sent away (answers 200 at another address), answered ${r.status}${r.stayed ? ' and stayed on the page' : ` and ended at ${r.ended}`}`);
              }
              else if (x === 'not found' && r.status !== 404) {
                pm.push(`expected not found (404), answered ${r.status}${!r.stayed ? ` and ended at ${r.ended}` : ''}`);
              }
              else if (x.startsWith('field ') || x.startsWith('no field ')) {
                const css = x.replace(/^(no )?field /, '');
                const n = r.opened ? await page.locator(css).count() : -1;
                got.push(`${css}: ${n < 0 ? 'not read (the page did not open)' : n}`);
                if (n < 0 || (x.startsWith('field ') ? n === 0 : n > 0)) {
                  pm.push(`${x}: found ${n < 0 ? 'nothing (the page did not open)' : n}`);
                }
              }
            }
            appendFileSync(join(OUT, 'steps.txt'), `page: ${entry.path}, ${who}, ${view}, ${KIND} site (expected: ${pageExpects.join('; ')}): answered ${r.status}${!r.stayed ? `, ended at ${r.ended}` : ''}${got.length ? `; ${got.join('; ')}` : ''} (${shot})\n`);
            for (const miss of pm) {
              appendFileSync(join(OUT, 'steps.txt'), `NOT AS EXPECTED: ${entry.path}, ${who}, ${view}, ${KIND} site: ${miss}\n`);
            }
            expect.soft(pm, `${who} ${entry.path} (${width}px): what the page must do`).toEqual([]);
          }
          if (!l) {
            if (entry.action) {
              appendFileSync(join(OUT, 'steps.txt'), `NOT AS EXPECTED: ${entry.path}, ${who}, ${view}, "${entry.action}": the page did not open (answered ${r.status}, ended at ${r.ended})\n`);
              expect.soft(false, `${who} ${entry.path} (${width}px): the page of the "${entry.action}" step did not open`).toBe(true);
            }
            appendFileSync(join(OUT, 'look.txt'), `look not taken: ${entry.path}, ${who}, ${view}: the page answered ${r.status} and ended at ${r.ended} (${shot})\n`);
            if (entry.canvas) {
              appendFileSync(join(OUT, 'canvas.txt'), `NOT AS CANVAS: ${entry.path}, ${who}, ${view}: the page did not open (answered ${r.status}, ended at ${r.ended}), so it cannot be compared with ${width < 600 ? entry.canvas.phone : entry.canvas.desktop}\n`);
            }
            continue;
          }
          // The canvas checks read this page, before the walk moves to the neighbour.
          const checked = entry.canvas ? await canvasChecks(page, entry) : null;
          // Nothing fixed over the page at phone width (fails the leg).
          const covered = width < 600 ? await overlaps(page) : [];
          let neighbour = '';
          let nl: Look | null = null;
          if (entry.neighbour) {
            const n = await visit(page, entry.neighbour);
            const nshot = file(who, entry.neighbour, width);
            await page.screenshot({ path: join(OUT, nshot), fullPage: true });
            nl = n.opened ? await look(page) : null;
            neighbour = nl ? `; neighbour ${entry.neighbour} (${nshot}): header ${nl.header ? 'yes' : 'no'}, tab "${nl.tab}" ${nl.tabInView ? 'in view' : 'NOT in view'}, title "${nl.title}"` : `; neighbour ${entry.neighbour} did not open`;
          }
          // A group page always needs a visible group header and an active
          // tab that leads to it (or to the page it sits under). Only "the
          // active tab is in view" is excused when the neighbour misses it the
          // same way at this width: on a phone the strip scrolls for every
          // group tab, the Fund tab's included.
          const misses: string[] = [];
          const groupPage = /^\/group\/\d+\//.test(entry.path);
          const ownTab = l.tabActive && l.tabHref !== '' && (entry.path === l.tabHref || entry.path.startsWith(`${l.tabHref.replace(/\/+$/, '')}/`));
          if (groupPage && !l.header) {
            misses.push('no group header');
          }
          if (groupPage && !l.tabActive) {
            misses.push('no active tab in the strip');
          }
          else if (groupPage && !ownTab) {
            misses.push(`the active tab is "${l.tab}" (${l.tabHref}), not this page's`);
          }
          else if (groupPage && !l.tabInView && (!nl || nl.tabInView)) {
            misses.push(`the active tab "${l.tab}" is out of view in the strip`);
          }
          if (covered.length) {
            misses.push(`OVERLAP ${covered.join('; ')}`);
          }
          expect.soft(covered, `${who} ${entry.path} (${width}px): something fixed covers the page`).toEqual([]);
          if (!l.title || !l.titleVisible) {
            misses.push('no visible title');
          }
          else if (l.titleCovered) {
            misses.push(`the title "${l.title}" is covered by ${l.titleCovered}`);
          }
          const seen = `header ${l.header ? 'yes' : 'no'}, active tab "${l.tab || '(none)'}" ${l.tabInView ? 'in view' : 'not in view'}, title "${l.title || '(none)'}"${l.titleCovered ? ` (covered by ${l.titleCovered})` : ''}, ${l.actions} buttons`;
          const line = misses.length
            ? `BROKEN LOOK: ${entry.path}, ${who}, ${view}: ${misses.join('; ')} (${shot}; looked at: ${seen}${neighbour})`
            : `look checks passed: ${entry.path}, ${who}, ${view} (${shot}; looked at: ${seen}${neighbour})`;
          appendFileSync(join(OUT, 'look.txt'), `${line}\n`);
          // The approved canvas.
          const canvasLines: string[] = [];
          if (!entry.canvas) {
            canvasLines.push(`no approved screen: ${entry.path}, ${who}, ${view}: compared with ${entry.neighbour ? `the neighbour ${entry.neighbour}` : 'no neighbour either'} only (${shot})`);
          }
          else {
            const ref = width < 600 ? entry.canvas.phone : entry.canvas.desktop;
            const cshot = shot.replace(/\.png$/, '-canvas.png');
            const cpng = await canvasPicture(browser, ref, width, join(OUT, cshot));
            const state = entry.state ? ` (state: ${entry.state})` : '';
            if (!cpng) {
              canvasLines.push(`NOT AS CANVAS: ${entry.path}, ${who}, ${view}: the approved screen ${ref} was not found under ${CANVAS_DIRS.join(' or ')}`);
            }
            else {
              const bshot = shot.replace(/\.png$/, '-beside-canvas.png');
              await beside(browser, cpng, join(OUT, shot), `${entry.path} as the ${who}, ${view}: approved ${ref}${state}`, width, join(OUT, bshot));
              const c = checked!;
              if (c.missing.length) {
                canvasLines.push(`NOT AS CANVAS: ${entry.path}, ${who}, ${view}: ${c.missing.join('; ')} (approved ${ref}; ${bshot})`);
              }
              canvasLines.push(`canvas: ${entry.path}, ${who}, ${view}: approved ${ref}${state}; ${c.found.length} of ${c.found.length + c.missing.length} listed words and controls found${c.found.length ? `: ${c.found.join('; ')}` : ''} (${bshot})`);
              for (const [what, why] of entry.named) {
                canvasLines.push(`NAMED CHANGE: ${entry.path}, ${who}, ${view}: "${what}" -- ${why}`);
              }
              canvasLines.push(`look required: ${entry.path}, ${who}, ${view}: a person compares ${bshot} with the approved screen: the layout, every word a visitor reads${entry.words.length ? '' : ' (no words listed for this page)'}, each control and what it does when used; each difference is fixed before hand-over or added as a named line with its reason`);
            }
          }
          appendFileSync(join(OUT, 'canvas.txt'), `${canvasLines.join('\n')}\n`);
          // The people-list step, on the page itself again (the walk may be on its neighbour).
          if (entry.action) {
            const again = await visit(page, entry.path);
            const step = again.opened ? await peopleStep(page, entry, who, width) : { line: `the page did not open again (answered ${again.status})`, misses: ['the page did not open again'] };
            appendFileSync(join(OUT, 'steps.txt'), `step: ${entry.path}, ${who}, ${view}, "${entry.action}"${entry.expect.some((x) => !PAGE_EXPECT.test(x)) ? ` (expected: ${entry.expect.filter((x) => !PAGE_EXPECT.test(x)).join('; ')})` : ''}: ${step.line}\n`);
            for (const miss of step.misses) {
              appendFileSync(join(OUT, 'steps.txt'), `NOT AS EXPECTED: ${entry.path}, ${who}, ${view}, "${entry.action}": ${miss}\n`);
            }
            expect.soft(step.misses, `${who} ${entry.path} (${width}px): the "${entry.action}" step`).toEqual([]);
          }
          appendFileSync(join(OUT, 'look.txt'), `look required: ${entry.path}, ${who}, ${view}: a person compares ${shot}${entry.neighbour ? ` with ${file(who, entry.neighbour, width)}` : ''}: nothing overlapping, the title readable, and ${l.actions ? 'the next action clear' : 'NO BUTTON FOUND: a sentence saying who can act, or a broken look'}\n`);
        }
      }
      finally {
        await context.close();
      }
    }
  }
});
