import { act, screen, userEvent, waitFor } from '@testing-library/react-native';
import { router } from 'expo-router';
import { renderRouter } from 'expo-router/testing-library';
import * as SecureStore from 'expo-secure-store';

import { connect, forget, restore } from '@/connect';
import { Keeper } from '@/oauth';
import * as phone from '@/phone';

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
jest.mock('@/phone', () => ({ send: jest.fn(), openSheet: jest.fn(), randomness: {}, newId: () => 'new' }));

const { kept } = SecureStore as unknown as { kept: Map<string, string> };
const SITE = 'garden.example';
const SESSION = 'localnodes.session';
const save = (refresh = 'refresh-0') => kept.set(SESSION, JSON.stringify({ kind: 'site', site: SITE, refresh }));

/** A stand-in for the site: which tokens it takes, and what it was asked. */
let site: { access: string; refresh: string; issued: number; online: boolean; tokenStatus: number };
let asked: { path: string; authorization?: string; body: string }[];
const count = (path: string) => asked.filter((one) => one.path === path).length;

beforeEach(() => {
  jest.mocked(phone.send).mockClear();
  kept.clear();
  asked = [];
  site = { access: 'access-0', refresh: 'refresh-0', issued: 0, online: true, tokenStatus: 200 };
  let made = 0;
  phone.randomness.bytes = (size) => new Uint8Array(size).fill(++made);
  phone.randomness.sha256 = async (text) => `hash/of+${text}==`;
  jest.mocked(phone.openSheet).mockReset();
  jest.mocked(phone.send).mockImplementation(async (url, { headers, body = '' }) => {
    if (!site.online) throw new Error('no network');
    const path = url.replace(`https://${SITE}`, '');
    if (path === 'https://localnodes.xyz/communities.json')
      return { ok: true, status: 200, json: async () => ({ communities: [] }) };
    asked.push({ path, authorization: headers.Authorization, body });
    const answer = (status: number, data: unknown = {}) => ({ ok: status < 300, status, json: async () => data });
    if (path === '/api/app/v1/sign-out') return answer(body === '{}' ? 400 : 204);
    if (path === '/oauth/token') {
      if (site.tokenStatus !== 200) return answer(site.tokenStatus);
      const fields = new URLSearchParams(body);
      if (fields.get('grant_type') === 'refresh_token' && fields.get('refresh_token') !== site.refresh)
        return answer(400);
      site.issued++;
      site.access = `access-${site.issued}`;
      site.refresh = `refresh-${site.issued}`;
      return answer(200, { access_token: site.access, refresh_token: site.refresh, expires_in: 900 });
    }
    if (headers.Authorization !== `Bearer ${site.access}`) return answer(401);
    return answer(
      200,
      path === '/api/app/v1/me' ? { id: '1', name: 'Alice' } : path.endsWith('/feed') ? { items: [], next: null } : [],
    );
  });
});

const open = async (path = '/') => {
  await renderRouter('./src/app', { initialUrl: path });
  return userEvent.setup();
};
const signIn = async () => {
  const user = await open();
  await user.press(await screen.findByRole('button', { name: 'Enter an address instead' }));
  const field = screen.getByLabelText('Community address');
  await user.type(field, SITE);
  await user.press(screen.getByRole('button', { name: 'Open' }));
  await user.press(await screen.findByRole('button', { name: 'Sign in' }));
  return user;
};
/** The address the site sends an allowed sign-in back to. */
const allowed = (url: string) =>
  `localnodes://sign-in?code=the-code&state=${new URLSearchParams(url.split('?')[1]).get('state')}`;
const home = () => screen.findByText('Latest');
const signOut = async (user: ReturnType<typeof userEvent.setup>) => {
  await act(async () => router.navigate('/you'));
  await user.press(await screen.findByRole('button', { name: 'Sign out' }));
};
const signedOut = () => screen.findByText('Choose a community');

test('signs in through the site, keeps only the refresh token, and knows the community next time', async () => {
  jest.mocked(phone.openSheet).mockImplementation(async (url) => allowed(url));
  const user = await signIn();
  expect(await home()).toBeOnTheScreen();

  const query = new URLSearchParams(jest.mocked(phone.openSheet).mock.calls[0][0].split('?')[1]);
  expect(query.get('redirect_uri')).toBe('localnodes://sign-in');
  expect(query.get('code_challenge_method')).toBe('S256');
  const sent = new URLSearchParams(asked.find(({ path }) => path === '/oauth/token')!.body);
  expect(sent.get('code')).toBe('the-code');
  expect(query.get('code_challenge')).toBe(`hash_of-${sent.get('code_verifier')}`);
  expect([...kept]).toEqual([
    ['localnodes.last-site', SITE],
    [SESSION, JSON.stringify({ kind: 'site', site: SITE, refresh: 'refresh-1' })],
  ]);

  await signOut(user);
  await signedOut();
  expect(await screen.findByText(SITE)).toBeOnTheScreen();
});

test('goes on when the answer comes as a link after the sheet was closed, once', async () => {
  let link = '';
  jest.mocked(phone.openSheet).mockImplementation(async (url) => {
    link = allowed(url);
    return null;
  });
  const user = await signIn();
  expect(await screen.findByText(/If you just joined, press Continue on the website/)).toBeOnTheScreen();
  await act(async () => router.navigate(link.replace('localnodes://', '/') as '/sign-in'));
  expect(await home()).toBeOnTheScreen();
  expect(count('/oauth/token')).toBe(1);

  await signOut(user);
  await signedOut();
  await act(async () => router.navigate(link.replace('localnodes://', '/') as '/sign-in'));
  expect(await screen.findByText(/took too long or was already used/)).toBeOnTheScreen();
});

test('ignores a link this phone did not ask for', async () => {
  await open('/sign-in?code=stranger&state=stranger');
  expect(await screen.findByText(/took too long or was already used/)).toBeOnTheScreen();
  expect(asked).toEqual([]);
});

test('refuses an answer whose state is not its own, and still takes the right one', async () => {
  let right = '';
  jest.mocked(phone.openSheet).mockImplementation(async (url) => {
    right = allowed(url);
    return 'localnodes://sign-in?code=x&state=wrong';
  });
  await signIn();
  expect(await screen.findByText(/took too long or was already used/)).toBeOnTheScreen();
  expect(count('/oauth/token')).toBe(0);
  await act(async () => router.navigate(right.replace('localnodes://', '/') as '/sign-in'));
  expect(await home()).toBeOnTheScreen();
});

test('renews an ended token once for all requests, and saves the new one', async () => {
  const { api } = connect({ kind: 'site', site: SITE, refresh: 'refresh-0' });
  await Promise.all([api.me(), api.myGroups(), api.myEvents()]);
  expect(count('/oauth/token')).toBe(1);

  site.access = 'ended early';
  await Promise.all([api.me(), api.myGroups(), api.myEvents()]);
  expect(count('/oauth/token')).toBe(2);
  expect(JSON.parse(kept.get(SESSION)!).refresh).toBe('refresh-2');
});

test.each([
  ['join', 'PUT', undefined],
  ['leave', 'DELETE', undefined],
  ['create', 'POST', '{"id":"the-same-id"}'],
])(
  'the site ends the token around a %s: the call is sent again, unchanged, with a new one',
  async (_, method, body) => {
    const until = Date.now() + 900_000;
    const first = { access: 'ended-early', refresh: 'refresh-0', until };
    const keeper = new Keeper(SITE, 'refresh-0', phone.send, async () => undefined, first);
    const url = `https://${SITE}/api/app/v1/groups`;
    const answers = await Promise.all([
      keeper.send(url, { method, headers: {}, body }),
      keeper.send(url, { method: 'GET', headers: {} }),
    ]);
    expect(answers.map(({ status }) => status)).toEqual([200, 200]);
    expect(count('/oauth/token')).toBe(1);
    const sent = jest
      .mocked(phone.send)
      .mock.calls.filter(([, init]) => init.method === method && init.body === body && !init.headers['Content-Type']);
    expect(sent.map(([, init]) => init.headers.Authorization)).toEqual(['Bearer ended-early', 'Bearer access-1']);
  },
);

test('a renewal that is running when someone signs out is finished first, and its new token is the one to end', async () => {
  const connection = connect({ kind: 'site', site: SITE, refresh: 'refresh-0' });
  const me = connection.api.me();
  const { now, last } = connection.close()!;
  expect(now).toEqual({ site: SITE, refresh: 'refresh-0' });
  expect(await last).toEqual({ site: SITE, refresh: 'refresh-1' });
  await me;
  await expect(connection.api.me()).rejects.toMatchObject({ kind: 'signed-out' });
});

test('the phone forgets at once when someone signs out, also while the site still has to answer', async () => {
  save();
  const real = jest.mocked(phone.send).getMockImplementation()!;
  let answer = () => {};
  const waits = new Promise<void>((done) => (answer = done));
  jest.mocked(phone.send).mockImplementation(async (url, init) => {
    if (url.endsWith('/oauth/token')) await waits;
    return real(url, init);
  });
  const connection = (await restore())!;
  const me = connection.api.me().catch(() => undefined);
  const leaving = forget(connection);
  await waitFor(() => expect(kept.has(SESSION)).toBe(false));
  // What the next start would find if the app were closed now.
  expect(await restore()).toBeNull();
  answer();
  await Promise.all([me, leaving]);
  expect(kept.size).toBe(0);
  expect(asked.at(-1)!.body).toBe(JSON.stringify({ refreshToken: 'refresh-1' }));
});

test('stays signed in when the site has trouble, and signs out when it refuses', async () => {
  save();
  site.tokenStatus = 503;
  const user = await open();
  const again = await screen.findByRole('button', { name: 'Load again' });
  expect(kept.has(SESSION)).toBe(true);

  site.tokenStatus = 400;
  await user.press(again);
  expect(await signedOut()).toBeOnTheScreen();
  expect(kept.has(SESSION)).toBe(false);
});

test('signing out offline is finished on the site at the next start', async () => {
  save();
  const user = await open();
  await home();
  site.online = false;
  await signOut(user);
  await signedOut();
  expect([...kept.keys()]).toEqual(['localnodes.ended.0']);

  await act(async () => screen.unmount());
  site.online = true;
  asked = [];
  await open();
  await signedOut();
  expect(asked).toEqual([
    { path: '/api/app/v1/sign-out', authorization: undefined, body: JSON.stringify({ refreshToken: 'refresh-1' }) },
  ]);
  expect(kept.size).toBe(0);
});

test('stays signed out when the phone refuses to delete the session', async () => {
  save();
  const user = await open();
  await home();
  site.online = false;
  const remove = jest.mocked(SecureStore.deleteItemAsync);
  const real = remove.getMockImplementation()!;
  remove.mockRejectedValue(new Error('keychain'));
  await signOut(user);
  await signedOut();
  expect(kept.has(SESSION)).toBe(true);
  await act(async () => screen.unmount());
  await open();
  expect(await signedOut()).toBeOnTheScreen();
  remove.mockImplementation(real);
});
