// A member reporting an item through the dialog the Report link opens, in a
// real browser: the item's menu is opened, Report is chosen, a reason is
// ticked, words are typed when the reason asks for them, and the form is sent.
// Then the sentence the site says after a report is counted on the page the
// member comes back to, and on the next page.
//
// Used by tests/walk/jobs.spec.ts (the acting leg) and tests/walk/report-once.mjs
// (one report on a site kept up). It acts, so both refuse any address but the
// local walk site's own.
//
// `pictures` is an optional object of async functions, each called with the
// page at that moment: menu (the item's menu is open), dialog (the dialog is
// open with the reason chosen and the words typed), after (the page the
// member came back to, with the item's menu open again).
export const SENTENCE = 'Your report has been submitted.';

const count = (text, what) => text.split(what).length - 1;

// The item's menu, open: a change of the window's width can close it, so a
// picture taken at another width asks for it again first.
async function openMenu(toggle) {
  await toggle.scrollIntoViewIfNeeded();
  if ((await toggle.getAttribute('aria-expanded')) !== 'true') {
    await toggle.click();
  }
}

export async function reportThroughDialog(page, { base, path, kind = 'post', itemId, cardText, reason = 'Other', words = '', pictures = {} }) {
  await page.goto(base + path, { waitUntil: 'networkidle' });
  const link = page.locator(`a[href*="/flag/details/flag/report_${kind}/${itemId}"]`).first();
  const card = page.locator('.card--stream').filter({ hasText: cardText }).first();
  const toggle = link.locator('xpath=ancestor::ul[1]/preceding-sibling::*[contains(@class,"dropdown-toggle")][1]');
  await toggle.scrollIntoViewIfNeeded();
  await toggle.click();
  if (pictures.menu) {
    await pictures.menu(page, () => openMenu(toggle));
  }
  await link.click();
  await page.waitForSelector('.ui-dialog, .modal-dialog', { timeout: 15_000 });
  await page.waitForTimeout(800);
  const dialog = page.locator('.ui-dialog, .modal-dialog').first();
  await dialog.locator('label', { hasText: new RegExp(`^\\s*${reason}\\s*$`) }).first().click();
  if (words) {
    await page.waitForTimeout(300);
    await dialog.locator('textarea').first().fill(words);
  }
  const dialogText = (await dialog.innerText()).replace(/\s+/g, ' ').trim();
  if (pictures.dialog) {
    await pictures.dialog(page);
  }
  await dialog.locator('button:has-text("Report")').last().click();
  // The form is sent, and the page the member started on comes back.
  await page.waitForFunction(() => !document.querySelector('.ui-dialog, .modal-dialog'), null, { timeout: 30_000 }).catch(() => {});
  await page.waitForLoadState('networkidle');
  await page.waitForTimeout(1000);
  const sentenceOnReturn = count(await page.content(), SENTENCE);
  const finalPath = new URL(page.url()).pathname;
  // The item's menu again: the Report entry now reads "Reported".
  const toggleAfter = card.locator('.dropdown-toggle').first();
  await toggleAfter.scrollIntoViewIfNeeded();
  await toggleAfter.click();
  await page.waitForTimeout(400);
  const menuText = (await card.locator('ul.dropdown-menu').first().innerText()).replace(/\s+/g, ' ').trim();
  if (pictures.after) {
    await pictures.after(page, () => openMenu(toggleAfter));
  }
  await page.goto(base + path, { waitUntil: 'networkidle' });
  const sentenceNextPage = count(await page.content(), SENTENCE);
  return { dialogText, sentenceOnReturn, sentenceNextPage, finalPath, menuText, reportedLinkGone: (await link.count()) === 0 };
}
