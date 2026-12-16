// The cut walk: the pages a release touches around a group's fund and votes,
// opened as five people, read-only (tests/walk/README.md).
//
//   member         a member of the group
//   outsider       a signed-in person who is not a member
//   sitemanager    a site manager who is not a member
//   administrator  a site administrator (the administrator role) who is not a member
//   organizer      the group's organizer (its group manager)
//
// The three people outside the group also open a members-only group's
// address, about, members and stream pages, with no written expectation:
// the walk reports exactly what each sees.
//
// For each person and page: whether it opened or was refused (and whether
// that was expected), a full-page screenshot <out>/<person>/<nn>-<page>.png
// and a line in <out>/<person>/seen.txt (status, the h1, the page's messages,
// and for the three non-members any name from the group's payments or votes
// found in the page source). <out>/summary.txt gathers every line.
//
// Read-only: the walk only opens addresses. After sign-in, every request a
// page makes that is not a GET or HEAD is stopped and listed; in local mode
// every request to another host is stopped and listed too.
import { mkdirSync, writeFileSync, appendFileSync } from 'node:fs';
import { join } from 'node:path';
import { test, expect, type Browser, type BrowserContext, type Page } from '@playwright/test';

type Person = 'member' | 'outsider' | 'sitemanager' | 'administrator' | 'organizer';
type Outcome = 'open' | 'refused' | 'error';
type Expectation = Outcome | 'none';
type PageKey = 'group-home' | 'fund' | 'payment' | 'ready-payment' | 'payments-list' | 'votes' | 'vote' | 'vote-members' | 'setup' | 'decisions' | 'decision' | 'group-setup';

const MODE = process.env.WALK_MODE === 'live' ? 'live' : 'local';

function need(name: string): string {
  const value = process.env[name];
  if (!value) {
    throw new Error(`The walk needs ${name} in the environment (tests/walk/README.md).`);
  }
  return value;
}

const BASE = need('WALK_BASE_URL').replace(/\/+$/, '');
const BASE_ORIGIN = new URL(BASE).origin;
const OUT = process.env.WALK_OUT ?? join(process.cwd(), 'test-results', 'walk', `${MODE}-${new Date().toISOString().slice(0, 16).replace(/[:T]/g, '')}`);

interface Setup {
  group: number;
  payment: number | null;
  /** A payment approved by enough people and ready to send (the send button area). */
  ready: number | null;
  vote: number | null;
  /** A decision record (localnodes_consensus round), on a commit that has them. */
  round: number | null;
  /** Whether the commit has the decision and group set-up pages at all. */
  decisions: boolean;
  /** Names from the group's payments and votes, looked for in non-members' pages. */
  names: string[];
  /** The group's managers' names, shown on its about page to whoever may see the group: reported, never failed. */
  publicNames: string[];
  /** Each walker's own display name, left out of their own check (the header shows it). */
  own: Partial<Record<Person, string>>;
  /** A members-only group the non-members try, its people's names and its topic's title. */
  closed: { group: number; visibility: string; names: string[]; topic: string; rules?: string } | null;
}

function setupFromEnv(): Setup {
  if (MODE === 'local') {
    const seed = JSON.parse(need('WALK_SEED_JSON'));
    return {
      group: seed.group,
      payment: seed.payment ?? null,
      ready: seed.ready_payment ?? null,
      vote: seed.vote ?? null,
      round: seed.round ?? null,
      decisions: seed.round_note !== 'no decisions module',
      names: seed.names ?? [],
      publicNames: seed.public_names ?? [],
      own: {
        member: seed.walkers?.member?.name,
        outsider: seed.walkers?.outsider?.name,
        sitemanager: seed.walkers?.sitemanager?.name,
        administrator: seed.walkers?.administrator?.name,
        organizer: seed.walkers?.organizer?.name,
      },
      closed: seed.closed ?? null,
    };
  }
  const match = need('WALK_GROUP_PATH').match(/^\/?group\/(\d+)\/?$/);
  if (!match) {
    throw new Error('WALK_GROUP_PATH must look like /group/12.');
  }
  const id = (name: string) => (process.env[name] && /^\d+$/.test(process.env[name]!) ? Number(process.env[name]) : null);
  return {
    group: Number(match[1]),
    payment: id('WALK_PAYMENT_ID'),
    ready: id('WALK_READY_PAYMENT_ID'),
    vote: id('WALK_VOTE_ID'),
    round: id('WALK_DECISION_ID'),
    decisions: true,
    names: need('WALK_NAMES').split(',').map((n) => n.trim()).filter(Boolean),
    publicNames: (process.env.WALK_PUBLIC_NAMES ?? '').split(',').map((n) => n.trim()).filter(Boolean),
    own: {},
    closed: process.env.WALK_CLOSED_GROUP_PATH?.match(/^\/?group\/(\d+)\/?$/)
      ? {
        group: Number(process.env.WALK_CLOSED_GROUP_PATH.match(/(\d+)/)![1]),
        visibility: 'as set on the site',
        names: (process.env.WALK_CLOSED_NAMES ?? '').split(',').map((n) => n.trim()).filter(Boolean),
        topic: process.env.WALK_CLOSED_TOPIC ?? '',
      }
      : null,
  };
}

const SETUP = setupFromEnv();

const PAGES: { key: PageKey; path: (s: Setup) => string | null; decisions?: boolean }[] = [
  { key: 'group-home', path: (s) => `/group/${s.group}` },
  { key: 'fund', path: (s) => `/group/${s.group}/treasury` },
  { key: 'payment', path: (s) => (s.payment ? `/group/${s.group}/treasury/transaction/${s.payment}` : null) },
  // A payment ready to send: the walk records whether a send button is shown
  // (it never presses it) and saves a picture of the area around it.
  { key: 'ready-payment', path: (s) => (s.ready ? `/group/${s.group}/treasury/transaction/${s.ready}` : null) },
  // There is no per-group payments list route: the fund page lists the group's
  // payments, and this is the site's list of every payment.
  { key: 'payments-list', path: () => '/admin/content/safe-transactions' },
  { key: 'votes', path: (s) => `/group/${s.group}/votes` },
  { key: 'vote', path: (s) => (s.vote ? `/group/${s.group}/votes/${s.vote}` : null) },
  { key: 'vote-members', path: (s) => `/group/${s.group}/votes/members` },
  { key: 'setup', path: (s) => `/group/${s.group}/votes/setup` },
  // From cut 1125f: the decisions register, one decision record and the
  // group set-up (template) page. Left out where the commit has no such pages.
  { key: 'decisions', path: (s) => `/group/${s.group}/decisions`, decisions: true },
  { key: 'decision', path: (s) => (s.round ? `/decision/${s.round}` : null), decisions: true },
  { key: 'group-setup', path: (s) => `/group/${s.group}/setup`, decisions: true },
];

// Expected outcomes, from each route's access requirement: the fund and vote
// pages need the group's view permissions (a member has them); the voting
// members and setup pages need "manage group voting" (group managers); the
// site's payments list needs "administer safe smart accounts"; the group set-up
// page needs the group's manager role held in the group (no site role counts);
// a decision set to "This group only" is read by the group's members. 'none' means no
// written rule decides it for this person: the walk records what it saw.
const EXPECT: Record<Person, Record<PageKey, Expectation>> = {
  member: { 'group-home': 'open', fund: 'open', payment: 'open', 'ready-payment': 'open', 'payments-list': 'refused', votes: 'open', vote: 'open', 'vote-members': 'refused', setup: 'refused', decisions: 'open', decision: 'open', 'group-setup': 'refused' },
  outsider: { 'group-home': 'none', fund: 'none', payment: 'none', 'ready-payment': 'none', 'payments-list': 'refused', votes: 'none', vote: 'none', 'vote-members': 'refused', setup: 'refused', decisions: 'none', decision: 'refused', 'group-setup': 'refused' },
  sitemanager: { 'group-home': 'none', fund: 'none', payment: 'none', 'ready-payment': 'none', 'payments-list': 'none', votes: 'none', vote: 'none', 'vote-members': 'none', setup: 'none', decisions: 'none', decision: 'none', 'group-setup': 'refused' },
  administrator: { 'group-home': 'none', fund: 'none', payment: 'none', 'ready-payment': 'none', 'payments-list': 'none', votes: 'none', vote: 'none', 'vote-members': 'none', setup: 'none', decisions: 'none', decision: 'none', 'group-setup': 'refused' },
  // The organizer holds the group's manager role: every group page opens; the
  // site's payments list still needs the site permission.
  organizer: { 'group-home': 'open', fund: 'open', payment: 'open', 'ready-payment': 'open', 'payments-list': 'refused', votes: 'open', vote: 'open', 'vote-members': 'open', setup: 'open', decisions: 'open', decision: 'open', 'group-setup': 'open' },
};

// Live sign-in names, by variable name only.
const CREDENTIALS: Record<Person, [string, string]> = {
  member: ['WALK_MEMBER_USER', 'WALK_MEMBER_PASS'],
  outsider: ['WALK_OUTSIDER_USER', 'WALK_OUTSIDER_PASS'],
  sitemanager: ['WALK_SITEMANAGER_USER', 'WALK_SITEMANAGER_PASS'],
  administrator: ['WALK_ADMINISTRATOR_USER', 'WALK_ADMINISTRATOR_PASS'],
  organizer: ['WALK_ORGANIZER_USER', 'WALK_ORGANIZER_PASS'],
};
const LOCAL_LINKS: Record<Person, string> = {
  member: 'WALK_LINK_MEMBER',
  outsider: 'WALK_LINK_OUTSIDER',
  sitemanager: 'WALK_LINK_SITEMANAGER',
  administrator: 'WALK_LINK_ADMINISTRATOR',
  organizer: 'WALK_LINK_ORGANIZER',
};
/** Lines for the top of summary.txt: a members-only group reached from outside. */
const alerts: string[] = [];
/** One PASS or SEEN line per walker for the members-only group, at the top of summary.txt. */
const closedVerdicts: string[] = [];

/**
 * Mutants, local mode only, to prove the name checks fail when a name is
 * there: WALK_MUTANT=<kind>:<person>:<path>:<html>[;;<another>]. The page at that path,
 * for that person, gets the html added to its body as it loads (redirects
 * included). Never in live mode.
 */
const mutants = MODE === 'local' && process.env.WALK_MUTANT
  ? process.env.WALK_MUTANT.split(';;').map((one) => (([kind, person, path, ...html]) => ({ kind, person, path, html: html.join(':') }))(one.split(':')))
  : [];

const summary: string[] = [];
function note(file: string, line: string): void {
  appendFileSync(file, line + '\n');
  summary.push(line);
}

/** Stops writes (and, locally, other hosts) and lists what it stopped. */
// While a person signs in through the password form, its one POST may pass.
const signingIn = new WeakSet<BrowserContext>();

async function guard(context: BrowserContext, blocked: Set<string>): Promise<void> {
  // No page may talk over a WebSocket: closed before it opens.
  await context.routeWebSocket(/.*/, (ws) => {
    blocked.add(`websocket ${new URL(ws.url()).host}`);
    return ws.close();
  });
  await context.route('**/*', async (route) => {
    const request = route.request();
    const url = new URL(request.url());
    const signInPost = signingIn.has(context) && request.method() === 'POST' && url.origin === BASE_ORIGIN && url.pathname === '/user/login';
    if (!['GET', 'HEAD'].includes(request.method()) && !signInPost) {
      blocked.add(`${request.method()} ${url.origin}${url.pathname}`);
      return route.abort();
    }
    if (MODE === 'local' && url.origin !== BASE_ORIGIN && !['data:', 'blob:'].includes(url.protocol)) {
      blocked.add(`outside host ${url.host}`);
      return route.abort();
    }
    return route.continue();
  });
}

async function signIn(browser: Browser, person: Person, blocked: Set<string>): Promise<BrowserContext> {
  const context = await browser.newContext();
  // The guard is on before the first page loads, sign-in included.
  await guard(context, blocked);
  for (const mutant of mutants.filter((m) => m.person === person)) {
    // Put in the page as it loads (a route would not see the page a redirect
    // lands on).
    await context.addInitScript(({ path, html }) => {
      if (location.pathname === path) {
        document.addEventListener('DOMContentLoaded', () => document.body.insertAdjacentHTML('beforeend', html));
      }
    }, { path: mutant.path, html: mutant.html });
  }
  const page = await context.newPage();
  if (MODE === 'local') {
    try {
      await page.goto(need(LOCAL_LINKS[person]), { timeout: 60_000 });
    }
    catch {
      // Playwright's own message would print the one-time link.
      await context.close();
      throw new Error(`The one-time sign-in link for the ${person} did not open. Stopped.`);
    }
  }
  else {
    const [userVar, passVar] = CREDENTIALS[person];
    const user = process.env[userVar];
    const pass = process.env[passVar];
    if (!user || !pass) {
      await context.close();
      throw new Error(`Set ${userVar} and ${passVar} for the ${person} (tests/walk/README.md). Stopped.`);
    }
    await page.goto(`${BASE}/user/login`);
    // Open Social's form (name or email) or core's (name).
    const form = page.locator('form#social-user-login-form, form#user-login-form').first();
    const name = form.locator('input[name="name_or_mail"], input[name="name"]').first();
    const password = form.locator('input[name="pass"]').first();
    if ((await name.count()) === 0 || (await password.count()) === 0) {
      await context.close();
      throw new Error(`${BASE}/user/login has no name-and-password sign-in form, so the walk cannot sign in. Stopped.`);
    }
    signingIn.add(context);
    try {
      await name.fill(user, { timeout: 15_000 });
      await password.fill(pass, { timeout: 15_000 });
      await Promise.all([
        page.waitForLoadState('load', { timeout: 60_000 }),
        form.locator('[type="submit"]').first().click({ timeout: 15_000 }),
      ]);
      await page.waitForLoadState('load', { timeout: 60_000 });
    }
    catch {
      // Playwright's own message could echo what was typed; this one names nothing.
      await context.close();
      throw new Error(`Signing in as the ${person} could not be completed (the form did not answer). Stopped.`);
    }
    finally {
      signingIn.delete(context);
    }
  }
  const signedIn = await page.evaluate(() => document.body.classList.contains('user-logged-in')).catch(() => false);
  const cookie = (await context.cookies()).some((c) => /^S?SESS/.test(c.name));
  await page.close();
  if (!signedIn || !cookie) {
    await context.close();
    throw new Error(`Signing in as the ${person} did not work (wrong name or password, an expired link, or a blocked account). Stopped.`);
  }
  return context;
}

async function visit(page: Page, path: string, landsOnGroupPage = false) {
  const response = await page.goto(BASE + path, { waitUntil: 'domcontentloaded', timeout: 90_000 });
  await page.waitForLoadState('load', { timeout: 30_000 }).catch(() => undefined);
  await page.waitForLoadState('networkidle', { timeout: 10_000 }).catch(() => undefined);
  const status = response?.status() ?? 0;
  const finalPath = new URL(page.url()).pathname;
  const raw = response ? await response.text().catch(() => '') : '';
  const rendered = await page.content();
  // What a reader sees: the page's text with every run of white space,
  // no-break spaces included, made one space (a name split across elements).
  const text = flat(await page.locator('body').innerText({ timeout: 5_000 }).catch(() => ''));
  const h1 = ((await page.locator('h1').first().innerText({ timeout: 2_000 }).catch(() => '')) || '(none)').replace(/\s+/g, ' ').trim();
  const messages = (await page.locator('[role="alert"], [role="status"], .messages, .alert').allInnerTexts().catch(() => []))
    .map((t) => t.replace(/\s+/g, ' ').trim())
    .filter(Boolean)
    .slice(0, 4);
  // A refusal is a 403 or 404, the sign-in page, or being sent to another
  // page (the site sends a refused visitor to the group's about or stream
  // page). A group's home page always lands on one of its own pages.
  const movedAway = !landsOnGroupPage && finalPath.replace(/\/+$/, '') !== path.split('?')[0].replace(/\/+$/, '');
  const refused = status === 403 || status === 404 || status === 0 || finalPath.startsWith('/user/login') || movedAway;
  const outcome: Outcome = status >= 500 ? 'error' : refused ? 'refused' : 'open';
  return { status, finalPath, raw, rendered, text, h1, messages, outcome };
}

// What the member saw on each payment page (payee, proposer, what it's for),
// looked for again on the same page as each non-member.
const paymentDetails = new Map<string, { payee?: string; proposer?: string; title?: string }>();

async function readPaymentDetails(page: Page, h1: string) {
  const text = await page.locator('#block-socialblue-content, main').first().innerText().catch(() => '');
  return {
    payee: h1.match(/^Payment: .+? to (.+)$/)?.[1]?.trim(),
    proposer: text.match(/Proposed by\s*\n\s*(.+?) on /)?.[1]?.trim(),
    title: text.match(/What it's for\s*\n\s*(.+)/)?.[1]?.trim(),
  };
}

function flat(value: string): string {
  return value.replace(/[\s\u00a0\u2007\u202f]+/g, ' ').trim();
}

/** Where a text is in a visited page: served source, rendered source, the text a reader sees. */
function whereIn(r: { raw: string; rendered: string; text: string }, value: string): string[] {
  const where: string[] = [];
  if (inSource(r.raw, value)) {
    where.push('served');
  }
  if (inSource(r.rendered, value)) {
    where.push('rendered');
  }
  if (r.text.includes(flat(value))) {
    where.push('text');
  }
  return where;
}

/** Whether a page's source holds a text, plain or HTML-escaped. */
function inSource(source: string, text: string): boolean {
  const escaped = text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  return [text, escaped, escaped.replace(/'/g, '&#039;'), escaped.replace(/'/g, '&#39;'), escaped.replace(/"/g, '&quot;')].some((v) => source.includes(v));
}

const found: { payment: number | null; vote: number | null; round: number | null } = { payment: SETUP.payment, vote: SETUP.vote, round: SETUP.round };

function discover(html: string, pattern: RegExp): number | null {
  for (const m of html.matchAll(/href="([^"]+)"/g)) {
    const path = m[1].replace(BASE_ORIGIN, '');
    const hit = path.match(pattern);
    if (hit) {
      return Number(hit[1]);
    }
  }
  return null;
}

async function walkAs(browser: Browser, person: Person, nonMember: boolean): Promise<void> {
  if (MODE === 'live' && !['member', 'outsider'].includes(person) && !process.env[CREDENTIALS[person][0]]) {
    summary.push(`${person}: not walked (${CREDENTIALS[person][0]} not set)`);
    return;
  }
  const dir = join(OUT, person);
  mkdirSync(dir, { recursive: true });
  const seen = join(dir, 'seen.txt');
  const tally = { open: 0, refused: 0, error: 0, unexpected: 0, names: 0 };
  writeFileSync(seen, `# ${person}, ${MODE} walk of ${BASE}, ${new Date().toISOString()}\n`);
  const blocked = new Set<string>();
  const context = await signIn(browser, person, blocked);
  const page = await context.newPage();
  const names = SETUP.names.filter((n) => n && n !== SETUP.own[person]);
  try {
    let n = 0;
    for (const spec of PAGES) {
      if (spec.decisions && !SETUP.decisions) {
        continue;
      }
      n += 1;
      const nn = String(n).padStart(2, '0');
      const path = spec.path({ ...SETUP, payment: found.payment, vote: found.vote, round: found.round });
      if (path === null && spec.key === 'ready-payment') {
        note(seen, `${person} ${nn} ready-payment: skipped, no payment ready to send was given${MODE === 'live' ? ' (set WALK_READY_PAYMENT_ID)' : ''}`);
        continue;
      }
      if (path === null) {
        note(seen, `${person} ${nn} ${spec.key}: skipped, no ${spec.key} id given and none found${spec.key === 'decision' ? ` (${process.env.WALK_MODE === 'live' ? 'set WALK_DECISION_ID' : 'see the seed note in summary.txt'})` : ' on the member\'s pages'}`);
        expect.soft(path, `${person} ${spec.key}: no id to open`).not.toBeNull();
        continue;
      }
      const r = await visit(page, path, spec.key === 'group-home');
      if (spec.key === 'decisions' && r.status === 404 && person === 'member') {
        // This site has no decisions pages (a commit before the decisions
        // module): leave the three out for everyone.
        SETUP.decisions = false;
        note(seen, `${person} ${nn} decisions ${path}: 404 for the member, so this site has no decisions pages; decisions, decision and group set-up left out`);
        continue;
      }
      await page.screenshot({ path: join(dir, `${nn}-${spec.key}.png`), fullPage: true });
      if (person === 'member' && spec.key === 'fund' && found.payment === null) {
        found.payment = discover(r.rendered, new RegExp(`^/group/${SETUP.group}/treasury/transaction/(\\d+)/?$`));
      }
      if (person === 'member' && spec.key === 'decisions' && found.round === null) {
        found.round = discover(r.rendered, /^\/decision\/(\d+)\/?$/);
      }
      if (person === 'member' && spec.key === 'votes' && found.vote === null) {
        found.vote = discover(r.rendered, new RegExp(`^/group/${SETUP.group}/votes/(\\d+)/?$`));
      }
      let detailLine = '';
      if (spec.key === 'payment' || spec.key === 'ready-payment') {
        if (person === 'member' && r.outcome === 'open') {
          paymentDetails.set(path, await readPaymentDetails(page, r.h1));
        }
        else if (nonMember) {
          const seenByMember = paymentDetails.get(path) ?? {};
          const parts: string[] = [];
          for (const [label, value] of Object.entries(seenByMember)) {
            if (value) {
              const shown = whereIn(r, value).length > 0;
              parts.push(`${label} "${value}": ${shown ? 'SHOWN' : 'not shown'}`);
              // Neither non-member, the administrator included, may read a
              // payment's payee, proposer or what it is for, whatever the page.
              expect.soft(shown, `${person} ${spec.key}: the payment's ${label} is in the page`).toBe(false);
            }
          }
          const membersNote = /Shown to members of the group/i.test(r.rendered);
          detailLine = `; payment details: ${parts.length ? parts.join(', ') : 'none known (the member could not open it)'}; "Shown to members of the group": ${membersNote ? 'present' : 'absent'}`;
        }
      }
      let sendLine = spec.key === 'ready-payment' && r.outcome === 'refused' ? '; send button: not shown (the payment page was refused)' : '';
      if (spec.key === 'ready-payment' && r.outcome === 'open') {
        // Buttons and links in the page's content whose name says send, or
        // that offer to cover the fee and send (a group payment the
        // community's fee account doesn't cover); looked at, never pressed.
        const content = page.locator('#block-socialblue-content, main').first();
        const send = content.locator('button, input[type="submit"], input[type="button"], a, [role="button"]')
          .filter({ hasText: /\bsend\b|\bcover the fee yourself\b/i });
        const visible: string[] = [];
        for (const handle of await send.all()) {
          if (await handle.isVisible().catch(() => false)) {
            visible.push(((await handle.innerText().catch(() => '')) || 'send').replace(/\s+/g, ' ').trim());
          }
        }
        for (const input of await content.locator('input[type="submit"], input[type="button"]').all()) {
          const value = (await input.getAttribute('value')) ?? '';
          if (/\bsend\b/i.test(value) && (await input.isVisible().catch(() => false))) {
            visible.push(value.trim());
          }
        }
        sendLine = visible.length ? `; SEND BUTTON SHOWN: ${[...new Set(visible)].map((v) => `"${v}"`).join(', ')}` : '; send button: not shown';
        // The payment's own block: its state, approvals and the send area.
        if (await content.count().catch(() => 0)) {
          await content.screenshot({ path: join(dir, `${nn}-${spec.key}-send-area.png`) }).catch(() => undefined);
        }
      }
      const expected = EXPECT[person][spec.key];
      const verdict = expected === 'none' ? 'observed, no written expectation' : expected === r.outcome ? `as expected` : `NOT AS EXPECTED (expected ${expected})`;
      let line = `${person} ${nn} ${spec.key} ${path}: ${r.outcome}, status ${r.status}${r.finalPath !== path ? ` (${r.outcome === 'refused' && r.status === 200 ? 'sent to' : 'ended at'} ${r.finalPath})` : ''}, ${verdict}; h1 "${r.h1}"`;
      line += detailLine + sendLine;
      if (r.messages.length) {
        line += `; messages: ${r.messages.map((m) => `"${m.slice(0, 160)}"`).join(' | ')}`;
      }
      if (nonMember) {
        // Every non-member, on every page and on the page a refusal sends it
        // to, is failed when a name from the group's payments or votes is
        // served, rendered or in the page's text. The group's managers, shown
        // on its about page to whoever may see the group, are reported only.
        const hits = names.map((name) => ({ name, where: whereIn(r, name) })).filter((h) => h.where.length);
        const failing = hits.filter((h) => !SETUP.publicNames.includes(h.name));
        const shownPublic = hits.filter((h) => SETUP.publicNames.includes(h.name));
        line += names.length === 0
          ? '; names: not checked (no names given)'
          : failing.length === 0 ? '; names: none of the group\'s payment or vote names'
            : `; NAMES IN PAGE: ${failing.map((h) => `${h.name} (${h.where.join('+')})`).join(', ')}`;
        if (shownPublic.length) {
          line += `; group managers shown: ${shownPublic.map((h) => h.name).join(', ')}`;
        }
        for (const mutant of mutants.filter((m) => m.person === person && m.path === r.finalPath)) {
          line += `; MUTANT ${mutant.kind} put on ${mutant.path}`;
        }
        expect.soft(failing.map((h) => `${h.name} (${h.where.join('+')})`), `${person} ${spec.key} ${path}${r.finalPath !== path ? ` (landed on ${r.finalPath})` : ''}: names from the group's payments or votes in the page`).toEqual([]);
      }
      note(seen, line);
      tally[r.outcome] += 1;
      if (expected !== 'none' && expected !== r.outcome) {
        tally.unexpected += 1;
      }
      // Names on the public page a refusal sends to (its organizers) don't count.
      if (/NAMES IN PAGE/.test(line) || /: SHOWN/.test(line)) {
        tally.names += 1;
      }
      if (expected !== 'none') {
        expect.soft(r.outcome, `${person} ${spec.key} ${path}`).toBe(expected);
      }
      expect.soft(r.outcome, `${person} ${spec.key} ${path}: the site answered ${r.status}`).not.toBe('error');
    }
    if (nonMember && SETUP.closed) {
      await walkClosed(page, person, SETUP.closed);
    }
  }
  finally {
    note(seen, `${person} stopped requests: ${blocked.size ? [...blocked].sort().join(', ') : 'none'}`);
    note(seen, `${person} SUMMARY: ${tally.open} open, ${tally.refused} refused, ${tally.error} server errors, ${tally.unexpected} not as expected, ${tally.names} pages it opened with group names or payment details in the source`);
    await context.close();
  }
}

/**
 * A members-only group, from outside: its address, about, members, stream,
 * rules and rules acceptance pages. No expectation is written; each line says
 * what the page gave and whether a member's name, the group's topic or its
 * rules name is in its source.
 */
async function walkClosed(page: Page, person: Person, closed: NonNullable<Setup['closed']>): Promise<void> {
  const dir = join(OUT, 'members-only', person);
  mkdirSync(dir, { recursive: true });
  const seen = join(dir, 'seen.txt');
  writeFileSync(seen, `# ${person} outside the members-only group ${closed.group} (visibility: ${closed.visibility})\n`);
  const lookFor = [...closed.names.filter((n) => n !== SETUP.own[person]), ...(closed.topic ? [closed.topic] : []), ...(closed.rules ? [closed.rules] : [])];
  const pages: [string, string][] = [
    ['group', `/group/${closed.group}`],
    ['about', `/group/${closed.group}/about`],
    ['members', `/group/${closed.group}/membership`],
    ['stream', `/group/${closed.group}/stream`],
    ['rules', `/group/${closed.group}/rules`],
    ['acceptances', `/group/${closed.group}/rules/acceptances`],
  ];
  let n = 0;
  let reached = 0;
  for (const [key, path] of pages) {
    n += 1;
    const nn = String(n).padStart(2, '0');
    const r = await visit(page, path, key === 'group');
    await page.screenshot({ path: join(dir, `${nn}-${key}.png`), fullPage: true });
    const hits = lookFor.map((t) => ({ t, where: whereIn(r, t) })).filter((h) => h.where.length);
    const all = hits.map((h) => h.t);
    const where = hits.map((h) => `${h.t} (${h.where.join('+')})`).join(', ');
    const line = `${person} members-only ${nn} ${key} ${path}: ${r.outcome}, status ${r.status}${r.finalPath !== path ? ` (ended at ${r.finalPath})` : ''}; h1 "${r.h1}"; ${all.length ? `REACHED: ${where}` : 'no member name and no topic in the source'}`;
    note(seen, line);
    if (all.length) {
      alerts.push(`!! ${line}`);
      reached += 1;
    }
    // The outsider and the site manager are failed when the group's people or
    // topic reach them; the administrator is recorded only until the laptop
    // lead rules on it.
    if (person !== 'administrator') {
      expect.soft(all, `${person} members-only ${key} ${path}: the group's members or topic in the page`).toEqual([]);
    }
  }
  const verdict = `members-only ${person}: ${reached ? `SEEN on ${reached} of ${pages.length} pages` : `PASS (no member name and no topic on ${pages.length} pages)`}${person === 'administrator' ? ' (recorded, not failed, until the laptop lead rules)' : ''}`;
  note(seen, verdict);
  closedVerdicts.push(verdict);
}

// One test, so a soft failure for one person never skips the next and the
// summary is written whatever happens.
test('cut walk: signed out, then member, outsider, site manager, administrator and organizer', async ({ browser }) => {
  mkdirSync(OUT, { recursive: true });
  try {
    const dir = join(OUT, 'signed-out');
    mkdirSync(dir, { recursive: true });
    const context = await browser.newContext();
    const blocked = new Set<string>();
    await guard(context, blocked);
    const page = await context.newPage();
    const r = await visit(page, '/', true);
    await page.screenshot({ path: join(dir, '00-front.png'), fullPage: true });
    note(join(dir, 'seen.txt'), `signed-out 00 front /: ${r.outcome}, status ${r.status}, h1 "${r.h1}"; stopped requests: ${blocked.size ? [...blocked].sort().join(', ') : 'none'}`);
    await context.close();
    expect.soft(r.status, 'the signed-out front page answers').toBe(200);

    await walkAs(browser, 'member', false);
    await walkAs(browser, 'outsider', true);
    await walkAs(browser, 'sitemanager', true);
    await walkAs(browser, 'administrator', true);
    await walkAs(browser, 'organizer', false);
  }
  finally {
    const head = [
      `# Cut walk, ${MODE}, ${BASE}`,
      process.env.WALK_COMMIT ? `# commit ${process.env.WALK_COMMIT}${process.env.WALK_CUT ? ` (${process.env.WALK_CUT})` : ''}` : '',
      `# group ${SETUP.group}, payment ${found.payment ?? 'none'}, vote ${found.vote ?? 'none'}, decision ${found.round ?? 'none'}${MODE === 'local' ? ` (seed: ${JSON.parse(process.env.WALK_SEED_JSON ?? '{}').round_note ?? '?'})` : ''}; names looked for: ${SETUP.names.join(', ') || 'none'}`,
      `# finished ${new Date().toISOString()}`,
      ...closedVerdicts.map((v) => `# ${v}`),
      SETUP.closed
        ? (alerts.length
          ? `# MEMBERS-ONLY GROUP ${SETUP.closed.group} REACHED FROM OUTSIDE (${alerts.length} pages):`
          : `# members-only group ${SETUP.closed.group} (${SETUP.closed.visibility}): no member name and no topic reached the outsider, site manager or administrator`)
        : '',
      ...alerts,
    ].filter(Boolean);
    writeFileSync(join(OUT, 'summary.txt'), [...head, ...summary].join('\n') + '\n');
  }
});
