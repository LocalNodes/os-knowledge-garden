import { act, render, screen, userEvent, waitFor } from '@testing-library/react-native';
import { router } from 'expo-router';
import { renderRouter } from 'expo-router/testing-library';
import * as SecureStore from 'expo-secure-store';
import { Text } from 'react-native';

import { SafeAreaProvider } from 'react-native-safe-area-context';

import { finishSignIn, forget, joinAs, signInTo, StaleSignIn, Superseded, visit, type Connection } from '@/connect';
import * as phone from '@/phone';
import { SessionProvider } from '@/session';
import type { PageProps } from '@/wallet/page';
import { NewHere, signInText } from '@/wallet/sign-in';
import { useWallet, WalletProvider, type Wallet } from '@/wallet/wallet';

jest.mock('expo-secure-store', () => {
  const kept = new Map<string, string>();
  return {
    kept,
    getItemAsync: jest.fn(async (key: string) => kept.get(key) ?? null),
    setItemAsync: jest.fn(async (key: string, value: string) => void kept.set(key, value)),
    deleteItemAsync: jest.fn(async (key: string) => void kept.delete(key)),
  };
});
const mockOurs = { sites: [] as string[] };
jest.mock('@/site-address', () => ({
  ...jest.requireActual('@/site-address'),
  isOurs: (site: string) => mockOurs.sites.includes(site),
}));
jest.mock('expo-font', () => ({ ...jest.requireActual('expo-font'), useFonts: () => [true, null] }));
jest.mock('@/phone', () => {
  let made = 0;
  return { send: jest.fn(), openSheet: jest.fn(), randomness: {}, newId: () => `ask-${++made}` };
});

interface Told {
  messageType: string;
  id: string;
  method: string;
  params: string[];
  data?: string;
}
/** A stand-in for WaaP's page. Who is signed in there outlives the page. */
const mockWallet = {
  props: null as PageProps | null,
  told: [] as Told[],
  account: null as string | null,
  signs: true,
  tells: true,
  email: 'alice@example.com' as unknown,
};
jest.mock('react-native-webview', () => {
  const { useEffect, useImperativeHandle } = jest.requireActual<typeof import('react')>('react');
  return {
    WebView: (props: PageProps) => {
      const script = props.injectedJavaScript;
      useEffect(
        () => () => {
          // Another page may have taken its place already.
          if (mockWallet.props?.injectedJavaScript === script) mockWallet.props = null;
        },
        [script],
      );
      mockWallet.props = props;
      useImperativeHandle(props.ref, () => ({
        injectJavaScript: (script: string) => {
          const told = JSON.parse(/tell\((\{.*\})\); true;$/.exec(script)![1]) as Told;
          const key = JSON.parse(/key = ("[^"]+")/.exec(props.injectedJavaScript)![1]) as string;
          const say = (message: object) =>
            setTimeout(
              () =>
                mockWallet.props?.onMessage({
                  nativeEvent: { data: JSON.stringify({ key, message }) },
                }),
              0,
            );
          if (told.data === 'ready') return void say({ messageType: 'notification', data: 'ready' });
          if (told.method === 'set_custom_config') return;
          mockWallet.told.push(told);
          if (told.method === 'logout') mockWallet.account = null;
          if (told.method === 'logout') mockWallet.tells = true;
          if (told.method === 'login') mockWallet.account = mockAccount;
          // As WaaP does: a sign-in text has to name the site that asks.
          const named =
            told.method === 'personal_sign' && Buffer.from(told.params[0].slice(2), 'hex').toString().split(' ')[0];
          const data = {
            logout: true,
            silk_requestEmail: mockWallet.email,
            login: { isComplete: true },
            eth_accounts: !mockWallet.tells ? { error: 'No' } : mockWallet.account ? [mockWallet.account] : [],
            personal_sign:
              named && named !== new URL(props.source.uri).hostname
                ? { error: { code: -32602 } }
                : mockWallet.signs
                  ? mockSigned
                  : { error: { code: 4001 } },
          }[told.method];
          // Nothing to say yet.
          if (data !== undefined) say({ messageType: 'response', id: told.id, data });
        },
      }));
      return null;
    },
  };
});

const { kept } = SecureStore as unknown as { kept: Map<string, string> };
const SITE = 'garden.example';
const mockAccount = '0xAbCdEf0123456789aBcDeF0123456789abcdef01';
const mockSigned = `0x${'1b'.repeat(65)}`;
const GIVEN = {
  nonce: 'abcdef0123456789',
  address: mockAccount,
  chainId: 11155111,
  issuedAt: '2027-01-01T22:00:00Z',
  expirationTime: '2027-01-01T22:10:00Z',
};
const asked = () => mockWallet.told.map(({ method }) => method);

let calls: { path: string; body: string }[];
let answers: Record<string, [number, unknown]>;
beforeEach(() => {
  kept.clear();
  mockOurs.sites = [SITE, 'orchard.example'];
  calls = [];
  Object.assign(mockWallet, {
    props: null,
    told: [],
    account: `0x${'7'.repeat(40)}`,
    signs: true,
    tells: true,
    email: 'alice@example.com',
  });
  let made = 0;
  phone.randomness.bytes = (size) => new Uint8Array(size).fill(++made);
  phone.randomness.sha256 = async (text) => `hash/of+${text}==`;
  jest.mocked(phone.openSheet).mockReset().mockResolvedValue(null);
  answers = {
    'GET https://localnodes.xyz/communities.json': [200, { communities: [] }],
    'GET /api/app/v1/sign-in': [200, { wallet: true, name: 'Garden' }],
    'POST /api/app/v1/sign-in/start': [200, GIVEN],
    'POST /api/app/v1/sign-in': [200, { code: 'the-code' }],
    'POST /api/app/v1/sign-out': [400, {}],
    'POST /oauth/token': [200, { access_token: 'a', refresh_token: 'r', expires_in: 900 }],
    'GET /api/app/v1/me': [200, { id: '1', name: 'Alice' }],
    'GET /api/app/v1/feed': [200, { items: [], next: null }],
  };
  jest.mocked(phone.send).mockImplementation(async (url, { method, body = '' }) => {
    const path = url.replace(`https://${SITE}`, '');
    calls.push({ path, body });
    const [status, data] = answers[`${method} ${path}`] ?? [200, []];
    return { ok: status < 300, status, json: async () => data };
  });
});

const loads = async () => {
  await waitFor(() => expect(mockWallet.props).not.toBeNull());
  await act(async () => mockWallet.props?.onLoadEnd());
};
async function signIn(button = 'Sign in') {
  await renderRouter('./src/app', { initialUrl: '/' });
  const user = userEvent.setup();
  await user.press(await screen.findByRole('button', { name: 'Enter an address instead' }));
  const field = screen.getByLabelText('Community address');
  await user.type(field, SITE);
  await user.press(screen.getByRole('button', { name: 'Open' }));
  await user.press(await screen.findByRole('button', { name: button }));
  return user;
}

test('signs in inside the app, with a text the app wrote, and never opens the browser', async () => {
  const user = await signIn();
  await loads();
  expect(await screen.findByText('Latest')).toBeOnTheScreen();
  expect(phone.openSheet).not.toHaveBeenCalled();
  // Whoever was still signed in on WaaP's page is signed out first.
  expect(asked()).toEqual(['logout', 'eth_accounts', 'login', 'eth_accounts', 'personal_sign']);

  const text = Buffer.from(mockWallet.told.at(-1)!.params[0].slice(2), 'hex').toString();
  expect(text).toBe(
    `${SITE} wants you to sign in with your Ethereum account:
${mockAccount}

Sign in to the LocalNodes app. It can show your groups and act for you there. Votes and payments always ask your wallet again.

URI: https://${SITE}
Version: 1
Chain ID: 11155111
Nonce: abcdef0123456789
Issued At: 2027-01-01T22:00:00Z
Expiration Time: 2027-01-01T22:10:00Z`,
  );
  const sent = (path: string) => calls.filter((one) => one.path === path).at(-1)!.body;
  expect(JSON.parse(sent('/api/app/v1/sign-in'))).toEqual({ message: text, signature: mockSigned });
  const swapped = new URLSearchParams(sent('/oauth/token'));
  expect(swapped.get('code')).toBe('the-code');
  // The code is tied to this phone.
  expect(JSON.parse(sent('/api/app/v1/sign-in/start'))).toEqual({
    address: mockAccount.toLowerCase(),
    challenge: `hash_of-${swapped.get('code_verifier')}`,
  });
  expect(JSON.parse(kept.get('localnodes.session')!)).toEqual({
    kind: 'site',
    site: SITE,
    refresh: 'r',
    account: mockAccount.toLowerCase(),
  });
  // The wallet stays open for a vote, and goes when they sign out.
  expect(mockWallet.props).not.toBeNull();
  await act(async () => router.navigate('/you'));
  await user.press(await screen.findByRole('button', { name: 'Sign out' }));
  await screen.findByText('Choose a community');
  expect(mockWallet.props).toBeNull();
});

test("uses the site's own page where it takes no wallet, asks for more, or the person has another one", async () => {
  answers['GET /api/app/v1/sign-in'] = [404, {}];
  const user = await signIn();
  await waitFor(() => expect(phone.openSheet).toHaveBeenCalledTimes(1));
  expect(mockWallet.props).toBeNull();

  answers['GET /api/app/v1/sign-in'] = [200, { wallet: true }];
  await user.press(await screen.findByRole('button', { name: 'Continue on the website' }));
  await waitFor(() => expect(phone.openSheet).toHaveBeenCalledTimes(2));
  expect(mockWallet.props).toBeNull();

  answers['POST /api/app/v1/sign-in'] = [409, { error: 'refused', reason: 'email-needed' }];
  await user.press(await screen.findByRole('button', { name: 'Sign in' }));
  await loads();
  await waitFor(() => expect(phone.openSheet).toHaveBeenCalledTimes(3));
  expect(kept.has('localnodes.session')).toBe(false);
});

test('asks someone new before it makes them a member', async () => {
  answers['POST /api/app/v1/sign-in'] = [409, { error: 'refused', reason: 'new', ticket: 'the-ticket' }];
  answers['POST /api/app/v1/sign-in/join'] = [200, { code: 'joined' }];
  const user = await signIn();
  await loads();
  expect(await screen.findByText('Join Garden?')).toBeOnTheScreen();
  const joined = () => calls.filter(({ path }) => path.endsWith('/join'));

  // The wrong email: everything starts over, and nobody was made a member.
  mockWallet.told = [];
  await user.press(screen.getByRole('button', { name: 'Use another email' }));
  await waitFor(() => expect(asked()).toContain('personal_sign'));
  expect(asked()).toContain('logout');
  expect(joined()).toEqual([]);

  await user.press(await screen.findByRole('button', { name: 'Join Garden' }));
  expect(await screen.findByText('Latest')).toBeOnTheScreen();
  expect(joined().map(({ body }) => JSON.parse(body))).toEqual([{ ticket: 'the-ticket' }]);
  expect(new URLSearchParams(calls.find(({ path }) => path === '/oauth/token')!.body).get('code')).toBe('joined');
});

test('says why it did not work, and keeps nothing', async () => {
  mockWallet.signs = false;
  const user = await signIn();
  await loads();
  expect(await screen.findByText(/Your wallet didn't approve it/)).toBeOnTheScreen();
  mockWallet.signs = true;
  answers['POST /api/app/v1/sign-in'] = [409, { error: 'refused', reason: 'waiting' }];
  await user.press(screen.getByRole('button', { name: 'Sign in' }));
  expect(await screen.findByText(/An organizer has to let you in first/)).toBeOnTheScreen();
  expect(kept.has('localnodes.session')).toBe(false);
  expect(phone.openSheet).not.toHaveBeenCalled();
});

test('signs nothing a site made up', () => {
  const text = (change: object) => () => signInText(SITE, mockAccount.toLowerCase(), { ...GIVEN, ...change });
  expect(text({})).not.toThrow();
  for (const change of [
    { nonce: 'abcdef01\nURI: https://bank.example' },
    { nonce: undefined },
    { address: `0x${'9'.repeat(40)}` },
    { chainId: '1' },
    { chainId: -1 },
    { expirationTime: '2099-01-01T00:00:00Z' },
    { expirationTime: '2026-12-31T00:00:00Z' },
    { issuedAt: '2027-13-41T22:00:00Z' },
    { issuedAt: 'now\nResources:' },
    { expirationTime: null },
  ])
    expect(text(change)).toThrow();
});

test('an open wallet is only used when it is the one that signed in', async () => {
  let wallet: ReturnType<typeof useWallet>;
  const Probe = () => ((wallet = useWallet()), (<Text>here</Text>));
  await render(
    <SafeAreaProvider
      initialMetrics={{
        frame: { x: 0, y: 0, width: 390, height: 844 },
        insets: { top: 0, left: 0, right: 0, bottom: 0 },
      }}>
      <SessionProvider>
        <WalletProvider>
          <Probe />
        </WalletProvider>
      </SessionProvider>
    </SafeAreaProvider>,
  );
  const as = async (account?: string | null) => {
    mockWallet.told = [];
    let opened: string | null = null;
    await act(async () => {
      void wallet(
        SITE,
        () => true,
        ({ signIn }: Wallet) => signIn('To vote', account),
      ).then((said) => (opened = said));
    });
    if (mockWallet.props) await act(async () => mockWallet.props?.onLoadEnd());
    await waitFor(() => expect(opened).toBe(mockAccount.toLowerCase()));
    return asked();
  };
  const over = ['logout', 'eth_accounts', 'login', 'eth_accounts'];
  // Theirs, still open from before the app was closed.
  mockWallet.account = mockAccount;
  expect(await as(mockAccount.toLowerCase())).toEqual(['eth_accounts']);
  // Someone else's.
  mockWallet.account = `0x${'7'.repeat(40)}`;
  expect(await as(mockAccount.toLowerCase())).toEqual(['eth_accounts', ...over]);
  expect(await as(undefined)).toEqual(['eth_accounts']);
  expect(await as(null)).toEqual(over);
  // A wallet that forgot them and won't say so.
  mockWallet.tells = false;
  expect(await as(mockAccount.toLowerCase())).toEqual(['eth_accounts', ...over]);
});

test('offers joining only for the answer that means it, and says when that is all that worked', async () => {
  answers['POST /api/app/v1/sign-in'] = [403, { error: 'refused', reason: 'new', ticket: 'the-ticket' }];
  const user = await signIn();
  await loads();
  expect(await screen.findByText(/We couldn't sign you in/)).toBeOnTheScreen();

  answers['POST /api/app/v1/sign-in'] = [409, { error: 'refused', reason: 'new', ticket: 'the-ticket' }];
  answers['POST /api/app/v1/sign-in/join'] = [200, { code: 'joined' }];
  answers['POST /oauth/token'] = [500, {}];
  await user.press(screen.getByRole('button', { name: 'Sign in' }));
  await user.press(await screen.findByRole('button', { name: 'Join Garden' }));
  expect(await screen.findByText(/You've joined, but signing in didn't finish/)).toBeOnTheScreen();
});

describe('only the newest sign-in counts', () => {
  const wallet: Wallet = {
    signIn: async () => mockAccount.toLowerCase(),
    ask: async () => mockSigned,
    signOut: () => undefined,
  };
  const lend = (work: (wallet: Wallet) => Promise<void>) => work(wallet);
  const ended = () => calls.filter(({ path, body }) => path.endsWith('/sign-out') && body.includes('refreshToken'));
  /** Holds back one answer of the site until it is let go. */
  const hold = (path: string) => {
    const answer = jest.mocked(phone.send).getMockImplementation()!;
    let letGo = () => {};
    const held = new Promise<void>((done) => (letGo = done));
    let reached = () => {};
    const asked = new Promise<void>((done) => (reached = done));
    jest.mocked(phone.send).mockImplementation(async (url, init) => {
      if (url.endsWith(path)) {
        reached();
        await held;
      }
      return answer(url, init);
    });
    return { letGo, asked };
  };

  test.each(['/oauth/token', '/api/app/v1/sign-in/start'])(
    'a late answer from %s neither replaces a newer session nor undoes signing out',
    async (path) => {
      const late = hold(path);
      const taken: Connection[] = [];
      const take = (connection: Connection) => void taken.push(connection);
      const first = signInTo(SITE, lend, take);
      const fails = expect(first).rejects.toBeInstanceOf(Superseded);
      await late.asked;

      await signInTo('maple-street.example', null, take);
      expect(taken).toHaveLength(1);
      await forget(taken[0]);
      late.letGo();
      await fails;
      expect(taken).toHaveLength(1);
      expect(kept.has('localnodes.session')).toBe(false);
      // What the site gave out meanwhile is ended there.
      if (path === '/oauth/token') expect(ended().map(({ body }) => JSON.parse(body))).toEqual([{ refreshToken: 'r' }]);
    },
  );

  test("an older sign-in on the site's page ends with a newer one, and with signing out", async () => {
    answers['POST /api/app/v1/sign-out'] = [400, {}];
    const taken: Connection[] = [];
    const take = (connection: Connection) => void taken.push(connection);
    const back = () => `localnodes://sign-in?code=old&state=${state}`;
    let state: string | null = null;
    jest.mocked(phone.openSheet).mockImplementation(async (url) => {
      state = new URL(url).searchParams.get('state');
      return null;
    });
    expect(await signInTo(SITE, null, take)).toBe(false);
    expect(await signInTo(SITE, lend, take)).toBe(true);
    await expect(finishSignIn(back(), take)).rejects.toBeInstanceOf(StaleSignIn);
    await forget(taken[0]);
    await expect(finishSignIn(back(), take)).rejects.toBeInstanceOf(StaleSignIn);
    expect(taken).toHaveLength(1);
    expect(kept.has('localnodes.session')).toBe(false);
  });
});

test('a wallet left open for one community is gone before another is opened', async () => {
  mockWallet.signs = false;
  const user = await signIn();
  await loads();
  expect(await screen.findByText(/Your wallet didn't approve it/)).toBeOnTheScreen();
  const first = mockWallet.props!;
  expect(first.source.uri).toBe(`https://${SITE}/app-wallet`);

  await act(async () => router.back());
  const field = await screen.findByLabelText('Community address');
  await user.clear(field);
  await user.type(field, 'orchard.example');
  answers['GET https://orchard.example/api/app/v1/sign-in'] = [200, { wallet: true }];
  answers['GET https://orchard.example/api/app/v1/community'] = [404, {}];
  answers['POST https://orchard.example/api/app/v1/sign-out'] = [400, {}];
  mockWallet.told = [];
  await user.press(screen.getByRole('button', { name: 'Open' }));
  await user.press(await screen.findByRole('button', { name: 'Sign in' }));
  await waitFor(() => expect(mockWallet.props?.source.uri).toBe('https://orchard.example/app-wallet'));
  expect(mockWallet.props!.injectedJavaScript).not.toBe(first.injectedJavaScript);
  // What the first one still says or reports changes nothing.
  await act(async () => first.onContentProcessDidTerminate());
  expect(mockWallet.props).not.toBeNull();
  expect(mockWallet.told).toEqual([]);
});

test("a wallet left open goes when someone signs in on a site's own page", async () => {
  mockWallet.signs = false;
  const user = await signIn();
  await loads();
  await screen.findByText(/Your wallet didn't approve it/);
  expect(mockWallet.props).not.toBeNull();
  jest
    .mocked(phone.openSheet)
    .mockImplementation(async (url) => `localnodes://sign-in?code=c&state=${new URL(url).searchParams.get('state')}`);
  await user.press(screen.getByRole('button', { name: /^Sign in on the website/ }));
  expect(await screen.findByText('Latest')).toBeOnTheScreen();
  expect(mockWallet.props).toBeNull();
});

test('only a community that LocalNodes runs may hold the wallet, whatever the site says', async () => {
  mockOurs.sites = [];
  await signIn();
  await waitFor(() => expect(phone.openSheet).toHaveBeenCalledTimes(1));
  expect(mockWallet.props).toBeNull();
  expect(calls.some(({ path }) => path === '/api/app/v1/sign-in')).toBe(false);
});

describe('a question about joining', () => {
  beforeEach(() => {
    answers['POST /api/app/v1/sign-in'] = [409, { error: 'refused', reason: 'new', ticket: 'the-ticket' }];
    answers['GET https://orchard.example/api/app/v1/community'] = [200, { visitors: true }];
    for (const path of ['find/events', 'feed'])
      answers[`GET https://orchard.example/api/app/v1/${path}`] = [200, { items: [], next: null }];
  });
  const joined = () => calls.filter(({ path }) => path.endsWith('/join'));

  test('is gone once the person opens another community', async () => {
    await signIn();
    await loads();
    expect(await screen.findByText('Join Garden?')).toBeOnTheScreen();
    await act(async () => router.push('/communities'));
    const user = userEvent.setup();
    const fields = await screen.findAllByLabelText('Community address').catch(() => []);
    if (fields.length === 0) await user.press(screen.getByRole('button', { name: 'Enter an address instead' }));
    const field = screen.getByLabelText('Community address');
    await user.clear(field);
    await user.type(field, 'orchard.example');
    await user.press(screen.getByRole('button', { name: 'Open' }));
    await waitFor(() => expect(JSON.parse(kept.get('localnodes.session')!).kind).toBe('visit'));
    expect(await screen.findByText('Latest')).toBeOnTheScreen();
    await act(async () => router.navigate('/sign-in'));
    expect(await screen.findByText('Sign in to orchard.example')).toBeOnTheScreen();
    expect(screen.queryByText('Join Garden?')).toBeNull();
    expect(joined()).toEqual([]);
  });

  test('is refused once something newer came, and can be tried again when only the connection failed', async () => {
    const wallet = { signIn: async () => mockAccount, signOut: () => {}, ask: async () => mockSigned };
    const take = jest.fn();
    const ask = () => signInTo(SITE, (work) => work(wallet), take).catch((error: unknown) => error as NewHere);
    const old = (await ask()) as NewHere;
    expect(old).toBeInstanceOf(NewHere);
    await visit('orchard.example', take);
    await expect(joinAs(old, take)).rejects.toThrow(Superseded);
    expect(joined()).toEqual([]);
    expect(take).toHaveBeenCalledTimes(1);

    const asked = (await ask()) as NewHere;
    answers['POST /api/app/v1/sign-in/join'] = [500, {}];
    await expect(joinAs(asked, take)).rejects.toThrow();
    answers['POST /api/app/v1/sign-in/join'] = [200, { code: 'joined' }];
    await joinAs(asked, take);
    expect(take).toHaveBeenCalledTimes(2);
  });
});

describe('the email address', () => {
  const given = () => calls.filter(({ path }) => path.endsWith('/email')).map(({ body }) => JSON.parse(body) as object);
  const signsIn = async () => {
    answers['POST /api/app/v1/sign-in'] = [200, { code: 'the-code', emailTicket: 'mail-ticket' }];
    await signIn();
    await loads();
    expect(await screen.findByText('Latest')).toBeOnTheScreen();
    await waitFor(() => expect(asked()).toContain('silk_requestEmail'));
  };

  test.each([
    ['is taken over from the wallet', 'alice@example.com', 'alice@example.com'],
    ['stays empty after a no, or when the wallet has none', { error: { code: 4001 } }, ''],
  ])('%s', async (_, email, sent) => {
    mockWallet.email = email;
    await signsIn();
    await waitFor(() => expect(given()).toEqual([{ ticket: 'mail-ticket', email: sent }]));
    // Nobody signs in to the wallet again for it.
    expect(asked().filter((method) => method === 'login')).toHaveLength(1);
  });

  test('is asked for again next time when the wallet failed', async () => {
    mockWallet.email = { error: { code: -32603 } };
    await signsIn();
    await act(async () => jest.advanceTimersByTimeAsync(50));
    expect(given()).toEqual([]);
    expect(screen.getByText('Latest')).toBeOnTheScreen();
  });

  test('is a no when the person closes the wallet', async () => {
    mockWallet.email = undefined;
    await signsIn();
    await userEvent.setup().press(screen.getByRole('button', { name: 'Close' }));
    await waitFor(() => expect(given()).toEqual([{ ticket: 'mail-ticket', email: '' }]));
  });

  test('is not asked for without a ticket', async () => {
    await signIn();
    await loads();
    expect(await screen.findByText('Latest')).toBeOnTheScreen();
    await act(async () => jest.advanceTimersByTimeAsync(50));
    expect(asked()).not.toContain('silk_requestEmail');
  });
});
