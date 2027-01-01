// Signed out, with the sign-in on (a site with funds on): the top bar keeps
// its height, and the welcome block, the log-in page and the sign-up page
// offer "Sign in" (whose click goes to the top-bar sign-in), "Use a browser
// wallet", "Email me a sign-in link" and a quiet "Manager sign-in", in that
// order (localnodes_web3's SignIn). Members get no password form; "Manager
// sign-in" opens /user/login?manager=1, which has it.
//
// Runs in the anonymous project. It skips only when LN_WEB3_OFF=1 says the
// site has the sign-in off; otherwise a missing sign-in fails it. It never
// starts a real sign-in: the click checks swap the top-bar button for a
// stand-in with the same class and count the clicks that reach it.
//
// The connector's script loads from elsewhere and can fail to arrive, fail
// after a click or stall. Each of those offers the emailed link in one plain
// line, never a password form: the "script blocked" tests abort it, the
// "button gone" tests remove the connector's button after the controls
// became ready, and the "fails" and "stalls" tests use a stand-in button.
//
// The emailed sign-in link ships switched on (localnodes_web3.settings). The
// "emailed link off" test switches it off through drush and back on.
import { execFileSync } from 'node:child_process';
import { test, expect, type Page } from '@playwright/test';

const WIDTHS = [1280, 390];
const WEB3_OFF = process.env.LN_WEB3_OFF === '1';
const CONNECTOR_SCRIPT = '**/siwe_login_waap/js/siwe-login-waap.js*';
const OFFER = "Sign-in didn't open here. We can email you a link instead.";
const OFFER_OFF = "Sign-in didn't open here. Please try again in a few minutes.";

/** Switches the emailed link on or off on the test site. */
function emailLink(on: boolean): void {
  execFileSync('ddev', ['drush', 'php:eval', `\\Drupal::configFactory()->getEditable('localnodes_web3.settings')->set('email_link', ${on ? 'TRUE' : 'FALSE'})->save();`], { stdio: 'pipe' });
}

/** Makes (or resets) a site manager with a known password; returns its name. */
function manager(): string {
  const name = 'signin-order-manager';
  execFileSync('ddev', ['drush', 'php:eval', `
    $storage = \\Drupal::entityTypeManager()->getStorage('user');
    $found = $storage->loadByProperties(['name' => '${name}']);
    $account = $found ? reset($found) : $storage->create(['name' => '${name}', 'mail' => '${name}@example.com']);
    $account->setPassword('${name}-password')->activate()->addRole('sitemanager');
    $account->save();
  `], { stdio: 'pipe' });
  return name;
}

/** The sign-in area on the page: the welcome block's or the form's. */
function area(page: Page, path: string) {
  return page.locator(path === '/' ? '.hero-cta-wrapper[data-ln-signin-area]' : '.ln-signin-entry[data-ln-signin-area]');
}

/** The top bar's height, and its height with the sign-in block hidden. */
async function barHeights(page: Page): Promise<[number, number]> {
  const bar = () => page.evaluate(() => document.querySelector('.navbar')!.getBoundingClientRect().height);
  const shown = await bar();
  const hide = await page.addStyleTag({ content: '#block-siwe-login{display:none!important}' });
  const hidden = await bar();
  // Removed rather than overridden, so the block keeps its own display.
  await hide.evaluate((e) => e.remove());
  return [shown, hidden];
}

/**
 * Swaps the top-bar button for a stand-in; returns a click counter.
 *
 * 'fails': a click shows an error message, as the sign-in does when it
 * fails. 'stalls' and 'opens': a click only counts.
 */
async function standIn(page: Page, then: 'opens' | 'fails' | 'stalls' = 'opens'): Promise<() => Promise<number>> {
  await expect(page.locator('[data-siwe-login-waap] .siwe-login-waap__button')).toBeVisible();
  await page.evaluate((fails) => {
    const real = document.querySelector('[data-siwe-login-waap] .siwe-login-waap__button')!;
    const fake = real.cloneNode(true) as HTMLButtonElement;
    (window as any).__lnClicks = 0;
    fake.addEventListener('click', () => {
      (window as any).__lnClicks++;
      if (fails) {
        new (window as any).Drupal.Message().add('x', { type: 'error' });
      }
    });
    real.replaceWith(fake);
  }, then === 'fails');
  return () => page.evaluate(() => (window as any).__lnClicks as number);
}

test.describe('sign-in entry points', () => {
  test.beforeEach(async ({ page }, testInfo) => {
    test.skip(testInfo.project.name !== 'anonymous', 'runs signed out');
    test.skip(WEB3_OFF, 'LN_WEB3_OFF=1: the sign-in is off on this site');
    await page.goto('/');
    await expect(page.locator('[data-siwe-login-waap]'), 'the top-bar sign-in is on the page').toHaveCount(1);
  });

  for (const width of WIDTHS) {
    test(`top bar is no taller with the sign-in, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      for (const path of ['/', '/user/login', '/user/register']) {
        await page.goto(path);
        await expect(page.locator('[data-siwe-login-waap] .siwe-login-waap__button')).toBeVisible();
        const [shown, hidden] = await barHeights(page);
        expect(shown, path).toBe(hidden);
        await expect(page.locator('.navbar .ln-safety-help-link')).toHaveCount(0);
        // The button sits on the menu's line, centred in the bar.
        const button = (await page.locator('[data-siwe-login-waap] .siwe-login-waap__button').boundingBox())!;
        expect(Math.abs(button.y + button.height / 2 - hidden / 2), path).toBeLessThanOrEqual(2);
      }
    });

    test(`the "Opening sign-in" line shows under the top bar, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      await page.goto('/');
      // A stand-in for the line the connector adds to the top of <main>.
      await page.evaluate(() => {
        const line = document.createElement('div');
        line.className = 'siwe-login-waap__waiting';
        line.innerHTML = '<p role="status">Opening sign-in…</p><button type="button">Cancel sign-in</button>';
        document.querySelector('main, [role="main"]')!.prepend(line);
      });
      const cancel = page.getByRole('button', { name: 'Cancel sign-in' });
      await expect(cancel).toBeVisible();
      const place = await page.evaluate(() => {
        const line = document.querySelector('.siwe-login-waap__waiting')!.getBoundingClientRect();
        const bar = document.querySelector('.navbar')!.getBoundingClientRect();
        const b = document.querySelector('.siwe-login-waap__waiting button')!.getBoundingClientRect();
        const hit = document.elementFromPoint(b.x + b.width / 2, b.y + b.height / 2);
        return { top: line.top, barBottom: bar.bottom, hit: hit?.textContent };
      });
      expect(Math.abs(place.top - place.barBottom)).toBeLessThanOrEqual(1);
      expect(place.hit, 'nothing covers Cancel').toBe('Cancel sign-in');
    });

    test(`welcome block: Sign in, wallet, emailed link, Manager sign-in, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      await page.goto('/');
      const cta = page.locator('.hero-cta-wrapper');
      // Once the connector's button is there, "Sign in" acts as a button.
      await expect(cta.getByRole('button', { name: 'Sign in' })).toHaveAttribute('data-ln-signin-ready', '');
      await expect(cta.getByRole('link')).toHaveText(['Email me a sign-in link', 'I already have an account here', 'Manager sign-in']);
      await expect(cta.getByRole('link', { name: 'Manager sign-in' })).toHaveAttribute('href', '/user/login?manager=1');
      for (const name of ['Email me a sign-in link', 'I already have an account here', 'Manager sign-in']) {
        expect((await cta.getByRole('link', { name }).boundingBox())!.height, name).toBeGreaterThanOrEqual(44);
      }
      await expect(cta.getByText(/password/i)).toHaveCount(0);
      await expect(page.locator('.hero-cta-wrapper a[href="/user/register"]')).toHaveCount(0);
      await expect(page.locator('h3', { hasText: /^Welcome to / })).toBeVisible();
      // The sign-in works: no line, no state.
      await expect(area(page, '/')).not.toHaveAttribute('data-ln-signin-state', /.+/);
      await expect(page.locator('[data-ln-signin-failed]')).toHaveText('');

      const clicks = await standIn(page);
      await cta.getByRole('button', { name: 'Sign in' }).click();
      expect(await clicks()).toBe(1);
      // Enter and Space open it too.
      await cta.getByRole('button', { name: 'Sign in' }).focus();
      await page.keyboard.press('Enter');
      await page.keyboard.press('Space');
      expect(await clicks()).toBe(3);
      expect(new URL(page.url()).pathname).toBe('/');
      // The manager link is a plain link.
      await cta.getByRole('link', { name: 'Manager sign-in' }).click();
      await expect(page).toHaveURL(/\/user\/login\?manager=1$/);
      expect(await page.evaluate(() => (window as any).__lnClicks ?? 0)).toBe(0);
    });

    for (const path of ['/user/login', '/user/register']) {
      test(`${path} offers Sign in, wallet, emailed link, Manager sign-in, ${width}px`, async ({ page }) => {
        await page.setViewportSize({ width, height: 900 });
        await page.goto(path);
        const wrap = page.locator('.ln-signin');
        await expect(wrap).toBeVisible();
        await expect(wrap.getByRole('button', { name: 'Sign in' })).toBeVisible();
        const entry = page.locator('.ln-signin-entry');
        await expect(wrap.getByRole('link', { name: 'Hacked or phished? Get help' }), 'not under the button').toHaveCount(0);
        const help = entry.locator('.ln-signin__help').getByRole('link', { name: 'Hacked or phished? Get help' });
        const order = [
          wrap.getByRole('button', { name: 'Sign in' }),
          entry.getByRole('button', { name: 'Use a browser wallet' }),
          entry.getByRole('link', { name: 'Email me a sign-in link' }),
          entry.getByRole('link', { name: 'I already have an account here' }),
          entry.getByRole('link', { name: 'Manager sign-in' }),
          help,
        ];
        // Small, at the foot of the card.
        const size = (l: typeof help) => l.evaluate((a) => parseFloat(getComputedStyle(a).fontSize));
        expect(await size(help)).toBeLessThan(await size(entry.getByRole('link', { name: 'Email me a sign-in link' })));
        // One white card.
        expect(await entry.evaluate((e) => getComputedStyle(e).backgroundColor)).toBe('rgb(255, 255, 255)');
        if (path === '/user/login') {
          // One word: the page is called Sign in, as its button is.
          await expect(page.getByRole('heading', { level: 1 })).toHaveText('Sign in');
          await expect(page).toHaveTitle(/^Sign in/);
          await expect(page.getByText('Log in', { exact: false })).toHaveCount(0);
          // The card is centred on the page.
          const box = (await entry.boundingBox())!;
          expect(Math.abs(box.x + box.width / 2 - width / 2)).toBeLessThan(24);
        }
        let y = -1;
        for (const control of order) {
          await expect(control).toBeVisible();
          const box = (await control.boundingBox())!;
          expect(box.y, 'each choice below the one before').toBeGreaterThan(y);
          y = box.y;
        }
        await expect(entry.getByText(/password/i)).toHaveCount(0);
        if (path === '/user/login') {
          // Members get no password form.
          await expect(page.locator('input[type="password"]')).toHaveCount(0);
          await expect(page.locator('input[name="name_or_mail"], input[name="name"]')).toHaveCount(0);
        }
        else {
          // The sign-up form stays below (it asks for an email and sends a link).
          const mail = page.locator('input[type="email"]').first();
          await expect(mail).toBeVisible();
          const w = (await entry.boundingBox())!;
          expect((await mail.boundingBox())!.y).toBeGreaterThan(w.y + w.height - 1);
        }

        const clicks = await standIn(page);
        await wrap.getByRole('button', { name: 'Sign in' }).click();
        expect(await clicks()).toBe(1);
        expect(new URL(page.url()).pathname).toBe(path);
      });
    }

    test(`Manager sign-in shows the password form and a manager signs in, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      await page.goto('/user/login');
      await page.getByRole('link', { name: 'Manager sign-in' }).click();
      await expect(page).toHaveURL(/\/user\/login\?manager=1$/);
      await expect(page.locator('input[type="password"]')).toBeVisible();
      await expect(page.getByRole('link', { name: 'Manager sign-in' })).toHaveCount(0);
      await expect(page.locator('.ln-signin').getByRole('button', { name: 'Sign in' })).toBeVisible();
      const name = manager();
      await page.locator('#edit-name-or-mail').fill(name);
      await page.locator('#edit-pass').fill(`${name}-password`);
      const submit = page.locator('form#social-user-login-form [type="submit"], form#user-login-form [type="submit"]').first();
      await expect(submit, 'one word, Sign in').toHaveAccessibleName('Sign in');
      await expect(page.getByText('Log in', { exact: false })).toHaveCount(0);
      await submit.click();
      await expect(page.locator('body.user-logged-in')).toHaveCount(1);
    });

    test(`a password posted to the members' log-in page signs nobody in, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      const name = manager();
      // The members' page has no password fields, so a posted password is
      // not read; the same post from the manager view signs in.
      for (const [path, signedIn] of [['/user/login', 0], ['/user/login?manager=1', 1]] as const) {
        await page.context().clearCookies();
        await page.goto(path);
        const buildId = await page.locator('input[name="form_build_id"]').first().getAttribute('value');
        await page.request.post(path, {
          form: { name_or_mail: name, pass: `${name}-password`, form_build_id: buildId ?? '', form_id: 'social_user_login_form', op: 'Sign in' },
        });
        await page.goto('/');
        await expect(page.locator('body.user-logged-in'), path).toHaveCount(signedIn);
      }
    });

    test(`script blocked: the emailed link is offered and focused, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      await page.route(CONNECTOR_SCRIPT, (route) => route.abort());
      for (const path of ['/', '/user/login', '/user/register']) {
        await page.goto(path);
        await expect(page.locator('[data-siwe-login-waap] .siwe-login-waap__button')).toHaveCount(0);
        await expect(area(page, path), path).toHaveAttribute('data-ln-signin-state', 'failed', { timeout: 11_000 });
        await expect(area(page, path).locator('[data-ln-signin-failed]'), path).toHaveText(OFFER);
        const link = area(page, path).getByRole('link', { name: 'Email me a sign-in link' });
        await expect(link, path).toBeVisible();
        await expect(link, path).toBeFocused();
        await expect(page.locator('input[type="password"]'), path).toHaveCount(0);
      }
      // The welcome block's "Sign in" now offers the link again, not the
      // log-in page.
      await page.goto('/');
      await expect(area(page, '/')).toHaveAttribute('data-ln-signin-state', 'failed', { timeout: 11_000 });
      await page.locator('.hero-cta-wrapper').getByRole('link', { name: 'Sign in' }).click();
      expect(new URL(page.url()).pathname).toBe('/');
      await expect(area(page, '/').getByRole('link', { name: 'Email me a sign-in link' })).toBeFocused();
    });

    test(`script never adds its button: the emailed link is offered after ten seconds, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      await page.clock.install();
      await page.route(CONNECTOR_SCRIPT, (route) => route.fulfill({ contentType: 'text/javascript', body: '' }));
      await page.goto('/user/login');
      await page.clock.runFor(9_000);
      await expect(area(page, '/user/login')).not.toHaveAttribute('data-ln-signin-state', /.+/);
      await page.clock.runFor(1_500);
      await expect(area(page, '/user/login')).toHaveAttribute('data-ln-signin-state', 'failed');
      await expect(area(page, '/user/login').locator('[data-ln-signin-failed]')).toHaveText(OFFER);
      await expect(area(page, '/user/login').getByRole('link', { name: 'Email me a sign-in link' })).toBeFocused();
    });

    for (const where of ['form', 'top bar'] as const) {
      test(`sign-in fails after a click on the ${where}: the emailed link is offered, ${width}px`, async ({ page }) => {
        await page.setViewportSize({ width, height: 900 });
        await page.goto('/user/login');
        // A page with no message yet: only Drupal's fallback area.
        await expect(page.locator(`[data-drupal-messages] [data-drupal-message-type="error"]`)).toHaveCount(0);
        await standIn(page, 'fails');
        if (where === 'form') {
          await page.locator('.ln-signin').getByRole('button', { name: 'Sign in' }).click();
        }
        else {
          await page.locator('[data-siwe-login-waap] .siwe-login-waap__button').click();
        }
        await expect(area(page, '/user/login')).toHaveAttribute('data-ln-signin-state', 'failed');
        await expect(area(page, '/user/login').locator('[data-ln-signin-failed]')).toHaveText(OFFER);
        await expect(area(page, '/user/login').getByRole('link', { name: 'Email me a sign-in link' })).toBeFocused();
        expect(new URL(page.url()).pathname).toBe('/user/login');
      });
    }

    test(`sign-in stalls after a click: the emailed link shows after twenty seconds, the sign-in stays open, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      await page.clock.install();
      await page.goto('/');
      await standIn(page, 'stalls');
      const button = page.locator('.hero-cta-wrapper').getByRole('button', { name: 'Sign in' });
      await button.click();
      await page.clock.runFor(19_000);
      await expect(area(page, '/')).not.toHaveAttribute('data-ln-signin-state', /.+/);
      await page.clock.runFor(1_500);
      await expect(area(page, '/')).toHaveAttribute('data-ln-signin-state', 'stalled');
      await expect(area(page, '/').locator('[data-ln-signin-failed]')).toHaveText(OFFER);
      await expect(area(page, '/').getByRole('link', { name: 'Email me a sign-in link' })).toBeVisible();
      await expect(page.locator('[data-siwe-login-waap] .siwe-login-waap__button'), 'the sign-in is left alone').toHaveCount(1);
      await expect(button, 'the focus stays').toBeFocused();
      // An error after the stall still fails it.
      await page.evaluate(() => new (window as any).Drupal.Message().add('x', { type: 'error' }));
      await expect(area(page, '/')).toHaveAttribute('data-ln-signin-state', 'failed');
      await expect(area(page, '/').getByRole('link', { name: 'Email me a sign-in link' })).toBeFocused();
    });

    test(`emailed link off: not offered; a blocked sign-in says to try again, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      emailLink(false);
      try {
        await page.route(CONNECTOR_SCRIPT, (route) => route.abort());
        for (const path of ['/', '/user/login', '/user/register']) {
          await page.goto(path);
          await expect(page.getByRole('link', { name: 'Email me a sign-in link' }), path).toHaveCount(0);
          await expect(area(page, path), path).toHaveAttribute('data-ln-signin-state', 'failed', { timeout: 11_000 });
          await expect(area(page, path).locator('[data-ln-signin-failed]'), path).toHaveText(OFFER_OFF);
          await expect(page.getByRole('link', { name: 'Manager sign-in' }), path).toBeVisible();
          await expect(page.locator('input[type="password"]'), path).toHaveCount(0);
        }
      }
      finally {
        emailLink(true);
      }
    });

    test(`button gone after ready: the emailed link is offered, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      const gone = async () => {
        await expect(page.locator('[data-ln-signin]').first()).toHaveAttribute('data-ln-signin-ready', '');
        // Remove the button and click in one go, before the observer that
        // would mark the controls plain again has run.
        await page.evaluate(() => {
          document.querySelector('[data-siwe-login-waap] .siwe-login-waap__button')!.remove();
          (document.querySelector('[data-ln-signin]') as HTMLElement).click();
        });
      };
      for (const path of ['/', '/user/login', '/user/register']) {
        await page.goto(path);
        await gone();
        expect(new URL(page.url()).pathname, path).toBe(path);
        await expect(area(page, path), path).toHaveAttribute('data-ln-signin-state', 'failed');
        await expect(area(page, path).locator('[data-ln-signin-failed]'), path).toHaveText(OFFER);
        await expect(area(page, path).getByRole('link', { name: 'Email me a sign-in link' }), path).toBeFocused();
      }
    });

    test(`top-bar block removed after ready: the emailed link is offered, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      for (const path of ['/', '/user/login']) {
        await page.goto(path);
        await expect(page.locator('[data-ln-signin]').first()).toHaveAttribute('data-ln-signin-ready', '');
        // The mount goes with its button inside; the click comes in the same
        // tick, before any observer has run.
        await page.evaluate(() => {
          document.querySelector('[data-siwe-login-waap]')!.remove();
          (document.querySelector('[data-ln-signin]') as HTMLElement).click();
        });
        expect(new URL(page.url()).pathname, path).toBe(path);
        await expect(area(page, path), path).toHaveAttribute('data-ln-signin-state', 'failed');
        await expect(area(page, path).getByRole('link', { name: 'Email me a sign-in link' }), path).toBeFocused();
      }
      // Removed with no click: the welcome link goes back to a plain link,
      // and the emailed link is offered.
      await page.goto('/');
      await expect(page.locator('[data-ln-signin]')).toHaveAttribute('data-ln-signin-ready', '');
      await page.evaluate(() => document.querySelector('[data-siwe-login-waap]')!.remove());
      const link = page.locator('.hero-cta-wrapper').getByRole('link', { name: 'Sign in' });
      await expect(link).not.toHaveAttribute('data-ln-signin-ready', '');
      await expect(link).toHaveAttribute('href', '/user/login');
      await expect(area(page, '/')).toHaveAttribute('data-ln-signin-state', 'failed');
      await expect(area(page, '/').locator('[data-ln-signin-failed]')).toHaveText(OFFER);
      await expect(area(page, '/').getByRole('link', { name: 'Email me a sign-in link' })).toBeFocused();
    });

    test(`focus on Sign in moves to the emailed link when the sign-in goes, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      await page.goto('/user/login');
      const button = page.locator('.ln-signin').getByRole('button', { name: 'Sign in' });
      await expect(button).toHaveAttribute('data-ln-signin-ready', '');
      await button.focus();
      await page.evaluate(() => document.querySelector('[data-siwe-login-waap] .siwe-login-waap__button')!.remove());
      await expect(page.locator('.ln-signin')).toBeHidden();
      await expect(area(page, '/user/login').getByRole('link', { name: 'Email me a sign-in link' })).toBeFocused();
      await expect(area(page, '/user/login').locator('[data-ln-signin-failed]')).toHaveText(OFFER);
    });

    // The install turns siwe_login_waap's wallet button on. It stays hidden
    // in the top bar; "Use a browser wallet" under Sign in hands it the click.
    test(`"Use a browser wallet" follows Sign in and works with or without a wallet, ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      for (const path of ['/', '/user/login', '/user/register']) {
        await page.goto(path);
        await expect(page.locator('#siwe-login-button'), `${path}: the top-bar wallet button is hidden`).toBeHidden();
        const wallet = page.getByRole('button', { name: 'Use a browser wallet' });
        await expect(wallet, path).toHaveCount(1);
        await expect(wallet, path).toBeVisible();
        const signIn = page.locator(path === '/' ? '.hero-cta-wrapper' : '.ln-signin').getByRole('button', { name: 'Sign in' });
        const [s, w] = [await signIn.boundingBox(), await wallet.boundingBox()];
        // Under it on the forms; in the welcome block's row, after it.
        expect(w!.y > s!.y || w!.x > s!.x + s!.width, `${path}: after Sign in`).toBe(true);
        expect(w!.height, `${path}: a thumb can hit it`).toBeGreaterThanOrEqual(44);
        // No wallet in this browser: it says so next to the choice.
        await wallet.click();
        await expect(page.locator('[data-ln-wallet-note]:visible'), path).toHaveText(/No browser wallet was found in this browser/);
      }
      // With a wallet, the click reaches siwe_login's own button.
      await page.addInitScript(() => { (window as any).ethereum = { request: async () => [] }; });
      await page.goto('/user/login');
      await page.evaluate(() => {
        (window as any).__lnWallet = 0;
        document.getElementById('siwe-login-button')!.addEventListener('click', (e) => { e.stopImmediatePropagation(); (window as any).__lnWallet++; }, true);
      });
      await page.getByRole('button', { name: 'Use a browser wallet' }).click();
      expect(await page.evaluate(() => (window as any).__lnWallet)).toBe(1);
      await expect(page.locator('[data-ln-wallet-note]')).toHaveText('');
    });

    // siwe_login's wallet button is written by the server, so it is in the
    // page even when the script that handles its click, or the ethers library
    // that script signs with, never loads. Then there is no choice to press,
    // only a plain line that it is unavailable.
    for (const missing of ['handler', 'ethers'] as const) {
      test(`"Use a browser wallet" is not offered when the wallet ${missing} never loads, ${width}px`, async ({ page }) => {
        await page.setViewportSize({ width, height: 900 });
        let blocked = 0;
        if (missing === 'ethers') {
          await page.route(/\/ethers(@[^/]*)?\/.*\.js/, (route) => { blocked++; return route.abort(); });
        }
        else {
          // Scripts are aggregated, so the handler has no file of its own to
          // block: the aggregate is served without its definition instead.
          await page.route(/\/files\/js\/js_.*\.js/, async (route) => {
            const response = await route.fetch();
            const body = await response.text();
            const cut = body.replace(/Drupal\.behaviors\.siweLogin\s*=/g, 'void');
            if (cut !== body) blocked++;
            await route.fulfill({ response, body: cut });
          });
        }
        for (const path of ['/', '/user/login']) {
          await page.goto(path);
          await expect(page.locator('#siwe-login-button'), `${path}: the server wrote the wallet button`).toHaveCount(1);
          await expect(page.getByRole('button', { name: 'Use a browser wallet' }), path).toBeHidden();
          await expect(page.locator('[data-ln-wallet-note]:visible'), path).toHaveText(/not available right now/);
        }
        expect(blocked, `the ${missing} was requested and kept out`).toBeGreaterThan(0);
      });
    }
  }
});
