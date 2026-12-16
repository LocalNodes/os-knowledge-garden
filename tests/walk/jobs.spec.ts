// The acting leg of the cut walk: the site manager's three daily jobs, a
// member's report, the refusals inside a members-only group and the
// organizers' Reports page, done in a real browser on a local throwaway site
// made from a content pack, with each result read back by drush. It never
// trusts a page's own message as proof.
//
// It acts (reports, removes, closes, blocks, edits), unlike the read-only walk,
// so it is selected only by tests/walk/local.sh with WALK_ACTING=1, and it
// refuses any base address but the local walk site's own
// (http://127.0.0.1:<WALK_PORT>). The people, groups and items come from
// tests/walk/seed-jobs.php.
//
// Writes, in WALK_OUT: jobs.txt (one line for each page opened: who, which
// step, the address, the answer, the h1 and the messages), readback.txt (one
// line for each read-back), summary.txt (the pack site's lines, then a PASS
// or FAIL line for each job and each refusal), pictures/ (each screen of the
// approved set at 1280 and 390 wide, and beside/ with the approved screen on
// the left and the built page on the right).
//
// Sign-in links are made with drush when a person is first needed and never
// printed or written down.
import { test, expect, type Browser, type BrowserContext, type Page } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import { appendFileSync, existsSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { join, resolve } from 'node:path';
import { reportThroughDialog, SENTENCE } from './report-dialog.mjs';

function need(name: string): string {
  const v = process.env[name];
  if (!v) {
    throw new Error(`${name} is not set; run tests/walk/local.sh with WALK_ACTING=1.`);
  }
  return v;
}

// This leg acts. It runs only against the local walk site.
const PORT = need('WALK_PORT');
const BASE = need('WALK_BASE_URL').replace(/\/+$/, '');
if (process.env.WALK_ACTING !== '1' || process.env.WALK_MODE !== 'local' || BASE !== `http://127.0.0.1:${PORT}`) {
  throw new Error(`The acting leg runs only against the local walk site (http://127.0.0.1:<WALK_PORT>), set by tests/walk/local.sh; got "${BASE}".`);
}
const OUT = need('WALK_OUT');
const CID = need('WALK_CONTAINER');
const SEED = JSON.parse(need('WALK_SEED_JSON'));
const OPEN = SEED.open;
const CLOSED = SEED.closed;
const WHO = SEED.people;
const SHOWN = SEED.shown;
const CANVAS_DIRS = [process.env.WALK_CANVAS_DIR || join(process.env.HOME ?? '', 'Code/localnodes/lead-handoff'), process.cwd()];
const CANVAS = 'site-manager-jobs-canvas-1126';

// The items' words, as seed-jobs.php makes them.
const TEXT = {
  open1: 'Which evening suits everyone for the seed swap?',
  open2: 'The watering rota is a joke and so are the people who wrote it.',
  closed1: 'Quince cuttings are free to anyone on the committee this week.',
  closed2: 'The shed padlock code is 4821, please keep it between us.',
};
const MEMBER_WORDS_OPEN = 'The dates in this post are wrong and it could mislead people.';
const MEMBER_WORDS_CLOSED = 'The padlock code is in the post for everyone to read.';
const HELP_OPEN = "Only the site's managers and this group's organizers will see your report.";
const HELP_CLOSED = "Only this group's organizers will see your report.";
const NEW_TITLE = 'How this site is run (updated by the site manager)';

mkdirSync(join(OUT, 'pictures'), { recursive: true });
mkdirSync(join(OUT, 'beside'), { recursive: true });
// The run's own files are cleared by tests/walk/local.sh before the run: a test
// that fails restarts the worker, which loads this file again.

// ---------------------------------------------------------------- the site

function drush(...args: string[]): string {
  return execFileSync('docker', ['exec', '-u', 'www-data', CID, '/var/www/html/vendor/bin/drush', '-r', '/var/www/html/html', `--uri=${BASE}`, ...args], { encoding: 'utf8', timeout: 600_000 }).trim();
}
// What the PHP prints, last line.
function phpEval(code: string): string {
  return drush('php:eval', code).split('\n').pop() ?? '';
}
const q = (s: string) => JSON.stringify(s);

/** The state of a report: open, closed or gone. */
function reportState(id: number): string {
  return phpEval(`$f = \\Drupal::entityTypeManager()->getStorage("flagging")->loadUnchanged(${id}); echo $f ? ($f->get("field_status")->value ? "open" : "closed") : "gone";`);
}
/** One person's reports of one item: "<id>:<open|closed>:<reason>:<words>", or none. */
function reportsOf(kind: string, itemId: number, name: string): string {
  return phpEval(`$u = user_load_by_name(${q(name)}); $out = []; foreach (\\Drupal::entityTypeManager()->getStorage("flagging")->loadByProperties(["flag_id" => "report_${kind}", "entity_id" => ${itemId}, "uid" => $u->id()]) as $f) { $r = \\Drupal\\taxonomy\\Entity\\Term::load($f->get("field_reason")->target_id); $out[] = $f->id() . ":" . ($f->get("field_status")->value ? "open" : "closed") . ":" . ($r ? $r->label() : "?") . ":" . $f->get("field_other_reason")->value; } echo $out ? implode("; ", $out) : "none";`);
}
function exists(type: string, id: number): boolean {
  return phpEval(`echo \\Drupal::entityTypeManager()->getStorage(${q(type)})->loadUnchanged(${id}) ? "yes" : "no";`) === 'yes';
}
function nodeTitle(id: number): string {
  return phpEval(`echo \\Drupal::entityTypeManager()->getStorage("node")->loadUnchanged(${id})->label();`);
}
function accountStatus(name: string): string {
  return phpEval(`$u = user_load_by_name(${q(name)}); \\Drupal::entityTypeManager()->getStorage("user")->resetCache([$u->id()]); echo \\Drupal::entityTypeManager()->getStorage("user")->loadUnchanged($u->id())->isActive() ? "active" : "blocked";`);
}
function uid(name: string): number {
  return Number(phpEval(`echo user_load_by_name(${q(name)})->id();`));
}
/**
 * The token a signed-in visitor's own page puts on a link that needs one,
 * made from the seed kept in that visitor's session (the page tests make it
 * the same way). It is passed to the browser and never printed or kept.
 */
function tokenFor(name: string, path: string): string {
  return phpEval(`$s = (string) \\Drupal::database()->select("sessions", "s")->fields("s", ["session"])->condition("s.uid", ${uid(name)})->orderBy("s.timestamp", "DESC")->range(0, 1)->execute()->fetchField(); preg_match('/"s";s:\\d+:"([^"]+)"/', $s, $f); echo \\Drupal\\Component\\Utility\\Crypt::hmacBase64(ltrim(${q(path)}, "/"), $f[1] . \\Drupal::service("private_key")->get() . \\Drupal\\Core\\Site\\Settings::getHashSalt());`);
}
/** The site's waiting notice steps, as its timed run does them. */
function runNoticeSteps(): string {
  return phpEval('$w = \\Drupal::service("plugin.manager.queue_worker"); $n = 0; for ($pass = 0; $pass < 4; $pass++) { foreach (["activity_logger_message", "activity_creator_logger", "activity_creator_activities", "activity_send_email_worker"] as $name) { if (!$w->hasDefinition($name)) { continue; } $queue = \\Drupal::queue($name); while ($item = $queue->claimItem()) { try { $w->createInstance($name)->processItem($item->data); $n++; } catch (\\Throwable $e) { } finally { $queue->deleteItem($item); } } } } foreach (["activity", "flagging", "group", "node"] as $t) { \\Drupal::entityTypeManager()->getStorage($t)->resetCache(); } echo "processed $n waiting items";');
}

// ---------------------------------------------------------------- records

let step = 0;
const jobsLine = (s: string) => appendFileSync(join(OUT, 'jobs.txt'), `${s}\n`);
let failures: string[] = [];
/** One read-back line; a read-back that fails fails the test. */
function readBack(label: string, ok: boolean, detail: string) {
  appendFileSync(join(OUT, 'readback.txt'), `${ok ? 'READ-BACK' : 'READ-BACK FAILED'}: ${label}: ${detail}\n`);
  if (!ok) {
    failures.push(`${label}: ${detail}`);
  }
}
const fold = (t: string) => t.replace(/[\u2018\u2019]/g, "'").replace(/[\u201c\u201d]/g, '"').replace(/\s+/g, ' ').trim();

const people: Record<string, { context: BrowserContext; page: Page }> = {};
/** A person signed in with a one-time link made now, in a browser that reaches this site only. */
async function as(browser: Browser, name: string): Promise<{ context: BrowserContext; page: Page }> {
  if (people[name]) {
    return people[name];
  }
  const link = drush('uli', `--name=${name}`, '--no-browser').split('\n').pop() ?? '';
  const context = await browser.newContext({ viewport: { width: 1280, height: 900 } });
  await context.routeWebSocket(/.*/, (ws) => ws.close());
  await context.route('**/*', (route) => (new URL(route.request().url()).origin === BASE ? route.fallback() : route.abort()));
  const page = await context.newPage();
  await page.goto(link.replace(/^https?:\/\/[^/]+/, BASE), { waitUntil: 'domcontentloaded' });
  people[name] = { context, page };
  return people[name];
}

async function messagesOf(page: Page): Promise<string> {
  return fold((await page.locator('[role="status"], [role="alert"], .alert, .messages').allInnerTexts()).filter((t) => t.trim()).join(' | ').replace(/×/g, ''));
}
/** Opens an address, and writes the answer as the evidence file's lines do. */
async function visit(page: Page, who: string, name: string, path: string): Promise<{ status: number; ended: string; h1: string; messages: string }> {
  const r = await page.goto(BASE + path, { waitUntil: 'domcontentloaded' });
  await page.waitForLoadState('networkidle').catch(() => {});
  const h1 = fold(await page.locator('h1').first().innerText({ timeout: 3000 }).catch(() => ''));
  const messages = await messagesOf(page);
  const ended = new URL(page.url()).pathname;
  const v = { status: r?.status() ?? 0, ended, h1, messages };
  step += 1;
  jobsLine(`${who} ${String(step).padStart(2, '0')}-${name} ${path}: status ${v.status}${ended !== path.split('?')[0] ? `, ended at ${ended}` : ''}, h1 "${h1}", messages "${messages}"`);
  return v;
}

/**
 * A picture of the page at 1280 and at 390 wide, in the state it is in now.
 * A change of width can close an open menu, so `ready` (when given) runs after
 * each change of width and puts the pictured state back before the picture.
 */
async function shot(page: Page, name: string, fullPage = true, ready?: () => Promise<void>) {
  for (const [label, width, height] of [['desktop', 1280, 900], ['phone', 390, 844]] as const) {
    await page.setViewportSize({ width, height });
    await page.waitForTimeout(400);
    if (ready) {
      await ready();
      await page.waitForTimeout(300);
    }
    await page.screenshot({ path: join(OUT, 'pictures', `${name}-${label}.png`), fullPage });
  }
  await page.setViewportSize({ width: 1280, height: 900 });
  await page.waitForTimeout(300);
}

/**
 * The item's menu open and the page back at its top: a picture of the whole
 * page taken part-way down has the site's top bar in the middle of it.
 */
async function openAtTop(page: Page, open: () => Promise<void>) {
  await open();
  await page.evaluate(() => window.scrollTo(0, 0));
}

/** The first row's menu of actions in the site manager's list, opened (or closed again). */
async function rowMenu(page: Page, open: boolean) {
  const wrapper = page.locator('table tbody tr').first().locator('.dropbutton-wrapper').first();
  const isOpen = await wrapper.evaluate((el) => el.classList.contains('open'));
  if (isOpen !== open) {
    await wrapper.locator('.dropbutton__toggle, .dropbutton-toggle button').first().click();
  }
}

function findCanvas(file: string): string | null {
  for (const dir of CANVAS_DIRS) {
    const f = resolve(dir, CANVAS, file);
    if (existsSync(f)) {
      return f;
    }
  }
  return null;
}
/** One picture: the approved screen on the left, the built page on the right. */
async function beside(browser: Browser, canvasName: string, builtName: string) {
  for (const label of ['desktop', 'phone']) {
    const width = label === 'desktop' ? 1280 : 390;
    const canvas = findCanvas(`${canvasName}-${label}.png`);
    const built = join(OUT, 'pictures', `${builtName}-${label}.png`);
    if (!canvas || !existsSync(built)) {
      appendFileSync(join(OUT, 'results.txt'), `PICTURE MISSING: ${builtName} ${label}: ${canvas ? 'no built picture' : 'no approved screen'} (${canvasName}-${label}.png)\n`);
      continue;
    }
    const data = (f: string) => `data:image/png;base64,${readFileSync(f).toString('base64')}`;
    const context = await browser.newContext({ viewport: { width: width * 2 + 48, height: 900 } });
    await context.route('**/*', (route) => (/^data:/.test(route.request().url()) ? route.fallback() : route.abort()));
    try {
      const page = await context.newPage();
      await page.setContent(`<body style="margin:0;font:14px sans-serif;background:#fff"><p style="margin:8px 16px">${builtName} at ${width} px: approved ${canvasName}-${label}.png</p><div style="display:flex;gap:16px;padding:0 16px;align-items:flex-start"><figure style="margin:0;width:${width}px"><figcaption><b>Approved canvas</b></figcaption><img style="width:${width}px" src="${data(canvas)}"></figure><figure style="margin:0;width:${width}px"><figcaption><b>Built</b></figcaption><img style="width:${width}px" src="${data(built)}"></figure></div></body>`);
      await page.screenshot({ path: join(OUT, 'beside', `${builtName}-${label}-beside-canvas.png`), fullPage: true });
    }
    finally {
      await context.close();
    }
  }
}

// ---------------------------------------------------------------- the leg

test.describe.configure({ mode: 'default' });
test.setTimeout(15 * 60_000);

test.beforeEach(() => {
  failures = [];
});
test.afterEach(async ({}, testInfo) => {
  const ok = testInfo.status === 'passed' && failures.length === 0;
  appendFileSync(join(OUT, 'results.txt'), `${ok ? 'PASS' : 'FAIL'}: ${testInfo.title}${ok ? '' : ` (${[...failures, testInfo.error?.message?.split('\n')[0] ?? ''].filter(Boolean).join('; ')})`}\n`);
});
test.afterAll(async () => {
  for (const p of Object.values(people)) {
    await p.context.close().catch(() => {});
  }
});

test('A member reports a post in an open group, through the dialog', async ({ browser }) => {
  const sam = await as(browser, WHO.reporter_open);
  readBack('before: Sam Lee has reported the post', reportsOf('post', OPEN.post_to_report, WHO.reporter_open) === 'none', reportsOf('post', OPEN.post_to_report, WHO.reporter_open));
  const r = await reportThroughDialog(sam.page, {
    base: BASE, path: `/group/${OPEN.group}/stream`, itemId: OPEN.post_to_report, cardText: TEXT.open1, reason: 'Other', words: MEMBER_WORDS_OPEN,
    pictures: {
      menu: (p: Page, open: () => Promise<void>) => shot(p, '2a-report-menu', true, () => openAtTop(p, open)),
      dialog: (p: Page) => shot(p, '2b-report-dialog', false),
      after: (p: Page, open: () => Promise<void>) => shot(p, '2c-report-after', true, () => openAtTop(p, open)),
    },
  });
  jobsLine(`member 00-report-open /group/${OPEN.group}/stream: dialog "${r.dialogText}"; back at ${r.finalPath}; sentence ${r.sentenceOnReturn} time(s), then ${r.sentenceNextPage} on the next page; the item's menu reads "${r.menuText}"`);
  readBack('the dialog says the help line for an open group', fold(r.dialogText).includes(HELP_OPEN), r.dialogText);
  readBack('the sentence after the report, on the page the member comes back to', r.sentenceOnReturn === 1, `${r.sentenceOnReturn} time(s) ("${SENTENCE}")`);
  readBack('the sentence on the next page', r.sentenceNextPage === 0, `${r.sentenceNextPage} time(s)`);
  readBack('the item\'s menu reads Reported', /Reported/.test(r.menuText) && r.reportedLinkGone, `menu: "${r.menuText}"; the Report link is gone: ${r.reportedLinkGone}`);
  const stored = reportsOf('post', OPEN.post_to_report, WHO.reporter_open);
  readBack('drush: the report exists with the reason and the words', stored.includes(':open:Other:') && stored.includes(MEMBER_WORDS_OPEN), stored);
  expect(failures).toEqual([]);
});

test('A member reports a post in a members-only group, through the dialog', async ({ browser }) => {
  const tess = await as(browser, WHO.reporter_closed);
  readBack('before: Tess Ford has reported the post', reportsOf('post', CLOSED.post_to_report, WHO.reporter_closed) === 'none', reportsOf('post', CLOSED.post_to_report, WHO.reporter_closed));
  const r = await reportThroughDialog(tess.page, {
    base: BASE, path: `/group/${CLOSED.group}/stream`, itemId: CLOSED.post_to_report, cardText: TEXT.closed2, reason: 'Other', words: MEMBER_WORDS_CLOSED,
  });
  jobsLine(`member 00-report-closed /group/${CLOSED.group}/stream: dialog "${r.dialogText}"; back at ${r.finalPath}; sentence ${r.sentenceOnReturn} time(s), then ${r.sentenceNextPage} on the next page; the item's menu reads "${r.menuText}"`);
  readBack('the dialog says the help line for a members-only group', fold(r.dialogText).includes(HELP_CLOSED) && !fold(r.dialogText).includes("site's managers"), r.dialogText);
  readBack('the sentence after the report', r.sentenceOnReturn === 1, `${r.sentenceOnReturn} time(s)`);
  readBack('the sentence on the next page', r.sentenceNextPage === 0, `${r.sentenceNextPage} time(s)`);
  readBack('the item\'s menu reads Reported', /Reported/.test(r.menuText), r.menuText);
  const stored = reportsOf('post', CLOSED.post_to_report, WHO.reporter_closed);
  readBack('drush: the report exists with the words', stored.includes(':open:Other:') && stored.includes(MEMBER_WORDS_CLOSED), stored);
  expect(failures).toEqual([]);
});

test('Refusal: a report inside a members-only group is not in the site manager\'s list, page or notices', async ({ browser }) => {
  const steps = runNoticeSteps();
  readBack('the waiting notice steps ran (so a notice that would be made has been made)', /processed \d+/.test(steps), steps);
  const hidden = [TEXT.closed1.slice(0, 20), TEXT.closed2.slice(0, 20), '4821', SHOWN.author_closed, WHO.author_closed, 'Garden Committee', SHOWN.reporter_closed, WHO.reporter_closed, 'Hidden reason words', MEMBER_WORDS_CLOSED.slice(0, 25)];
  for (const [name, label] of [[WHO.sitemanager, 'the site manager in no group'], [WHO.sitemanager_member, 'the site manager who is a plain member of the group']] as const) {
    const p = await as(browser, name);
    const v = await visit(p.page, name, 'list-with-members-only-reports-open', '/admin/content/reports');
    readBack(`${label} opens the list`, v.status === 200, `status ${v.status}`);
    const rows = await p.page.locator('table tbody tr').allInnerTexts();
    const flat = rows.map(fold).join(' || ');
    readBack(`${label}: the list has the two reports outside members-only groups and no other row`, rows.length === 2 && flat.includes(SHOWN.reporter_open) && flat.includes(SHOWN.reporter_seeded), `${rows.length} row(s): ${flat}`);
    const raw = await p.context.request.get(`${BASE}/admin/content/reports`);
    const source = await raw.text();
    const visible = fold(await p.page.locator('body').innerText());
    // The group's name is on every page of a person who is a member of it (her group menu); it is checked for the person who is not.
    const names = name === WHO.sitemanager ? hidden : hidden.filter((h) => h !== 'Garden Committee');
    const leaks = names.filter((h) => source.includes(h) || visible.includes(h));
    readBack(`${label}: the page source and the page hold none of the item, its writer, the group, the reporter or the words`, leaks.length === 0, leaks.length ? `FOUND: ${leaks.join(' | ')}` : `none of ${names.length} checked (${names.join(' | ')})`);
    // Notices: the one for a report outside is the positive control.
    let text = '';
    for (const path of ['/notifications', '/activities/streams/notifications']) {
      const nv = await visit(p.page, name, 'notices', path);
      text += ` ${fold(await p.page.locator('body').innerText())} ${nv.h1}`;
    }
    readBack(`${label}: the notices show the report made outside a members-only group (control)`, new RegExp(`${SHOWN.reporter_open}[^.]*reported content as inappropriate`).test(text) || name === WHO.sitemanager_member, name === WHO.sitemanager_member ? 'not asked of her (she may also be told as a member)' : 'found');
    readBack(`${label}: the notices show nothing of the report made inside`, !new RegExp(`${SHOWN.reporter_closed}[^.]*reported content as inappropriate`).test(text), 'no notice from Tess Ford');
  }
  // The organizer of the group is told, which shows the notices were made.
  const rosa = await as(browser, WHO.organizer);
  let text = '';
  for (const path of ['/notifications', '/activities/streams/notifications']) {
    await visit(rosa.page, WHO.organizer, 'notices', path);
    text += ` ${fold(await rosa.page.locator('body').innerText())}`;
  }
  readBack('the group\'s organizer is told of the report inside (control)', new RegExp(`${SHOWN.reporter_closed}[^.]*reported content as inappropriate`).test(text), 'found');
  expect(failures).toEqual([]);
});

test('Job 1: the site manager removes a reported post and closes another report', async ({ browser }) => {
  const dana = await as(browser, WHO.sitemanager);
  const v = await visit(dana.page, WHO.sitemanager, 'list-open', '/admin/content/reports');
  readBack('the site manager opens the list', v.status === 200 && /Report overview/.test(v.h1), `status ${v.status}, h1 "${v.h1}"`);
  const rows = (await dana.page.locator('table tbody tr').allInnerTexts()).map(fold);
  jobsLine(`sitemanager rows: ${rows.join(' || ')}`);
  const sam = rows.find((r) => r.includes(SHOWN.reporter_open)) ?? '';
  readBack('a row shows the item, the reporter, the reason and the words', sam.includes('Post') && sam.includes(SHOWN.author_open) && sam.includes('Other') && sam.includes(MEMBER_WORDS_OPEN), sam);
  // The approved screen shows the first row's menu open (Close report, Delete post).
  await shot(dana.page, '3a-sm-list', true, () => rowMenu(dana.page, true));
  await rowMenu(dana.page, false);
  // The method that makes a close address's token gives the very token the site puts on its own link.
  const own = await dana.page.locator(`a[href*="/content-report/${OPEN.report}/close?token="]`).first().getAttribute('href');
  const ownToken = new URL(own ?? '', BASE).searchParams.get('token') ?? '';
  readBack('the token method gives the site\'s own token for a close address (control)', ownToken !== '' && ownToken === tokenFor(WHO.sitemanager, `/content-report/${OPEN.report}/close`), ownToken === '' ? 'no link found' : 'same token');

  // Remove the post a member reported.
  const row = dana.page.locator('table tbody tr', { hasText: SHOWN.reporter_open }).first();
  await row.locator('button').last().click();
  await dana.page.waitForTimeout(300);
  await row.getByRole('link', { name: /Delete post/ }).click();
  await dana.page.waitForLoadState('networkidle');
  jobsLine(`sitemanager 00-delete-form ${new URL(dana.page.url()).pathname}: h1 "${fold(await dana.page.locator('h1').first().innerText())}"`);
  await dana.page.locator('input#edit-submit, button#edit-submit').first().click();
  await dana.page.waitForLoadState('networkidle');
  jobsLine(`sitemanager 00-after-delete ${new URL(dana.page.url()).pathname}: messages "${await messagesOf(dana.page)}"`);
  readBack('drush: the post is gone', !exists('post', OPEN.post_to_report), `post ${OPEN.post_to_report} exists: ${exists('post', OPEN.post_to_report)}`);
  readBack('drush: its report is gone with it', reportsOf('post', OPEN.post_to_report, WHO.reporter_open) === 'none', reportsOf('post', OPEN.post_to_report, WHO.reporter_open));

  // Close the second report.
  await visit(dana.page, WHO.sitemanager, 'list-after-remove', '/admin/content/reports');
  const second = dana.page.locator('table tbody tr', { hasText: SHOWN.reporter_seeded }).first();
  readBack('the second report is still open before it is closed', reportState(OPEN.report) === 'open', reportState(OPEN.report));
  await second.locator('button').last().click();
  await dana.page.waitForTimeout(300);
  await second.getByRole('link', { name: /Close report/ }).click();
  await dana.page.waitForLoadState('networkidle');
  jobsLine(`sitemanager 00-after-close ${new URL(dana.page.url()).pathname}: messages "${await messagesOf(dana.page)}"`);
  readBack('drush: the second report\'s status is closed', reportState(OPEN.report) === 'closed', reportState(OPEN.report));
  readBack('drush: the post of the second report is still there', exists('post', OPEN.post_reported), `post ${OPEN.post_reported} exists`);

  // The list in its first state with nothing to show.
  const empty = await visit(dana.page, WHO.sitemanager, 'list-empty', '/admin/content/reports');
  const body = fold(await dana.page.locator('body').innerText());
  readBack('the list says it has nothing to show, with no Reset button', /No reports match these filters\./.test(body) && (await dana.page.locator('input[value="Reset"], button:has-text("Reset"), a:has-text("Reset")').count()) === 0, `status ${empty.status}; sentence present: ${/No reports match these filters\./.test(body)}`);
  await shot(dana.page, '3b-sm-list-empty');
  expect(failures).toEqual([]);
});

test('Job 2: the site manager blocks a person', async ({ browser }) => {
  const ola = await as(browser, WHO.blockable);
  const before = await visit(ola.page, WHO.blockable, 'signed-in-before-block', '/user');
  readBack('the member is signed in before (the page answers and is not the sign-in page)', before.status === 200 && !before.ended.startsWith('/user/login'), `ended at ${before.ended}`);
  readBack('drush: the account is active before', accountStatus(WHO.blockable) === 'active', accountStatus(WHO.blockable));
  // A second sign-in link, made while the account is still active, to be tried after the block.
  const link = drush('uli', `--name=${WHO.blockable}`, '--no-browser').split('\n').pop() ?? '';
  const dana = await as(browser, WHO.sitemanager);
  const v = await visit(dana.page, WHO.sitemanager, 'people', '/admin/people');
  readBack('the site manager opens People', v.status === 200 && /People/.test(v.h1), `status ${v.status}`);
  const row = dana.page.locator('table tbody tr', { hasText: SHOWN.blockable }).first();
  await row.locator('input[type="checkbox"]').check({ force: true });
  const options = await dana.page.locator('select[name="action"] option').allInnerTexts();
  jobsLine(`sitemanager people actions offered: ${options.map(fold).join(' | ')}`);
  await shot(dana.page, '08-block-people');
  await dana.page.locator('select[name="action"]').selectOption({ label: 'Block the selected users' });
  await dana.page.locator('#edit-submit').first().click();
  await dana.page.waitForLoadState('networkidle');
  jobsLine(`sitemanager 00-after-block ${new URL(dana.page.url()).pathname}: messages "${await messagesOf(dana.page)}"`);
  readBack('drush: the account is blocked', accountStatus(WHO.blockable) === 'blocked', accountStatus(WHO.blockable));
  // The person's own browser: the session is gone.
  const after = await visit(ola.page, WHO.blockable, 'signed-in-after-block', '/user');
  readBack('the blocked member\'s open browser is signed out', after.ended.startsWith('/user/login') || /Log in/.test(after.h1), `ended at ${after.ended}, h1 "${after.h1}"`);
  // The sign-in link made before the block is refused.
  const fresh = await browser.newContext({ viewport: { width: 1280, height: 900 } });
  await fresh.route('**/*', (route) => (new URL(route.request().url()).origin === BASE ? route.fallback() : route.abort()));
  try {
    const page = await fresh.newPage();
    await page.goto(link.replace(/^https?:\/\/[^/]+/, BASE), { waitUntil: 'domcontentloaded' });
    const m = await messagesOf(page);
    jobsLine(`${WHO.blockable} 00-sign-in-link-after-block: ended at ${new URL(page.url()).pathname}, messages "${m}"`);
    const home = await page.goto(`${BASE}/user`, { waitUntil: 'domcontentloaded' });
    const ended = new URL(page.url()).pathname;
    readBack('the sign-in link made before the block does not sign the member in', ended.startsWith('/user/login') || ended.startsWith('/user/password'), `the link ended at ${ended} with "${m}"; then /user answered ${home?.status()} at ${ended}`);
  }
  finally {
    await fresh.close();
  }
  expect(failures).toEqual([]);
});

test('Job 3: the site manager edits a site page written by another account', async ({ browser }) => {
  const dana = await as(browser, WHO.sitemanager);
  const id = SEED.site_page.id;
  readBack('the page is written by another account', phpEval(`echo \\Drupal::entityTypeManager()->getStorage("node")->load(${id})->getOwner()->getAccountName();`) === WHO.organizer, WHO.organizer);
  const v = await visit(dana.page, WHO.sitemanager, 'edit-site-page', `/node/${id}/edit`);
  readBack('the site manager opens the edit form', v.status === 200 && /Edit Page/.test(v.h1), `status ${v.status}, h1 "${v.h1}"`);
  await shot(dana.page, '06-edit-site-page');
  await dana.page.locator('#edit-title-0-value').fill(NEW_TITLE);
  await dana.page.locator('#edit-submit').first().click();
  await dana.page.waitForLoadState('networkidle');
  jobsLine(`sitemanager 00-after-save ${new URL(dana.page.url()).pathname}: messages "${await messagesOf(dana.page)}"`);
  readBack('drush: the page has the new title', nodeTitle(id) === NEW_TITLE, nodeTitle(id));
  expect(failures).toEqual([]);
});

test('Refusal: the site manager cannot remove or close anything inside a members-only group', async ({ browser }) => {
  const targets: Array<[string, string, () => boolean]> = [
    [`/node/${CLOSED.topic}/delete`, 'the topic', () => exists('node', CLOSED.topic)],
    [`/post/${CLOSED.post_reported}/delete`, 'the post', () => exists('post', CLOSED.post_reported)],
    [`/comment/${CLOSED.topic_reply}/delete`, 'the reply', () => exists('comment', CLOSED.topic_reply)],
  ];
  for (const [name, label] of [[WHO.sitemanager, 'the site manager in no group'], [WHO.sitemanager_member, 'the site manager who is a plain member of the group']] as const) {
    const p = await as(browser, name);
    for (const [path, what, still] of targets) {
      const v = await visit(p.page, name, 'refused', path);
      readBack(`${label}: ${path} (${what}) answers 403, and the item is still there`, v.status === 403 && still(), `status ${v.status}; still there: ${still()}`);
    }
    const close = `/content-report/${CLOSED.report}/close`;
    const token = tokenFor(name, close);
    const r = await p.page.goto(`${BASE}${close}?token=${token}`, { waitUntil: 'domcontentloaded' });
    jobsLine(`${name} 00-close-address-with-own-token ${close}?token=<the visitor's own, made now, not kept>: status ${r?.status()}`);
    readBack(`${label}: the close address for the report inside, with the visitor's own token, answers 403 and the report is still open`, r?.status() === 403 && reportState(CLOSED.report) === 'open', `status ${r?.status()}; report ${CLOSED.report}: ${reportState(CLOSED.report)}`);
    const r2 = await p.page.goto(`${BASE}${close}`, { waitUntil: 'domcontentloaded' });
    readBack(`${label}: the close address without a token answers 403 too`, r2?.status() === 403 && reportState(CLOSED.report) === 'open', `status ${r2?.status()}`);
  }
  expect(failures).toEqual([]);
});

test('The organizers\' Reports page: the organizer sees, removes and closes the reports in their members-only group', async ({ browser }) => {
  const rosa = await as(browser, WHO.organizer);
  const v = await visit(rosa.page, WHO.organizer, 'reports', `/group/${CLOSED.group}/reports`);
  readBack('the organizer opens the group\'s Reports page', v.status === 200 && /Garden Committee|Reports in this group/.test(v.h1 + (await rosa.page.locator('body').innerText())), `status ${v.status}, h1 "${v.h1}"`);
  const rows = (await rosa.page.locator('table tbody tr').allInnerTexts()).map(fold);
  jobsLine(`organizer rows: ${rows.join(' || ')}`);
  readBack('two open reports are listed', rows.length === 2 && rows.some((r) => r.includes(TEXT.closed1.slice(0, 20))) && rows.some((r) => r.includes(TEXT.closed2.slice(0, 20))), `${rows.length} row(s)`);
  await shot(rosa.page, '1b-org-two');
  // Remove the first reported post.
  const first = rosa.page.locator('table tbody tr', { hasText: TEXT.closed1.slice(0, 20) }).first();
  await first.getByRole('link', { name: 'Remove' }).click();
  await rosa.page.waitForLoadState('networkidle');
  jobsLine(`organizer 00-delete-form ${new URL(rosa.page.url()).pathname}: h1 "${fold(await rosa.page.locator('h1').first().innerText())}"`);
  await rosa.page.locator('input#edit-submit, button#edit-submit').first().click();
  await rosa.page.waitForLoadState('networkidle');
  const msg = await messagesOf(rosa.page);
  jobsLine(`organizer 00-after-remove ${new URL(rosa.page.url()).pathname}: messages "${msg}"`);
  readBack('the page says the post is removed, once', (msg.match(/The post is removed, and its report with it\./g) ?? []).length === 1, msg);
  readBack('drush: the post is gone', !exists('post', CLOSED.post_reported), `post ${CLOSED.post_reported} exists: ${exists('post', CLOSED.post_reported)}`);
  readBack('drush: its report is gone', reportState(CLOSED.report) === 'gone', reportState(CLOSED.report));
  const left = (await rosa.page.locator('table tbody tr').allInnerTexts()).map(fold);
  readBack('one report is left on the page', left.length === 1 && left[0].includes(TEXT.closed2.slice(0, 20)), `${left.length} row(s)`);
  await shot(rosa.page, '1c-org-removed');
  // Close the other.
  const mine = reportsOf('post', CLOSED.post_to_report, WHO.reporter_closed);
  const closeId = Number(mine.split(':')[0]);
  await rosa.page.locator('table tbody tr').first().getByRole('link', { name: 'Close report' }).click();
  await rosa.page.waitForLoadState('networkidle');
  const msg2 = await messagesOf(rosa.page);
  jobsLine(`organizer 00-after-close ${new URL(rosa.page.url()).pathname}: messages "${msg2}"`);
  readBack('the page says the report is closed, once', (msg2.match(/The report is closed\./g) ?? []).length === 1, msg2);
  readBack('drush: the second report\'s status is closed and its post is still there', reportState(closeId) === 'closed' && exists('post', CLOSED.post_to_report), `report ${closeId}: ${reportState(closeId)}; post there: ${exists('post', CLOSED.post_to_report)}`);
  const clean = await visit(rosa.page, WHO.organizer, 'reports-after', `/group/${CLOSED.group}/reports`);
  const text = fold(await rosa.page.locator('body').innerText());
  readBack('the page again says there are no open reports', /No open reports\./.test(text) && !/is removed|report is closed/.test(text), `status ${clean.status}`);
  await shot(rosa.page, '1a-org-empty');
  expect(failures).toEqual([]);
});

test('The organizers\' Reports page on a phone: its own tab is in view every time it is opened', async ({ browser }) => {
  const TIMES = 6;
  const seen: string[] = [];
  for (let i = 1; i <= TIMES; i++) {
    // A new window each time, signed in with a link made now, at 390 wide.
    const link = drush('uli', `--name=${WHO.organizer}`, '--no-browser').split('\n').pop() ?? '';
    const context = await browser.newContext({ viewport: { width: 390, height: 844 } });
    try {
      await context.routeWebSocket(/.*/, (ws) => ws.close());
      await context.route('**/*', (route) => (new URL(route.request().url()).origin === BASE ? route.fallback() : route.abort()));
      const page = await context.newPage();
      await page.goto(link.replace(/^https?:\/\/[^/]+/, BASE), { waitUntil: 'domcontentloaded' });
      await page.goto(`${BASE}/group/${CLOSED.group}/reports`, { waitUntil: 'domcontentloaded' });
      await page.waitForLoadState('networkidle').catch(() => {});
      await page.waitForTimeout(1500);
      // The same test as the look check of the existing-site leg: the active tab lies inside the strip's box and the screen.
      const s = await page.evaluate(() => {
        const strip = document.querySelector('#block-socialblue-local-tasks');
        const active = strip?.querySelector('li.active a, a.is-active') ?? null;
        if (!strip || !active) {
          return { name: '', inView: false };
        }
        const a = active.getBoundingClientRect();
        const box = (active.closest('.navbar-scrollable') ?? strip).getBoundingClientRect();
        return { name: (active.textContent ?? '').replace(/\s+/g, ' ').trim(), inView: a.width > 0 && a.left >= box.left - 1 && a.right <= box.right + 1 && a.right <= window.innerWidth };
      });
      jobsLine(`organizer ${String(i).padStart(2, '0')}-reports-phone /group/${CLOSED.group}/reports at 390 wide: active tab "${s.name}" ${s.inView ? 'in view' : 'OUT OF VIEW'}`);
      seen.push(s.inView && s.name === 'Reports' ? 'in view' : `OUT OF VIEW ("${s.name}")`);
    } finally {
      await context.close();
    }
  }
  readBack(`on a phone (390 wide) the organizer's Reports page shows its own tab in view each of ${TIMES} times, each time in a new window`, seen.every((x) => x === 'in view'), `${seen.filter((x) => x === 'in view').length} of ${TIMES} in view${seen.every((x) => x === 'in view') ? '' : `: ${seen.join(', ')}`}`);
  expect(failures).toEqual([]);
});

test('The pages of Open Social this cut leaves as they were, as built', async ({ browser }) => {
  const dana = await as(browser, WHO.sitemanager);
  const v = await visit(dana.page, WHO.sitemanager, 'remove-topic', `/node/${OPEN.topic}/delete`);
  readBack('the site manager opens the delete form of a topic in the open group', v.status === 200, `status ${v.status}, h1 "${v.h1}"`);
  await shot(dana.page, '07-remove-topic');
  const admin = await as(browser, WHO.administrator);
  const s = await visit(admin.page, WHO.administrator, 'report-settings', '/admin/config/opensocial/content-reporting');
  readBack('the administrator opens the report settings', s.status === 200, `status ${s.status}, h1 "${s.h1}"`);
  await shot(admin.page, '09-report-settings');
  const denied = await visit(dana.page, WHO.sitemanager, 'report-settings', '/admin/config/opensocial/content-reporting');
  readBack('the site manager does not open the report settings', denied.status === 403, `status ${denied.status}`);
  expect(failures).toEqual([]);
});

test('Each screen of the approved set, beside its built picture', async ({ browser }) => {
  for (const name of ['1a-org-empty', '1b-org-two', '1c-org-removed', '2a-report-menu', '2b-report-dialog', '2c-report-after', '3a-sm-list', '3b-sm-list-empty']) {
    await beside(browser, name, name);
  }
});
