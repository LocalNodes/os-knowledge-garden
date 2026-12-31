// The site's pages run their scripts without an error.
//
// A script that throws on load stops the rest of its aggregate file, so one
// missing library dependency can silently switch off others: Open Social's
// script that takes links inside aria-hidden out of the Tab order, the like
// buttons, the photo viewer, the chat. Drupal core 11.5 orders libraries by
// their declared dependencies only, and on it Open Social 17's theme libraries
// threw on every page; no other check here noticed. This spec opens the main
// pages signed out, as a member and as the steward, and fails on any uncaught
// page error.
//
// Each page must also be the page it was meant to be: it answers 200, ends at
// the expected address and shows an element only that page has. An error page
// or a sign-in form throws no script error either, so without this a broken
// page would pass.
//
// NO LIVE AI (helpers/ai-guard.ts): any AI request a page makes is answered
// with an empty reply, and the test fails if one went live.
import { test, expect, type Locator, type Page } from '@playwright/test';
import { assertNoLiveAi, guardAi } from './helpers/ai-guard';

interface Screen {
  path: string;
  /** Where the visit ends, when a redirect is meant. */
  lands?: string;
  /** Something only this page has. */
  shows: (page: Page) => Locator;
}

const title = (name: string) => (page: Page) => page.getByRole('heading', { level: 1, name, exact: true });
const element = (selector: string) => (page: Page) => page.locator(selector);

function groupId(name: 'LN_GROUP' | 'LN_PUBLIC_GROUP'): string {
  const gid = process.env[name];
  expect(gid, `global setup exports ${name}`).toMatch(/^\d+$/);
  return gid!;
}

function screens(projectName: string): Screen[] {
  const garden = `/group/${groupId('LN_GROUP')}`;
  const lists: Screen[] = [
    { path: '/explore', shows: title('Explore Stream') },
    { path: '/community-events', shows: title('All events') },
    { path: '/all-groups', shows: title('All groups') },
    { path: '/all-topics', shows: title('All topics') },
  ];
  if (projectName === 'anonymous') {
    const open = `/group/${groupId('LN_PUBLIC_GROUP')}`;
    const signIn = element('form#social-user-login-form');
    return [
      { path: '/', shows: element('#block-socialblue-anhomepageheroblock') },
      ...lists,
      // A visitor's group page is About; the stream sends them there.
      { path: `${open}/stream`, lands: `${open}/about`, shows: title('A11y Open Garden') },
      { path: `${open}/about`, shows: title('A11y Open Garden') },
      // A group for signed-in people asks a visitor to sign in.
      { path: `${garden}/about`, lands: '/user/login', shows: signIn },
      { path: '/user/login', shows: signIn },
      { path: '/user/register', shows: element('form#user-register-form') },
    ];
  }
  const home = element('.user-logged-in #block-socialblue-views-block-upcoming-events-block-my-upcoming-events');
  return [
    { path: '/', shows: home },
    ...lists,
    { path: `${garden}/stream`, shows: title('A11y Garden') },
    { path: `${garden}/about`, shows: title('A11y Garden') },
    { path: '/stream', lands: '/', shows: home },
    { path: '/node/add/topic', shows: element('form#node-topic-form') },
    { path: '/node/add/event', shows: element('form#node-event-form') },
  ];
}

test('the main pages run their scripts without an error', async ({ page }, testInfo) => {
  test.setTimeout(180_000);
  const guard = await guardAi(page, async (_route, _request, fulfil) => fulfil({}));
  const errors: string[] = [];
  let current = '';
  page.on('pageerror', (error) => {
    const at = (error.stack ?? '').split('\n')[1]?.trim() ?? '';
    errors.push(`${current}: ${error.message} ${at}`.slice(0, 400));
  });
  for (const { path, lands, shows } of screens(testInfo.project.name)) {
    current = path;
    const response = await page.goto(path, { waitUntil: 'load' });
    expect(response?.status(), `${path} answers 200`).toBe(200);
    expect(new URL(page.url()).pathname, `where ${path} ends`).toBe(lands ?? path);
    await expect(shows(page), `${path} shows its own content`).toBeVisible();
    // Behaviours attach on DOMContentLoaded; give late scripts a moment.
    await page.waitForTimeout(500);
  }
  expect(errors, 'no page threw a script error').toEqual([]);
  assertNoLiveAi(guard);
});
