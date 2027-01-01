import { act, userEvent } from '@testing-library/react-native';
import { renderRouter, screen } from 'expo-router/testing-library';
import * as SecureStore from 'expo-secure-store';

import type { PageProps } from '@/wallet/page';
import { hear, isWallet, LISTEN, signature, tell } from '@/wallet/talk';

jest.mock('expo-secure-store', () => {
  const kept = new Map<string, string>();
  return {
    getItemAsync: jest.fn(async (key: string) => kept.get(key) ?? null),
    setItemAsync: jest.fn(async (key: string, value: string) => void kept.set(key, value)),
    deleteItemAsync: jest.fn(async (key: string) => void kept.delete(key)),
  };
});
jest.mock('expo-font', () => ({ ...jest.requireActual('expo-font'), useFonts: () => [true, null] }));
jest.mock('@/phone', () => {
  let made = 0;
  return { ...jest.createMockFromModule<object>('@/phone'), newId: () => `ask-${++made}` };
});

interface Told {
  messageType: string;
  id: string;
  method: string;
  params: unknown[];
  data?: string;
}
/** A stand-in for WaaP's page. */
const mockWallet = {
  props: null as PageProps | null,
  told: [] as Told[],
  answers: {} as Record<string, unknown>,
  say: (message: object, url = 'https://waap.xyz/iframe') =>
    mockWallet.props?.onMessage({ nativeEvent: { url, data: JSON.stringify(message) } }),
};
jest.mock('react-native-webview', () => {
  const { useImperativeHandle } = jest.requireActual<typeof import('react')>('react');
  return {
    WebView: (props: PageProps) => {
      mockWallet.props = props;
      useImperativeHandle(props.ref, () => ({
        injectJavaScript: (script: string) => {
          const message = JSON.parse(/data: (\{.*\}), origin/.exec(script)![1]) as Told;
          mockWallet.told.push(message);
          const reply = message.data === 'ready' ? { messageType: 'notification', data: 'ready' } : null;
          const data = mockWallet.answers[message.method];
          if (reply) setTimeout(() => mockWallet.say(reply), 0);
          else if (data !== undefined)
            setTimeout(() => mockWallet.say({ messageType: 'response', id: message.id, data }), 0);
        },
      }));
      return null;
    },
  };
});

const ACCOUNT = '0xAbCdEf0123456789aBcDeF0123456789abcdef01';
const SIGNED = `0x${'1b'.repeat(65)}`;

beforeEach(() => {
  mockWallet.props = null;
  mockWallet.told = [];
  mockWallet.answers = { login: { loginMethod: 'waap', isComplete: true }, eth_accounts: [ACCOUNT] };
});

async function start() {
  await SecureStore.setItemAsync('localnodes.session', JSON.stringify({ kind: 'demo', site: 'maple-street.example' }));
  await renderRouter('./src/app', { initialUrl: '/wallet' });
  const user = userEvent.setup();
  await screen.findByRole('button', { name: 'Sign in to your wallet' });
  return user;
}
const loads = () => act(async () => mockWallet.props?.onLoadEnd());

async function signedIn() {
  const user = await start();
  await user.press(screen.getByRole('button', { name: 'Sign in to your wallet' }));
  await loads();
  await screen.findByText(ACCOUNT.toLowerCase());
  return user;
}

test('loads no wallet before it is asked for', async () => {
  await start();
  expect(mockWallet.props).toBeNull();
});

test('signs in and signs inside the app', async () => {
  const user = await signedIn();
  expect(mockWallet.props?.source.uri).toBe('https://waap.xyz/iframe');
  mockWallet.answers = {
    personal_sign: SIGNED,
    eth_signTypedData_v4: SIGNED,
    wallet_switchEthereumChain: { error: 'No' },
  };
  await user.press(screen.getByRole('button', { name: 'Sign a sentence' }));
  expect(await screen.findByText(/Signed in the app/)).toBeOnTheScreen();
  await user.press(screen.getByRole('button', { name: 'Sign a practice vote' }));
  expect(await screen.findByText(/Signed in the app/)).toBeOnTheScreen();
  const vote = mockWallet.told.find(({ method }) => method === 'eth_signTypedData_v4');
  expect(vote?.params[0]).toBe(ACCOUNT.toLowerCase());
  expect(JSON.parse(vote?.params[1] as string)).toMatchObject({ primaryType: 'Vote', domain: { chainId: 11155111 } });
  expect(mockWallet.told.find(({ method }) => method === 'wallet_switchEthereumChain')?.params).toEqual([
    { chainId: '0xaa36a7' },
  ]);
});

test('closing the wallet ends the question, and a late answer counts for nothing', async () => {
  const user = await signedIn();
  await user.press(screen.getByRole('button', { name: 'Sign a sentence' }));
  const asked = mockWallet.told.find(({ method }) => method === 'personal_sign')!;
  await user.press(screen.getByRole('button', { name: 'Close' }));
  expect(await screen.findByText(/You closed the wallet/)).toBeOnTheScreen();
  await act(async () => mockWallet.say({ messageType: 'response', id: asked.id, data: SIGNED }));
  expect(screen.queryByText(/Signed in the app/)).toBeNull();
});

test('anything but a signature is not taken for one', async () => {
  const user = await signedIn();
  for (const answer of [{ error: 'User rejected' }, null, '0x12']) {
    mockWallet.answers = { personal_sign: answer };
    await user.press(screen.getByRole('button', { name: 'Sign a sentence' }));
    expect(await screen.findByText(/it was not approved/)).toBeOnTheScreen();
  }
});

test("only WaaP's own page is heard or opened", async () => {
  const user = await signedIn();
  await user.press(screen.getByRole('button', { name: 'Sign a sentence' }));
  const asked = mockWallet.told.find(({ method }) => method === 'personal_sign')!;
  await act(async () =>
    mockWallet.say({ messageType: 'response', id: asked.id, data: SIGNED }, 'https://waap.xyz.example/iframe'),
  );
  expect(screen.queryByText(/Signed in the app/)).toBeNull();
  const may = mockWallet.props!.onShouldStartLoadWithRequest;
  expect(may({ url: 'https://example.com/', isTopFrame: true })).toBe(false);
  expect(may({ url: 'https://waap.xyz/iframe' })).toBe(true);
  expect(isWallet('javascript:alert(1)')).toBe(false);
});

test('what passes between the app and the page survives odd text', () => {
  const sent: { data: object }[] = [];
  const page = { dispatchEvent: (event: { data: object }) => sent.push(event) };
  const Message = function (_: string, init: object) {
    return init;
  };
  // eslint-disable-next-line @typescript-eslint/no-implied-eval
  new Function('window', 'MessageEvent', tell({ params: ['"</script>\u2028\\'] }))(page, Message);
  expect(sent[0].data).toEqual({ target: 'silk', params: ['"</script>\u2028\\'] });

  const heard: string[] = [];
  const parent = { postMessage: (_: unknown) => {} };
  const site = { parent, ReactNativeWebView: { postMessage: (text: string) => heard.push(text) } };
  const listen = new Function('window', 'location', LISTEN);
  listen(site, { origin: 'https://example.com' });
  parent.postMessage({ no: 1 });
  listen(site, { origin: 'https://waap.xyz' });
  listen(site, { origin: 'https://waap.xyz' });
  parent.postMessage({ messageType: 'notification', data: 'ready' });
  expect(heard.map(hear)).toEqual([{ kind: 'ready' }]);
  expect(hear('nonsense')).toBeNull();
  expect(signature(SIGNED)).toBe(SIGNED);
});
