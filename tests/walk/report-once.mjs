// One member makes one report through the dialog on a walk site that is kept
// up, and the sentence after it is counted. It is how a site made with a demo
// module (the existing-site leg's own site) is checked: the report is made
// and read back, and the sentence is counted on the page the member comes
// back to.
//
//   WALK_PORT=<port> WALK_CONTAINER=<site container id> WALK_OUT=<folder> \
//     node tests/walk/report-once.mjs <member's account name> <post id> [<report's reason>]
//
// It acts, so it runs only against http://127.0.0.1:<WALK_PORT>. The post is
// found as a card on the page named by WALK_PAGE (default /stream, the
// member's own stream; a post's own page has no card to open a menu on).
// Prints one line for the summary and writes it to
// <WALK_OUT>/report-once.txt. The one-time sign-in link is never printed.
import { chromium } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import { appendFileSync, mkdirSync } from 'node:fs';
import { join } from 'node:path';
import { reportThroughDialog } from './report-dialog.mjs';

const [member, postId, reason = 'Spam'] = process.argv.slice(2);
const port = process.env.WALK_PORT ?? '';
const cid = process.env.WALK_CONTAINER ?? '';
const out = process.env.WALK_OUT ?? '';
const pagePath = process.env.WALK_PAGE ?? '/stream';
if (!member || !/^\d+$/.test(postId ?? '') || !/^\d+$/.test(port) || !cid) {
  console.error('usage: WALK_PORT=<port> WALK_CONTAINER=<id> [WALK_OUT=<folder>] node tests/walk/report-once.mjs <account name> <post id> [<reason>]');
  process.exit(2);
}
const base = `http://127.0.0.1:${port}`;
const drush = (...args) => execFileSync('docker', ['exec', '-u', 'www-data', cid, '/var/www/html/vendor/bin/drush', '-r', '/var/www/html/html', `--uri=${base}`, ...args], { encoding: 'utf8', timeout: 180_000 }).trim();
const phpEval = (code) => drush('php:eval', code).split('\n').pop();

const link = drush('uli', `--name=${member}`, '--no-browser').split('\n').pop();
const demoOn = phpEval('echo \\Drupal::moduleHandler()->moduleExists("social_demo") ? "on" : "off";');
const reportsBefore = phpEval(`echo count(\\Drupal::entityTypeManager()->getStorage("flagging")->loadByProperties(["flag_id" => "report_post", "entity_id" => ${postId}, "uid" => user_load_by_name("${member}")->id()]));`);
const browser = await chromium.launch({ channel: process.env.LN_BROWSER_CHANNEL ?? 'chrome' });
const context = await browser.newContext({ viewport: { width: 1280, height: 900 } });
await context.route('**/*', (route) => (new URL(route.request().url()).origin === base ? route.fallback() : route.abort()));
try {
  const page = await context.newPage();
  await page.goto(link.replace(/^https?:\/\/[^/]+/, base));
  await page.goto(base + pagePath, { waitUntil: 'networkidle' });
  const card = page.locator('.card--stream').filter({ has: page.locator(`a[href*="/flag/details/flag/report_post/${postId}"]`) }).first();
  const cardText = (await card.innerText()).replace(/\s+/g, ' ').trim();
  const r = await reportThroughDialog(page, { base, path: pagePath, itemId: postId, cardText: cardText.slice(0, 20), reason });
  const reportsAfter = phpEval(`echo count(\\Drupal::entityTypeManager()->getStorage("flagging")->loadByProperties(["flag_id" => "report_post", "entity_id" => ${postId}, "uid" => user_load_by_name("${member}")->id()]));`);
  const line = `report-once: ${member} reported post ${postId} through the dialog (reason ${reason}); read back by drush: reports of that person on that post ${reportsBefore} before, ${reportsAfter} after; social_demo is ${demoOn}; the sentence on the page the member came back to (${r.finalPath}): ${r.sentenceOnReturn} time(s); on the next page: ${r.sentenceNextPage} time(s); the menu reads: "${r.menuText}"`;
  console.log(line);
  if (out) {
    mkdirSync(out, { recursive: true });
    appendFileSync(join(out, 'report-once.txt'), `${line}\n`);
  }
}
finally {
  await browser.close();
}
