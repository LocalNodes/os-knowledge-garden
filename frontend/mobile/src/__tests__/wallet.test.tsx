import { act, fireEvent, userEvent, waitFor } from '@testing-library/react-native';
import { renderRouter, screen } from 'expo-router/testing-library';
import { router } from 'expo-router';
import * as SecureStore from 'expo-secure-store';

import { ApiError, madeUpApi, type Ballot, type CommunityApi, type PublicNotice } from '@/api';
import { signedAt } from '@/messages';
import * as phone from '@/phone';
import type { PageProps } from '@/wallet/page';
import { hear, isWallet, listen, signature, tell } from '@/wallet/talk';

jest.mock('expo-secure-store', () => {
  const kept = new Map<string, string>();
  return {
    getItemAsync: jest.fn(async (key: string) => kept.get(key) ?? null),
    setItemAsync: jest.fn(async (key: string, value: string) => void kept.set(key, value)),
    deleteItemAsync: jest.fn(async (key: string) => void kept.delete(key)),
  };
});
jest.mock('@/api', () => ({ ...jest.requireActual('@/api'), madeUpApi: jest.fn() }));
// The made-up community stands in for one that LocalNodes runs.
const mockOurs = { site: 'maple-street.example' };
jest.mock('@/site-address', () => ({
  ...jest.requireActual('@/site-address'),
  isOurs: (site: string) => site === mockOurs.site,
}));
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
  key: () => /key: ("[^"]+")/.exec(mockWallet.props!.injectedJavaScript)![1],
  say: (message: object, key?: string) =>
    mockWallet.props?.onMessage({
      nativeEvent: {
        url: 'https://waap.xyz/iframe',
        data: JSON.stringify({ key: key ?? JSON.parse(mockWallet.key()), message }),
      },
    }),
};
jest.mock('react-native-webview', () => {
  const { useEffect, useImperativeHandle } = jest.requireActual<typeof import('react')>('react');
  return {
    WebView: (props: PageProps) => {
      // Gone from the screen, it says nothing more.
      useEffect(() => () => void (mockWallet.props = null), []);
      mockWallet.props = props;
      useImperativeHandle(props.ref, () => ({
        injectJavaScript: (script: string) => {
          const message = JSON.parse(/data: (\{.*\}), origin/.exec(script)![1]) as Told;
          mockWallet.told.push(message);
          const reply = message.data === 'ready' ? { messageType: 'notification', data: 'ready' } : null;
          const known = mockWallet.answers[message.method];
          const data: unknown = typeof known === 'function' ? known(message) : known;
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

const { madeUpApi: realMadeUpApi } = jest.requireActual<typeof import('@/api')>('@/api');
let api: CommunityApi;

beforeEach(() => {
  api = realMadeUpApi({ now: new Date('2027-03-01T12:00:00Z') });
  jest.mocked(madeUpApi).mockImplementation(() => api);
  jest.mocked(phone.openSheet).mockReset();
  mockWallet.props = null;
  mockOurs.site = 'maple-street.example';
  mockWallet.told = [];
  // Someone is still signed in on WaaP's page from before.
  let account: string | null = '0x' + '7'.repeat(40);
  mockWallet.answers = {
    logout: () => ((account = null), true),
    login: () => ((account = ACCOUNT), { loginMethod: 'waap', isComplete: true }),
    eth_accounts: () => (account ? [account] : []),
    wallet_switchEthereumChain: { error: 'No' },
  };
});

async function start(path: string, button: string) {
  await SecureStore.setItemAsync('localnodes.session', JSON.stringify({ kind: 'demo', site: 'maple-street.example' }));
  await renderRouter('./src/app', { initialUrl: path });
  const user = userEvent.setup();
  await screen.findByRole('button', { name: button });
  return user;
}
const loads = async () => {
  await waitFor(() => expect(mockWallet.props).not.toBeNull());
  await act(async () => mockWallet.props?.onLoadEnd());
};

test('what passes between the app and the page survives odd text', () => {
  const sent: { data: object; source: unknown }[] = [];
  const page = { __localnodes: '', dispatchEvent: (event: (typeof sent)[number]) => sent.push(event) };
  const Message = function (_: string, init: object) {
    return init;
  };
  // eslint-disable-next-line @typescript-eslint/no-implied-eval
  const give = new Function('window', 'MessageEvent', 'location', tell({ params: ['"</script>\u2028\\'] }, 'k1'));
  give(page, Message, { origin: 'https://waap.xyz' });
  expect(sent).toEqual([]);
  page.__localnodes = 'k1';
  give(page, Message, { origin: 'https://waap.xyz' });
  expect(sent[0].source).toBe(page);
  expect(sent[0].data).toEqual({ target: 'silk', params: ['"</script>\u2028\\'] });

  const heard: string[] = [];
  const real = (_: unknown) => {};
  const wallet: Record<string, unknown> = {
    postMessage: real,
    ReactNativeWebView: { postMessage: (text: string) => heard.push(text) },
  };
  wallet.parent = wallet;
  const script = new Function('window', 'location', listen('k1'));
  const at = (url: string) => script(wallet, new URL(url));
  // In a frame, on another page of WaaP's, and elsewhere it stays quiet.
  at('https://waap.xyz/iframe');
  wallet.top = wallet;
  at('https://waap.xyz/other');
  at('https://example.com/iframe');
  expect(wallet.postMessage).toBe(real);
  at('https://waap.xyz/iframe');
  at('https://waap.xyz/iframe');
  // WaaP's page only hears its parent, which at the top is itself.
  expect(wallet.parent).toBe(wallet);
  (wallet.postMessage as typeof real)({ messageType: 'notification', data: 'ready' });
  expect(heard.map((text) => hear(text, 'k1'))).toEqual([{ kind: 'ready' }]);
  expect(hear(heard[0], 'k2')).toBeNull();
  expect(hear('{"messageType":"notification","data":"ready"}', 'k1')).toBeNull();
  expect(hear('nonsense', 'k1')).toBeNull();
  expect(signature(SIGNED)).toBe(SIGNED);
});

/** A community site that takes votes from the app. */
async function site(change: { notice?: Partial<PublicNotice>; ballot?: (made: Ballot) => Ballot } = {}) {
  const load = api.vote;
  const [{ id }] = await api.openVotes();
  let notice: PublicNotice = {
    needed: true,
    text: 'Your vote is public.',
    details: '',
    label: 'I read it',
    version: 'v1',
    ...change.notice,
  };
  let { yourVote } = await load(id);
  let yourVoteAt: number | null = null;
  let signedAt = 1800000000;
  api.vote = async (which) => ({
    ...(await load(which)),
    page: '/group/1/votes/3',
    signing: { space: 'garden.eth', proposal: '0xaa' },
    yourVote,
    yourVoteAt,
    needsVote: yourVote === null,
  });
  api.publicNotice = jest.fn(async () => notice);
  api.agreeToNotice = jest.fn(async () => (notice = { ...notice, needed: false }));
  api.ballot = jest.fn(async (which, choice) => {
    const { title, group } = await load(which);
    const made: Ballot = {
      group,
      title,
      choice,
      address: ACCOUNT,
      chainId: 11155111,
      typedData: {
        domain: { name: 'snapshot', version: '0.1.4', chainId: 11155111 },
        types: {},
        primaryType: 'Vote',
        message: { from: ACCOUNT, space: 'garden.eth', timestamp: signedAt++, proposal: '0xaa', app: 'localnodes' },
      },
    };
    return change.ballot?.(made) ?? made;
  });
  api.castVote = jest.fn(async (which, { data }) => {
    yourVote = (['for', 'against', 'abstain'] as const)[(data.message.choice as number) - 1];
    yourVoteAt = data.message.timestamp as number;
    return { choice: yourVote, vote: await api.vote(which) };
  });
  mockWallet.answers.eth_signTypedData_v4 = SIGNED;
  return id;
}
const VOTE = 'Vote. You choose and confirm with your wallet';

async function choose(id: string, choice: string) {
  const user = await start(`/vote/${id}`, VOTE);
  await user.press(screen.getByRole('button', { name: VOTE }));
  await user.press(await screen.findByRole('radio', { name: choice }));
  return user;
}
const press = (user: Awaited<ReturnType<typeof choose>>, choice: string) =>
  user.press(screen.getByRole('button', { name: `Vote ${choice}. You confirm it with your wallet` }));
const asked = (method: string) => mockWallet.told.filter((told) => told.method === method);

test('votes inside the app, after agreeing to what becomes public', async () => {
  const user = await choose(await site(), 'Against');
  await press(user, 'Against');
  expect(await screen.findByText(/Read what becomes public, then/)).toBeOnTheScreen();
  expect(mockWallet.props).toBeNull();

  await fireEvent(screen.getByLabelText('I read it'), 'valueChange', true);
  await press(user, 'Against');
  await loads();
  expect(await screen.findByText(/Your vote is in: Against/)).toBeOnTheScreen();
  await user.press(screen.getByRole('button', { name: 'Back to the vote' }));
  expect(await screen.findByText(/You voted Against, .*You can change it/)).toBeOnTheScreen();
  expect(api.agreeToNotice).toHaveBeenCalledWith(expect.anything(), 'v1');
  expect(api.castVote).toHaveBeenCalledWith(expect.anything(), {
    address: ACCOUNT,
    sig: SIGNED,
    data: {
      domain: { name: 'snapshot', version: '0.1.4', chainId: 11155111 },
      types: { Vote: expect.any(Array) },
      message: {
        from: ACCOUNT,
        space: 'garden.eth',
        timestamp: 1800000000,
        proposal: '0xaa',
        choice: 2,
        reason: '',
        app: 'localnodes',
        metadata: '{}',
      },
    },
  });
  expect(mockWallet.told.filter(({ id }) => id).map(({ method }) => method)).toEqual([
    'set_custom_config',
    'logout',
    'eth_accounts',
    'login',
    'eth_accounts',
    'wallet_switchEthereumChain',
    'eth_signTypedData_v4',
  ]);
  expect(asked('wallet_switchEthereumChain')[0].params).toEqual([{ chainId: '0xaa36a7' }]);
  expect(phone.openSheet).not.toHaveBeenCalled();
});

test("another wallet than the account's is never asked to sign", async () => {
  const id = await site({ notice: { needed: false }, ballot: (made) => ({ ...made, address: `0x${'9'.repeat(40)}` }) });
  const user = await choose(id, 'For');
  await press(user, 'For');
  await loads();
  expect(await screen.findByText(/isn't the wallet linked to your account/)).toBeOnTheScreen();
  expect(asked('eth_signTypedData_v4')).toHaveLength(0);
  // The next try starts over, so that they can sign in to the right one.
  expect(mockWallet.props).toBeNull();
});

test("a mixed-up ballot can't change what is signed", async () => {
  const other = (made: Ballot) => ({
    ...made,
    title: 'Something else',
    typedData: {
      ...made.typedData,
      domain: { name: 'other' },
      message: { ...made.typedData.message, space: 'other.eth', proposal: '0xbb', choice: 2 },
    },
  });
  const user = await choose(await site({ notice: { needed: false }, ballot: other }), 'For');
  await press(user, 'For');
  await loads();
  expect(await screen.findByText(/Your vote is in: For/)).toBeOnTheScreen();
  const signed = JSON.parse(asked('eth_signTypedData_v4')[0].params[1] as string);
  expect(signed.domain).toEqual({ name: 'snapshot', version: '0.1.4', chainId: 11155111 });
  expect(signed.message).toMatchObject({ space: 'garden.eth', proposal: '0xaa', choice: 1 });
});

/** Gets as far as the wallet asking for approval, which then gives no answer. */
async function signing() {
  const user = await choose(await site({ notice: { needed: false } }), 'For');
  delete mockWallet.answers.eth_signTypedData_v4;
  await press(user, 'For');
  await loads();
  await waitFor(() => expect(asked('eth_signTypedData_v4')).toHaveLength(1));
  return { user, answer: { messageType: 'response', id: asked('eth_signTypedData_v4')[0].id, data: SIGNED } };
}

test('closing the wallet ends the question, also when WaaP has hidden its own window', async () => {
  const { user, answer } = await signing();
  await act(async () => mockWallet.say({ messageType: 'request', method: 'hide_modal' }));
  await user.press(screen.getByRole('button', { name: 'Close' }));
  expect(await screen.findByText(/You closed the wallet/)).toBeOnTheScreen();
  // The page is gone, and the next one only loads once it is needed.
  expect(mockWallet.props).toBeNull();
  await act(async () => mockWallet.say(answer));
  expect(api.castVote).not.toHaveBeenCalled();
});

test("only this visit's own page can answer", async () => {
  const { answer } = await signing();
  await act(async () => mockWallet.say(answer, 'another-key'));
  expect(api.castVote).not.toHaveBeenCalled();
  const may = mockWallet.props!.onShouldStartLoadWithRequest;
  expect(may({ url: 'https://example.com/', isTopFrame: true })).toBe(false);
  expect(may({ url: 'https://waap.xyz/other', isTopFrame: true })).toBe(false);
  expect(may({ url: 'https://waap.xyz/iframe' })).toBe(true);
  expect(isWallet('javascript:alert(1)')).toBe(false);
  await act(async () => mockWallet.props!.onLoadStart());
  expect(await screen.findByText(/Your wallet didn't load/)).toBeOnTheScreen();
});

test('what was approved for a screen that was left goes nowhere', async () => {
  const { answer } = await signing();
  await act(async () => router.back());
  await act(async () => mockWallet.say(answer));
  expect(await screen.findByRole('button', { name: VOTE })).toBeOnTheScreen();
  expect(api.castVote).not.toHaveBeenCalled();
});

test('anything but a signature is not taken for one', async () => {
  const user = await choose(await site({ notice: { needed: false } }), 'For');
  for (const said of [{ error: 'User rejected' }, null, '0x12']) {
    mockWallet.answers.eth_signTypedData_v4 = said;
    await press(user, 'For');
    if (said && typeof said === 'object') await loads();
    expect(await screen.findByText(/didn't approve it/)).toBeOnTheScreen();
  }
  expect(api.castVote).not.toHaveBeenCalled();
});

test('only a community that LocalNodes runs may have the app sign', async () => {
  const id = await site({ notice: { needed: false } });
  mockOurs.site = 'another.example';
  const user = await start(`/vote/${id}`, VOTE);
  await user.press(screen.getByRole('button', { name: VOTE }));
  expect(phone.openSheet).toHaveBeenCalledTimes(1);
  await act(async () => router.push({ pathname: '/cast/[id]', params: { id } }));
  expect(await screen.findByText(/You can't vote on this here/)).toBeOnTheScreen();
  const { isOurs } = jest.requireActual<typeof import('@/site-address')>('@/site-address');
  expect(
    ['staging.localnodes.xyz', 'localnodes.xyz.example', 'a.localnodes.xyz.example', 'alocalnodes.xyz', null].map(
      isOurs,
    ),
  ).toEqual([true, false, false, false, false]);
});

test('signing out of the community gives up the wallet', async () => {
  const user = await choose(await site({ notice: { needed: false } }), 'For');
  await press(user, 'For');
  await loads();
  await screen.findByText(/Your vote is in: For/);
  expect(mockWallet.props).not.toBeNull();
  await act(async () => router.push('/you'));
  await user.press(await screen.findByRole('button', { name: 'Sign out' }));
  await screen.findByRole('button', { name: 'Sign in' });
  expect(mockWallet.props).toBeNull();
});

test('each wallet page starts by signing out whoever was left there, and stops if that fails', async () => {
  const user = await choose(await site({ notice: { needed: false } }), 'For');
  const { eth_accounts } = mockWallet.answers;
  for (const left of [[`0x${'7'.repeat(40)}`], { error: 'Try later' }, null, ['?']]) {
    mockWallet.answers.eth_accounts = left;
    await press(user, 'For');
    if (!asked('logout').length) await loads();
    expect(await screen.findByText(/Your wallet didn't (load|approve)/)).toBeOnTheScreen();
    expect(asked('login')).toHaveLength(0);
  }
  mockWallet.answers.eth_accounts = eth_accounts;
  await press(user, 'For');
  expect(await screen.findByText(/Your vote is in: For/)).toBeOnTheScreen();
  // The same page is theirs from now on.
  const logouts = asked('logout').length;
  await user.press(screen.getByRole('button', { name: 'Back to the vote' }));
  await user.press(await screen.findByRole('button', { name: /^Change your vote/ }));
  await user.press(await screen.findByRole('radio', { name: 'Against' }));
  await press(user, 'Against');
  expect(await screen.findByText(/Your vote is in: Against/)).toBeOnTheScreen();
  expect([asked('logout').length, asked('login').length]).toEqual([logouts, 1]);
});

test('an answer of the site that runs behind shows when that vote was signed', async () => {
  const id = await site({ notice: { needed: false } });
  const load = api.vote;
  api.vote = async (which) => ({ ...(await load(which)), yourVote: 'for', yourVoteAt: 1767225600, needsVote: false });
  const user = await start(`/vote/${id}`, 'Change your vote. You choose and confirm with your wallet');
  await user.press(screen.getByRole('button', { name: /^Change your vote/ }));
  await user.press(await screen.findByRole('radio', { name: 'Against' }));
  await press(user, 'Against');
  await loads();
  expect(await screen.findByText(/Your vote is in: Against, /)).toBeOnTheScreen();
  await user.press(screen.getByRole('button', { name: 'Back to the vote' }));
  expect(await screen.findByText(/We don't see the vote you signed .* The site still shows For/)).toBeOnTheScreen();
  expect(screen.queryByText(/^You voted|\(your vote\)/)).toBeNull();
  // Lists call it theirs no more than the page does.
  await act(async () => router.dismissTo('/'));
  expect(await screen.findByText(/We don't see your last vote yet/)).toBeOnTheScreen();
});

test('nothing is asked of the wallet once the person has left', async () => {
  const id = await site({ notice: { needed: false } });
  const user = await choose(id, 'For');
  mockWallet.answers.eth_accounts = undefined;
  await press(user, 'For');
  await loads();
  await waitFor(() => expect(asked('eth_accounts')).toHaveLength(1));
  await act(async () => router.back());
  await act(async () => mockWallet.say({ messageType: 'response', id: asked('eth_accounts')[0].id, data: [ACCOUNT] }));
  expect(await screen.findByRole('button', { name: VOTE })).toBeOnTheScreen();
  expect(asked('eth_signTypedData_v4')).toHaveLength(0);
});

test('a clear no stays on the form, and an unclear answer is looked up instead of called a failure', async () => {
  const user = await choose(await site({ notice: { needed: false } }), 'For');
  api.castVote = async () => Promise.reject(new ApiError('conflict', undefined, null, 'closed'));
  await press(user, 'For');
  await loads();
  expect(await screen.findByText(/Voting is not open any more/)).toBeOnTheScreen();
  api.castVote = async () => Promise.reject(new ApiError('unknown', undefined, null, 'unavailable'));
  await press(user, 'For');
  expect(await screen.findByText(/don't know whether your vote For, .* was taken/)).toBeOnTheScreen();
});

test('opens the site where it takes no votes from the app, and for another wallet', async () => {
  const id = await site({ notice: { needed: false } });
  const user = await choose(id, 'For');
  await user.press(screen.getByRole('button', { name: /^Use another wallet/ }));
  expect(phone.openSheet).toHaveBeenCalledTimes(1);
  expect(await screen.findByText(/We don't see your vote yet/)).toBeOnTheScreen();
  api.publicNotice = async () => Promise.reject(new ApiError('not-allowed'));
  await user.press(screen.getByRole('button', { name: VOTE }));
  expect(phone.openSheet).toHaveBeenCalledTimes(2);
  expect(screen.queryByRole('radio')).toBeNull();
});

test.each([
  ['dies', () => mockWallet.props!.onContentProcessDidTerminate()],
  ['loads again', () => mockWallet.props!.onLoadStart()],
])('a wallet page that %s while the site is asked ends the vote, and the next one starts over', async (_, goes) => {
  const user = await choose(await site({ notice: { needed: false } }), 'For');
  const { ballot } = api;
  let give = () => {};
  api.ballot = jest.fn(async (...of) => {
    await new Promise<void>((resolve) => (give = resolve));
    return ballot(...of);
  });
  await press(user, 'For');
  await loads();
  await waitFor(() => expect(api.ballot).toHaveBeenCalled());
  const old = mockWallet.props!;
  await act(async () => goes());
  await act(async () => give());
  expect(await screen.findByText(/Your wallet didn't load/)).toBeOnTheScreen();
  expect(mockWallet.props).toBeNull();
  expect(asked('eth_signTypedData_v4')).toHaveLength(0);

  api.ballot = ballot;
  await press(user, 'For');
  await waitFor(() => expect(mockWallet.props).not.toBeNull());
  // What the first page still reports can't end the second.
  await act(async () => old.onContentProcessDidTerminate());
  await loads();
  expect(await screen.findByText(/Your vote is in: For/)).toBeOnTheScreen();
  expect([asked('logout').length, asked('login').length]).toEqual([2, 2]);
});

test('an older vote never passes for one that is not settled, whatever the site or the connection does', async () => {
  const id = await site({ notice: { needed: false } });
  const { vote, castVote } = api;
  let shows: Partial<Awaited<ReturnType<typeof vote>>> = { yourVote: 'for', yourVoteAt: 1799999990 };
  api.vote = async (which) => ({ ...(await vote(which)), ...shows });
  const user = await start(`/vote/${id}`, 'Change your vote. You choose and confirm with your wallet');
  const change = async (choice: string) => {
    await user.press(await screen.findByRole('button', { name: /^Change your vote/ }));
    await user.press(await screen.findByRole('radio', { name: choice }));
    await press(user, choice);
  };
  await change('Against');
  await loads();
  await screen.findByText(/Your vote is in: Against/);
  await user.press(screen.getByRole('button', { name: 'Back to the vote' }));
  api.castVote = async () => Promise.reject(new ApiError('offline'));
  await change('For');
  await screen.findByText(/don't know whether your vote For/);
  const behind = api.vote;
  api.vote = async () => Promise.reject(new ApiError('offline'));
  await user.press(screen.getByRole('button', { name: 'Back to the vote' }));
  expect(await screen.findByText(/We don't see the vote you signed/)).toBeOnTheScreen();
  expect(screen.queryByText(/^You voted|\(your vote\)/)).toBeNull();
  api.vote = behind;
  // The second of three shows up, and then the third.
  shows = { yourVote: 'against', yourVoteAt: 1800000000 };
  await act(async () => router.push('/new/topic'));
  await act(async () => router.back());
  expect(await screen.findByText(/The site still shows Against/)).toBeOnTheScreen();
  shows = { yourVote: 'for', yourVoteAt: 1800000001 };
  await act(async () => router.push('/new/topic'));
  await act(async () => router.back());
  expect(
    await screen.findByText(`You voted For, ${signedAt(1800000001)}. You can change it until voting ends.`),
  ).toBeOnTheScreen();
  expect(signedAt(1800000001)).not.toBe(signedAt(1800000000));
  // A clear no leaves things as they were.
  api.castVote = async () => Promise.reject(new ApiError('conflict', undefined, null, 'refused'));
  await change('Abstain');
  await screen.findByText(/did not take your vote/);
  await act(async () => router.back());
  expect(await screen.findByText(/^You voted For/)).toBeOnTheScreen();
  api.castVote = castVote;
});

test('the word on one vote goes once there is a later one', async () => {
  const id = await site({ notice: { needed: false } });
  const user = await choose(id, 'For');
  await press(user, 'For');
  await loads();
  await screen.findByText(/Your vote is in: For/);
  await act(async () => router.push({ pathname: '/vote/[id]', params: { id } }));
  await user.press(await screen.findByRole('button', { name: /^Change your vote/ }));
  await user.press(await screen.findByRole('radio', { name: 'Against' }));
  await press(user, 'Against');
  await screen.findByText(/Your vote is in: Against/);
  await act(async () => router.back());
  await act(async () => router.back());
  expect(await screen.findByRole('radio', { name: 'Against' })).toBeOnTheScreen();
  expect(screen.queryByText(/Your vote is in/)).toBeNull();
});

test('a link to the form leads to the vote first', async () => {
  const id = await site({ notice: { needed: false } });
  await start(`/cast/${id}`, VOTE);
  expect(screen.getByText((await api.vote(id)).description)).toBeOnTheScreen();
  expect(screen.queryByRole('radio')).toBeNull();
});
