/**
 * The app's sign-in against a real Drupal site. Needs a throwaway one with localnodes_app_sign_in on, made-up people
 * only: SITE_URL=http://localhost:8088 SITE_USER=alice SITE_PASS=… npx jest real-site
 *
 * The phone's browser sheet is played by plain requests: sign in, open the page the app asked for, press Allow.
 */
import { createHash, randomBytes } from 'node:crypto';
import { request, type IncomingHttpHeaders } from 'node:http';

import { act, screen, userEvent } from '@testing-library/react-native';
import { router } from 'expo-router';
import { renderRouter } from 'expo-router/testing-library';
import * as SecureStore from 'expo-secure-store';

import * as phone from '@/phone';

const { SITE_URL = '', SITE_USER = '', SITE_PASS = '' } = process.env;
/** The app only opens https addresses, so the local site goes by a made-up name here. */
const NAME = 'throwaway.example';
const toSite = (url: string) => url.replace(`https://${NAME}`, SITE_URL);

jest.mock('expo-secure-store', () => {
  const kept = new Map<string, string>();
  return {
    kept,
    getItemAsync: jest.fn(async (key: string) => kept.get(key) ?? null),
    setItemAsync: jest.fn(async (key: string, value: string) => void kept.set(key, value)),
    deleteItemAsync: jest.fn(async (key: string) => void kept.delete(key)),
  };
});
jest.mock('expo-font', () => ({ ...jest.requireActual('expo-font'), useFonts: () => [true, null] }));
jest.mock('@/phone', () => ({ send: jest.fn(), openSheet: jest.fn(), randomness: {} }));

const { kept } = SecureStore as unknown as { kept: Map<string, string> };
const session = () => JSON.parse(kept.get('localnodes.session') ?? 'null') as { refresh: string } | null;

interface Answer {
  ok: boolean;
  status: number;
  headers: IncomingHttpHeaders;
  body: string;
  json: () => Promise<unknown>;
}

/** Plain requests that follow no redirect. The test environment's own fetch is a stand-in without a network. */
function web(url: string, init: { method?: string; headers?: Record<string, string>; body?: string } = {}) {
  return new Promise<Answer>((resolve, reject) => {
    const headers = { ...init.headers, 'Content-Length': String(Buffer.byteLength(init.body ?? '')) };
    const call = request(url, { method: init.method, headers }, (response) => {
      const parts: Buffer[] = [];
      response.on('data', (part: Buffer) => parts.push(part));
      response.on('end', () => {
        const status = response.statusCode ?? 0;
        const body = Buffer.concat(parts).toString();
        const ok = status >= 200 && status < 300;
        resolve({ ok, status, headers: response.headers, body, json: async () => JSON.parse(body) });
      });
    });
    call.on('error', reject);
    call.end(init.body);
  });
}

const FORM = { 'Content-Type': 'application/x-www-form-urlencoded' };

let requests: { url: string; authorization?: string; status: number }[] = [];
let online = true;

/** What a person does in the sheet, and the address it ends on. */
async function browser(url: string, press: 'Allow' | 'Deny' = 'Allow'): Promise<string> {
  const login = await web(`${SITE_URL}/user/login?_format=json`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name: SITE_USER, pass: SITE_PASS }),
  });
  const cookie = login.headers['set-cookie']![0].split(';')[0];
  const page = await web(toSite(url), { headers: { cookie } });
  const form = /<form[^>]*simple-oauth[\s\S]*?<\/form>/.exec(page.body)?.[0];
  if (!form) throw new Error(`No Allow page: ${page.status} ${page.headers.location}`);
  const fields = new URLSearchParams();
  for (const [input] of form.matchAll(/<(?:input|button)[^>]*>/g)) {
    const read = (name: string) => new RegExp(` ${name}="([^"]*)"`).exec(input)?.[1].replace(/&amp;/g, '&');
    if (read('type') === 'hidden') fields.set(read('name') ?? '', read('value') ?? '');
    else if (read('type') === 'submit' && read('value') === press) fields.set(read('name') ?? '', press);
  }
  const answer = await web(toSite(url), { method: 'POST', headers: { ...FORM, cookie }, body: fields.toString() });
  return answer.headers.location ?? '';
}

beforeEach(() => {
  kept.clear();
  requests = [];
  online = true;
  phone.randomness.bytes = (count) => new Uint8Array(randomBytes(count));
  phone.randomness.sha256 = async (text) => createHash('sha256').update(text).digest('base64');
  jest.mocked(phone.openSheet).mockImplementation((url) => browser(url));
  jest.mocked(phone.send).mockImplementation(async (url, init) => {
    if (!online) throw new Error('offline');
    const response = await web(toSite(url), init);
    requests.push({ url, authorization: init.headers.Authorization, status: response.status });
    return response;
  });
});

const launch = () => renderRouter('./src/app', { initialUrl: '/' });

const realTimeout = globalThis.setTimeout;

/** The test router stops the clock. A real site needs real time, so this lets both run side by side. */
async function until<T>(look: () => T): Promise<T> {
  for (let tries = 300; ; tries--) {
    try {
      return look();
    } catch (error) {
      if (tries === 0) throw error;
    }
    await new Promise((resolve) => realTimeout(resolve, 50));
    await act(async () => jest.advanceTimersByTime(50));
  }
}

const text = (words: string | RegExp) => until(() => screen.getByText(words));
const button = (name: string | RegExp) => until(() => screen.getByRole('button', { name }));

async function signIn() {
  await launch();
  const user = userEvent.setup();
  // The list of communities isn't reachable here, so the address is asked for at once.
  await user.type(await screen.findByLabelText('Community address'), NAME);
  await user.press(screen.getByRole('button', { name: 'Open' }));
  await user.press(await screen.findByRole('button', { name: 'Sign in' }));
  return user;
}

(SITE_URL ? describe : describe.skip)('a real site', () => {
  jest.setTimeout(60_000);

  test('signs in, signs up for an event, and signing out ends both tokens there', async () => {
    const user = await signIn();
    await user.press(await text('Garden work day'));
    await user.press(await button('Sign up'));
    expect(await text("You're going.")).toBeOnTheScreen();
    await user.press(screen.getByRole('button', { name: 'Cancel my sign-up' }));
    expect(await button('Sign up')).toBeOnTheScreen();

    const { refresh } = session()!;
    const access = requests.findLast(({ authorization }) => authorization)!.authorization!;
    expect(refresh.length).toBeLessThan(2000);
    await act(async () => router.navigate('/you'));
    await user.press(await button('Sign out'));
    expect(await text('Choose a community')).toBeOnTheScreen();
    await until(() => expect(requests.at(-1)).toMatchObject({ status: 204, authorization: undefined }));
    await until(() => expect([...kept.keys()]).toEqual(['localnodes.last-site']));

    const me = await web(`${SITE_URL}/api/app/v1/me`, { headers: { Authorization: access } });
    expect(me.status).toBe(401);
    const again = await web(`${SITE_URL}/oauth/token`, {
      method: 'POST',
      headers: FORM,
      body: `client_id=localnodes_app&grant_type=refresh_token&refresh_token=${encodeURIComponent(refresh)}`,
    });
    expect([400, 401]).toContain(again.status);
  });

  test('renews once for several requests at the same time, and keeps the new token', async () => {
    await signIn();
    await text('Garden work day');
    const before = session()!.refresh;
    requests = [];
    // A new start has no access token, so its three first requests all need one.
    await act(async () => screen.unmount());
    await launch();
    expect(await text('Garden work day')).toBeOnTheScreen();
    expect(requests.filter(({ url }) => url.endsWith('/oauth/token'))).toHaveLength(1);
    expect(session()!.refresh).not.toBe(before);
  });

  test('goes back to sign-in when the site ended the sign-in', async () => {
    await signIn();
    await text('Garden work day');
    const { refresh } = session()!;
    await web(`${SITE_URL}/api/app/v1/sign-out`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ refreshToken: refresh }),
    });
    await userEvent.setup().press(screen.getByText('Garden work day'));
    expect(await text('Choose a community')).toBeOnTheScreen();
  });

  test('says so when the person does not allow it', async () => {
    jest.mocked(phone.openSheet).mockImplementation((url) => browser(url, 'Deny'));
    await signIn();
    expect(await text(/You didn't allow the app/)).toBeOnTheScreen();
    expect([...kept.keys()]).toEqual(['localnodes.last-site']);
  });
});
