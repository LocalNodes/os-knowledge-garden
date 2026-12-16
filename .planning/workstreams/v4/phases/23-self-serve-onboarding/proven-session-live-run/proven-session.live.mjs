// Proven-session live run (Phase 23 item 4, siwe_login 1.0.0-beta11).
// The wallet is a throwaway key made here; it answers eth_accounts,
// eth_requestAccounts and personal_sign in the browser and talks to no chain.
import { execFileSync } from 'node:child_process';
import { randomBytes } from 'node:crypto';
import pw from '/home/dev/Code/localnodes/fresh3-p23/node_modules/@playwright/test/index.js';
const { test, expect } = pw;
import { generatePrivateKey, privateKeyToAccount } from '/home/dev/Code/localnodes/fresh3-work/tests/e2e-live/node_modules/viem/_esm/accounts/index.js';

const SITE = '/home/dev/Code/localnodes/fresh3-p23';
const ACTION = '/admin/config/safe-accounts/settings';
const drush = (code) => execFileSync('ddev', ['drush', 'php:eval', code], { cwd: SITE, encoding: 'utf8' }).trim();

test('password sign-in, held action, sign, action goes through', async ({ page }, info) => {
  const account = privateKeyToAccount(generatePrivateKey());
  const name = 'proof_live_' + randomBytes(4).toString('hex');
  const pass = randomBytes(18).toString('base64url');
  const input = JSON.stringify({ name, pass, address: account.address });
  const uid = drush(`$i = json_decode(${JSON.stringify(input)}, TRUE);
    $u = \\Drupal\\user\\Entity\\User::create(['name' => $i['name'], 'mail' => $i['name'] . '@example.com', 'pass' => $i['pass'], 'status' => 1, 'roles' => ['administrator']]);
    $u->set('field_ethereum_address', $i['address']); $u->save(); echo $u->id();`);
  info.annotations.push({ type: 'user', description: `${name} uid ${uid} address ${account.address}` });

  const signed = [];
  await page.exposeFunction('__liveWallet', async (method, params) => {
    if (method === 'eth_accounts' || method === 'eth_requestAccounts') return [account.address];
    if (method === 'eth_chainId') return '0x1';
    if (method === 'personal_sign') {
      if (String(params[1]).toLowerCase() !== account.address.toLowerCase()) throw new Error('wrong account');
      const signature = await account.signMessage({ message: { raw: params[0] } });
      signed.push(Buffer.from(String(params[0]).slice(2), 'hex').toString('utf8'));
      return signature;
    }
    throw Object.assign(new Error('unsupported ' + method), { code: 4200 });
  });
  await page.addInitScript(() => {
    window.ethereum = {
      request: ({ method, params }) => window.__liveWallet(method, params ?? []),
      on() {}, removeListener() {},
    };
  });

  const posts = [];
  page.on('response', (r) => { if (r.request().method() === 'POST') posts.push(`${r.status()} ${new URL(r.url()).pathname}`); });

  try {
    // 1. Sign in by password.
    await page.goto('/user/login');
    await page.fill('input[name="name_or_mail"]', name);
    await page.fill('input[name="pass"]', pass);
    await Promise.all([page.waitForNavigation(), page.locator('form#social-user-login-form [type="submit"], form[id^="social-user-login-form"] [type="submit"]').first().click()]);
    expect(await page.evaluate(() => Number(drupalSettings?.user?.uid || 0))).toBe(Number(uid));

    // 2. Press a held action: the panel opens and nothing is posted.
    await page.goto(ACTION);
    const form = page.locator('form[data-ln-signature-proof]');
    await expect(form).toHaveCount(1);
    await page.waitForResponse((r) => r.url().includes('/user/signature-proof/status'), { timeout: 10000 }).catch(() => {});
    const before = posts.length;
    const submit = form.getByRole('button', { name: 'Save configuration' });
    await submit.click();
    const panel = page.locator('[data-ln-proof-panel]');
    await expect(panel).toBeVisible();
    await expect(panel.locator('[data-ln-proof-text]')).toHaveText('Confirm it is you to continue. This costs nothing.');
    expect(posts.slice(before).filter((p) => p.endsWith(ACTION))).toEqual([]);
    await page.screenshot({ path: info.outputPath('2-panel-open.png'), fullPage: true });

    // 3. Sign.
    await panel.locator('[data-ln-proof-continue]').click();
    await expect(panel.locator('[data-ln-proof-text]')).toHaveText('Sign-in confirmed. You can continue.');
    expect(signed.length).toBe(1);
    await page.screenshot({ path: info.outputPath('3-confirmed.png'), fullPage: true });

    // 4. Press the action again: it goes through.
    await Promise.all([page.waitForNavigation(), submit.click()]);
    await expect(page.locator('[data-ln-proof-panel]')).toHaveCount(0);
    const message = await page.locator('.messages, [role="contentinfo"], .alert').allInnerTexts();
    await page.screenshot({ path: info.outputPath('4-saved.png'), fullPage: true });
    info.annotations.push({ type: 'signed message', description: signed[0] });
    info.annotations.push({ type: 'posts', description: posts.join(' | ') });
    info.annotations.push({ type: 'after', description: message.join(' / ').replace(/\s+/g, ' ') });
    expect(posts.filter((p) => p.endsWith(ACTION)).length).toBe(1);
    expect(posts.some((p) => p.startsWith('403') && p.endsWith(ACTION))).toBe(false);
    expect(message.join(' ')).toContain('saved');
  }
  finally {
    drush(`\\Drupal\\user\\Entity\\User::load(${Number(uid)})?->delete();`);
  }
});
