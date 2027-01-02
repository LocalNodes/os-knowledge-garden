import { act, fireEvent, screen, userEvent, waitFor } from '@testing-library/react-native';
import * as SecureStore from 'expo-secure-store';
import { router } from 'expo-router';
import { renderRouter } from 'expo-router/testing-library';

import {
  ApiError,
  createClient,
  madeUpApi,
  type Approval,
  type CommunityApi,
  type Payment,
  type PublicNotice,
} from '@/api';
import type { PageProps } from '@/wallet/page';
import { exactAmount, signsHere } from '@/wallet/sign-approval';
import { Keeper } from '@/oauth';
import { noteApproval } from '@/ui/trip';
import * as phone from '@/phone';

jest.mock('expo-secure-store', () => {
  const kept = new Map<string, string>();
  return {
    getItemAsync: jest.fn(async (key: string) => kept.get(key) ?? null),
    setItemAsync: jest.fn(async (key: string, value: string) => void kept.set(key, value)),
    deleteItemAsync: jest.fn(async (key: string) => void kept.delete(key)),
  };
});
jest.mock('@/api', () => ({ ...jest.requireActual('@/api'), madeUpApi: jest.fn() }));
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
  id: string;
  method: string;
  params: unknown[];
  interactionRequired?: boolean;
  data?: string;
}
/** A stand-in for WaaP's page. */
const mockWallet = {
  props: null as PageProps | null,
  told: [] as Told[],
  answers: {} as Record<string, unknown>,
  say: (message: object) => {
    const key = /key = ("[^"]+")/.exec(mockWallet.props?.injectedJavaScript ?? '')?.[1];
    if (key) mockWallet.props?.onMessage({ nativeEvent: { data: JSON.stringify({ key: JSON.parse(key), message }) } });
  },
};
jest.mock('react-native-webview', () => {
  const { useEffect, useImperativeHandle } = jest.requireActual<typeof import('react')>('react');
  return {
    WebView: (props: PageProps) => {
      useEffect(() => () => void (mockWallet.props = null), []);
      mockWallet.props = props;
      useImperativeHandle(props.ref, () => ({
        injectJavaScript: (script: string) => {
          const told = JSON.parse(/tell\((\{.*\})\); true;$/.exec(script)![1]) as Told;
          mockWallet.told.push(told);
          if (told.interactionRequired)
            setTimeout(() => mockWallet.say({ messageType: 'request', method: 'show_modal' }), 0);
          if (told.interactionRequired && told.method === 'wallet_switchEthereumChain') return;
          const known = mockWallet.answers[told.method];
          const data: unknown = typeof known === 'function' ? known(told) : known;
          if (told.data === 'ready')
            setTimeout(() => mockWallet.say({ messageType: 'notification', data: 'ready' }), 0);
          else if (data !== undefined)
            setTimeout(() => mockWallet.say({ messageType: 'response', id: told.id, data }), 0);
        },
      }));
      return null;
    },
  };
});

const ACCOUNT = '0xAbCdEf0123456789aBcDeF0123456789abcdef01';
const FUND = `0x${'f'.repeat(40)}`;
const NOBODY = `0x${'0'.repeat(40)}`;
const SIGNED = `0x${'1b'.repeat(65)}`;
const VALUE = '30000000000000000';
const { madeUpApi: realMadeUpApi } = jest.requireActual<typeof import('@/api')>('@/api');

let api: CommunityApi;
let payment: Payment;
let notice: PublicNotice;
let asks: (made: Approval) => Approval;
beforeEach(async () => {
  api = realMadeUpApi({ now: new Date('2027-03-01T12:00:00Z') });
  jest.mocked(madeUpApi).mockImplementation(() => api);
  jest.mocked(phone.openSheet).mockReset();
  Object.assign(mockWallet, { props: null, told: [] });
  mockOurs.site = 'maple-street.example';
  let account: string | null = null;
  mockWallet.answers = {
    logout: () => ((account = null), true),
    login: () => ((account = ACCOUNT), { isComplete: true }),
    eth_accounts: () => (account ? [account] : []),
    wallet_switchEthereumChain: null,
    eth_signTypedData_v4: SIGNED,
  };
  const [{ id }] = await api.waitingPayments();
  payment = {
    ...(await api.payment(id)),
    value: VALUE,
    coin: { name: 'practice coins', decimals: 18 },
    transaction: { fund: FUND, chainId: 11155111, nonce: '4' },
    page: '/group/1/treasury/tx/1',
  };
  notice = { needed: false, text: 'Your approval is public.', details: '', label: 'I read it', version: 'v1' };
  asks = (made) => made;
  api.payment = async () => payment;
  api.publicNotice = jest.fn(async () => notice);
  api.agreeToNotice = jest.fn(async () => (notice = { ...notice, needed: false }));
  api.approval = jest.fn(async () =>
    asks({
      group: payment.group,
      title: payment.title!,
      address: ACCOUNT,
      chainId: 11155111,
      domain: { chainId: 11155111, verifyingContract: FUND },
      message: {
        to: payment.account,
        value: VALUE,
        data: '0x',
        operation: 0,
        safeTxGas: '0',
        baseGas: '0',
        gasPrice: '0',
        gasToken: NOBODY,
        refundReceiver: NOBODY,
        nonce: '4',
      },
      approvals: 2,
      needed: 3,
      last: true,
    }),
  );
  api.approve = jest.fn(async () => {
    payment = { ...payment, approvals: 3, youApproved: true, state: 'ready', yourStep: 'send' };
    return { approvals: 3, needed: 3, payment };
  });
  await SecureStore.setItemAsync('localnodes.session', JSON.stringify({ kind: 'demo', site: 'maple-street.example' }));
});

const loads = async () => {
  await waitFor(() => expect(mockWallet.props).not.toBeNull());
  await act(async () => mockWallet.props?.onLoadEnd());
};
const asked = (method: string) => mockWallet.told.filter((told) => told.method === method);
const GO = 'Approve. You confirm it with your wallet';
const APPROVE = 'Approve 0.03 practice coins. You confirm it with your wallet';
async function form() {
  await renderRouter('./src/app', { initialUrl: `/payment/${payment.id}` });
  const user = userEvent.setup();
  await user.press(await screen.findByRole('button', { name: GO }));
  await screen.findByRole('button', { name: APPROVE });
  return user;
}

test('approves inside the app exactly what is on the screen, after agreeing to what becomes public', async () => {
  notice = { ...notice, needed: true };
  const user = await form();
  expect(screen.getByText(payment.account!)).toBeOnTheScreen();
  expect(screen.getByText(`Payment number 4 of the fund ${FUND}, on the Sepolia test network`)).toBeOnTheScreen();
  expect(screen.getByText(/Yours may be the last approval it needs/)).toBeOnTheScreen();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  expect(await screen.findByText(/Read what becomes public, then/)).toBeOnTheScreen();
  expect(mockWallet.props).toBeNull();

  await fireEvent(screen.getByLabelText('I read it'), 'valueChange', true);
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  expect(await screen.findByText('You approved this payment.')).toBeOnTheScreen();
  expect(api.approve).toHaveBeenCalledWith(payment.id, SIGNED, expect.any(Function));
  const [who, text] = asked('eth_signTypedData_v4')[0].params as [string, string];
  expect(who).toBe(ACCOUNT.toLowerCase());
  expect(JSON.parse(text)).toMatchObject({
    primaryType: 'SafeTx',
    domain: { chainId: 11155111, verifyingContract: FUND },
    message: { to: payment.account, value: VALUE, data: '0x', operation: 0, gasPrice: '0', nonce: '4' },
  });
  await user.press(screen.getByRole('button', { name: 'Back to the payment' }));
  // Sending stays on the site's page.
  expect(await screen.findByRole('button', { name: /^Send\. Opens/ })).toBeOnTheScreen();
});

test.each<[string, (made: Approval) => Approval]>([
  ['another account', (made) => ({ ...made, message: { ...made.message, to: FUND } })],
  ['another amount', (made) => ({ ...made, message: { ...made.message, value: `${VALUE}0` } })],
  ['something besides', (made) => ({ ...made, message: { ...made.message, data: '0xa9059cbb' } })],
  ['full power over the fund', (made) => ({ ...made, message: { ...made.message, operation: 1 } })],
  ['a fee out of the fund', (made) => ({ ...made, message: { ...made.message, gasPrice: '1' } })],
  ['a fee in another coin', (made) => ({ ...made, message: { ...made.message, gasToken: FUND } })],
  ['a fee for someone', (made) => ({ ...made, message: { ...made.message, refundReceiver: FUND } })],
  ['gas for the sending', (made) => ({ ...made, message: { ...made.message, safeTxGas: '100000' } })],
  ['gas on top', (made) => ({ ...made, message: { ...made.message, baseGas: '50000' } })],
  ['two networks', (made) => ({ ...made, domain: { ...made.domain, chainId: 1 } })],
  ['real money', (made) => ({ ...made, chainId: 1, domain: { ...made.domain, chainId: 1 } })],
  ['another fund', (made) => ({ ...made, domain: { ...made.domain, verifyingContract: ACCOUNT } })],
  ['another payment of the fund', (made) => ({ ...made, message: { ...made.message, nonce: '5' } })],
  ['another name', (made) => ({ ...made, title: 'Something else' })],
  ["another group's payment", (made) => ({ ...made, group: { id: 'other', title: 'Other' } })],
])('never has %s signed', async (_, change) => {
  asks = change;
  const user = await form();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  expect(await screen.findByText(/The site asked for something else than this payment/)).toBeOnTheScreen();
  expect(asked('eth_signTypedData_v4')).toEqual([]);
  expect(asked('wallet_switchEthereumChain')).toEqual([]);
  expect(api.approve).not.toHaveBeenCalled();
});

test("another wallet than the account's is never asked to sign", async () => {
  asks = (made) => ({ ...made, address: FUND });
  const user = await form();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  expect(await screen.findByText(/That isn't the wallet linked to your account/)).toBeOnTheScreen();
  expect(asked('eth_signTypedData_v4')).toEqual([]);
});

test.each<[string, ApiError, RegExp]>([
  ['a clear no stays a no', new ApiError('conflict', undefined, null, 'cancelled'), /This payment was cancelled/],
  ['a lost answer is not called a failure', new ApiError('offline'), /We don't know whether your approval was taken/],
  [
    'nor is a site that could not finish',
    new ApiError('unknown', undefined, null, 'unavailable'),
    /We don't know whether your approval was taken/,
  ],
  ['nor is a word we do not know', new ApiError('unknown', undefined, null, 'timeout'), /We don't know whether/],
])('%s', async (_, error, words) => {
  api.approve = jest.fn().mockRejectedValue(error);
  const user = await form();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  expect(await screen.findByText(words)).toBeOnTheScreen();
  expect(screen.queryByText('You approved this payment.')).toBeNull();
});

test.each<[string, RegExp]>([
  ['public-notice', /There is more about what becomes public/],
  ['refused', /couldn't take this approval from the app/],
  ['on-page', /only be approved on the website/],
  ['', /doesn't take approvals from the app yet/],
])('what the site takes only on its own page (%s) leads there', async (reason, words) => {
  api.approval = jest
    .fn()
    .mockRejectedValue(new ApiError(reason ? 'conflict' : 'not-found', undefined, null, reason || null));
  jest.mocked(phone.openSheet).mockResolvedValue(null);
  const user = await form();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  expect(await screen.findByText(words)).toBeOnTheScreen();
  await user.press(screen.getByRole('button', { name: /^Approve on the website\. / }));
  await waitFor(() =>
    expect(phone.openSheet).toHaveBeenCalledWith(
      'https://maple-street.example/group/1/treasury/tx/1?sheet=1',
      'localnodes://back',
    ),
  );
  expect(await screen.findByText('Who can approve')).toBeOnTheScreen();
});

test('only a plain payment of practice money is approved in the app, and only where LocalNodes runs the site', async () => {
  expect(signsHere(payment)).toBe(true);
  for (const change of [
    { kind: 'change' },
    { value: null },
    { value: undefined },
    { value: '1.5' },
    { value: '9'.repeat(78) },
    { coin: null },
    { coin: { name: 'ETH', decimals: 6 } },
    { account: null },
    { practice: false },
    { practice: 1 as unknown as boolean },
    { transaction: null },
    { transaction: undefined },
    { transaction: { fund: FUND, chainId: 1, nonce: '4' } },
    { transaction: { fund: 'the fund', chainId: 11155111, nonce: '4' } },
    { transaction: { fund: FUND, chainId: 11155111, nonce: '04' } },
    { yourStep: 'send' },
  ] as Partial<Payment>[])
    expect(signsHere({ ...payment, ...change })).toBe(false);
  const words = (value: string) => exactAmount({ value, coin: { name: 'Gwei', decimals: 18 } });
  expect(['0', '1', '1500000000000000000', '1250000000000000000001'].map(words)).toEqual([
    '0 practice coins',
    '0.000000000000000001 practice coins',
    '1.5 practice coins',
    '1250.000000000000000001 practice coins',
  ]);

  mockOurs.site = 'other.example';
  await renderRouter('./src/app', { initialUrl: `/payment/${payment.id}` });
  expect(await screen.findByRole('button', { name: /^Approve\. Opens/ })).toBeOnTheScreen();
});

test.each<[string, Partial<Payment>]>([
  ['account', { account: FUND }],
  ['name', { to: 'Somebody' }],
  ['group', { group: { id: 'other', title: 'Other' } }],
  ['number', { transaction: { fund: FUND, chainId: 11155111, nonce: '5' } }],
  ['payment', { id: 'other' }],
  ['word on who approved', { youApproved: 1 as unknown as boolean }],
])('an answer with another %s is no receipt', async (_, change) => {
  api.approve = jest.fn(async () => ({
    approvals: 3,
    needed: 3,
    payment: { ...payment, youApproved: true, ...change },
  }));
  const user = await form();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  expect(await screen.findByText(/We don't know whether your approval was taken/)).toBeOnTheScreen();
  expect(screen.getByText(payment.account!)).toBeOnTheScreen();
  expect(screen.queryByText('You approved this payment.')).toBeNull();
});

test('leaving before the answer, the payment says that it may be on its way', async () => {
  let answer = () => {};
  const made = api.approve;
  api.approve = jest.fn(async (...sent: Parameters<typeof made>) => {
    await new Promise<void>((done) => void (answer = done));
    return made(...sent);
  });
  const user = await form();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  await waitFor(() => expect(api.approve).toHaveBeenCalled());
  await act(async () => router.back());
  expect(await screen.findByText(/If you just approved it, give it a moment/)).toBeOnTheScreen();
  expect(screen.queryByRole('button', { name: GO })).toBeNull();
  const known = api.payment;
  api.payment = jest.fn().mockRejectedValue(new ApiError('offline'));
  await act(async () => router.push({ pathname: '/group/[id]', params: { id: payment.group.id } }));
  await act(async () => router.back());
  expect(await screen.findByText(/If you just approved this, the site may have it already/)).toBeOnTheScreen();
  api.payment = known;
  // The page asks again by itself once the site has answered.
  await act(async () => answer());
  expect(await screen.findByRole('button', { name: /^Send\. Opens/ })).toBeOnTheScreen();
});

test('a site that answers about another payment gets nothing signed', async () => {
  const user = await form();
  await act(async () => router.back());
  const own = payment;
  api.payment = jest.fn(async () => ({ ...own, id: 'other', transaction: { ...own.transaction!, nonce: '5' } }));
  await act(async () => router.push({ pathname: '/approve/[id]', params: { id: own.id } }));
  await waitFor(() => expect(api.payment).toHaveBeenCalled());
  expect(await screen.findByRole('button', { name: 'Load again' })).toBeOnTheScreen();
  expect(screen.queryByRole('button', { name: APPROVE })).toBeNull();
  api.payment = async () => own;
  await user.press(screen.getByRole('button', { name: 'Load again' }));
  expect(await screen.findByRole('button', { name: APPROVE })).toBeOnTheScreen();
  expect(api.approval).not.toHaveBeenCalled();
});

test('a payment that changes while the wallet is asked is not approved by what was pressed before', async () => {
  let sign = () => {};
  mockWallet.answers.eth_signTypedData_v4 = (told: Told) => {
    sign = () => mockWallet.say({ messageType: 'response', id: told.id, data: SIGNED });
  };
  const user = await form();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  await waitFor(() => expect(asked('eth_signTypedData_v4')).toHaveLength(1));
  // Another screen over this one and back makes it ask the site again.
  payment = { ...payment, value: '40000000000000000' };
  await act(async () => router.push({ pathname: '/group/[id]', params: { id: payment.group.id } }));
  await act(async () => router.back());
  await screen.findByText('Approve 0.04 practice coins', { includeHiddenElements: true });
  await act(async () => sign());
  expect(api.approve).not.toHaveBeenCalled();
});

test.each<[string, () => void]>([
  ['changed', () => (payment = { ...payment, to: 'Somebody' })],
  ['was sent', () => (payment = { ...payment, state: 'sending', yourStep: null })],
])('a payment that %s while they were in the wallet is not approved', async (_, change) => {
  mockWallet.answers.eth_signTypedData_v4 = () => (change(), SIGNED);
  const user = await form();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  await waitFor(() => expect(asked('eth_signTypedData_v4')).toHaveLength(1));
  expect(
    await screen.findByText(/changed while you were in your wallet, so your approval was not sent/),
  ).toBeOnTheScreen();
  expect(api.approve).not.toHaveBeenCalled();
  expect(screen.queryByText('You approved this payment.')).toBeNull();
});

test('when signing in had to be renewed, the payment is looked at again before the approval is sent', async () => {
  const made = api.approve;
  const renewed = new ApiError('conflict', undefined, null, 'renewed');
  api.approve = jest.fn(made);
  jest.mocked(api.approve).mockRejectedValueOnce(renewed);
  const user = await form();
  const looks = jest.spyOn(api, 'payment');
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  expect(await screen.findByText('You approved this payment.')).toBeOnTheScreen();
  expect(api.approve).toHaveBeenCalledTimes(2);
  expect(looks.mock.calls.length).toBeGreaterThanOrEqual(2);
  expect(asked('eth_signTypedData_v4')).toHaveLength(1);
});

test('what the app says to the site is asked about until it is really sent', async () => {
  let wanted = true;
  const sent: string[] = [];
  let refuse = true;
  const keeper = new Keeper(
    'maple-street.example',
    'r1',
    async (url) => {
      sent.push(url.replace(/.*\//, ''));
      if (url.endsWith('/oauth/token'))
        return {
          ok: true,
          status: 200,
          json: async () => ({ access_token: 'a', refresh_token: 'r', expires_in: 300, token_type: 'Bearer' }),
        };
      return { ok: !refuse, status: refuse ? 401 : 200, json: async () => ({}) };
    },
    async () => void (wanted = wanted && stays),
  );
  let stays = false;
  const { approve } = createClient({ baseUrl: 'https://maple-street.example', fetch: keeper.send });
  const id = '5e1f5e1f-5e1f-4e1f-8e1f-5e1f5e1f5e1f';
  // They leave while the first token is fetched.
  await expect(approve(id, SIGNED, () => wanted)).rejects.toMatchObject({ reason: 'left' });
  expect(sent).toEqual(['token']);
  // They stay, and the site ended the token early: nothing is sent again by itself.
  stays = wanted = true;
  await expect(approve(id, SIGNED, () => wanted)).rejects.toMatchObject({ kind: 'conflict', reason: 'renewed' });
  expect(sent).toEqual(['token', 'approval', 'token']);
  refuse = false;
  await approve(id, SIGNED, () => wanted);
  expect(sent).toEqual(['token', 'approval', 'token', 'approval']);
});

test('swiping back ends an approval before the page is gone', async () => {
  let look = () => {};
  const user = await form();
  const known = payment;
  mockWallet.answers.eth_signTypedData_v4 = () => {
    api.payment = jest.fn(async () => {
      await new Promise<void>((done) => void (look = done));
      return known;
    });
    return SIGNED;
  };
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  await waitFor(() => expect(asked('eth_signTypedData_v4')).toHaveLength(1));
  await waitFor(() => expect(api.payment).toHaveBeenCalled());
  await fireEvent(screen.getByText(payment.account!), 'willDisappear');
  await act(async () => look());
  // The finger let the page come back.
  expect(await screen.findByText(/You left this page, so you haven't approved it/)).toBeOnTheScreen();
  expect(api.approve).not.toHaveBeenCalled();
});

test('a payment page opened while an approval is answered asks again', async () => {
  const settle = noteApproval(api, payment);
  const before = payment;
  let first = () => {};
  const known = api.payment;
  api.payment = jest.fn(async () => {
    await new Promise<void>((done) => void (first = done));
    return before;
  });
  await renderRouter('./src/app', { initialUrl: `/payment/${payment.id}` });
  await waitFor(() => expect(api.payment).toHaveBeenCalled());
  payment = { ...payment, approvals: 3, youApproved: true, state: 'ready', yourStep: 'send' };
  api.payment = known;
  await act(async () => settle('taken'));
  await act(async () => first());
  expect(await screen.findByText('3 of 3 approvals')).toBeOnTheScreen();
});

test('leaving and coming back does not bring an approval to life again', async () => {
  let sign = () => {};
  mockWallet.answers.eth_signTypedData_v4 = (told: Told) => {
    sign = () => mockWallet.say({ messageType: 'response', id: told.id, data: SIGNED });
  };
  const user = await form();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  await waitFor(() => expect(asked('eth_signTypedData_v4')).toHaveLength(1));
  await act(async () => router.push({ pathname: '/group/[id]', params: { id: payment.group.id } }));
  // The wallet answers before the site has said anything new.
  const known = api.payment;
  api.payment = () => new Promise(() => {});
  await act(async () => router.back());
  api.payment = known;
  await act(async () => sign());
  await act(async () => jest.advanceTimersByTimeAsync(100));
  expect(api.approve).not.toHaveBeenCalled();
  expect(screen.getByText(/You left this page, so you haven't approved it/)).toBeOnTheScreen();
});

test('an approval does not settle a trip to the site from before or since', async () => {
  const mark = noteApproval(api, payment);
  mark('unknown');
  jest.mocked(phone.openSheet).mockResolvedValue(null);
  await renderRouter('./src/app', { initialUrl: `/payment/${payment.id}` });
  const user = userEvent.setup();
  await user.press(await screen.findByRole('button', { name: /^Open its page/ }));
  await act(async () => mark('taken'));
  // They may have approved and sent it there.
  payment = { ...payment, approvals: 3, youApproved: true, state: 'ready', yourStep: 'send' };
  await user.press(await screen.findByRole('button', { name: 'Check again' }));
  expect(await screen.findByText(/It has enough approvals. If you haven't sent it yet/)).toBeOnTheScreen();
  expect(screen.queryByRole('button', { name: /^Send/ })).toBeNull();
});

test('a refusal does not hide an earlier approval that may still arrive', async () => {
  api.approve = jest.fn().mockRejectedValueOnce(new ApiError('offline'));
  const user = await form();
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  await user.press(await screen.findByRole('button', { name: 'Back to the payment' }));
  expect(await screen.findByText(/If you just approved it, give it a moment/)).toBeOnTheScreen();
  jest.mocked(api.approve).mockRejectedValueOnce(new ApiError('unknown', undefined, null, 'busy'));
  await user.press(await screen.findByRole('button', { name: 'Approve in the app' }));
  await user.press(await screen.findByRole('button', { name: APPROVE }));
  expect(
    await screen.findByText(/The site is busy, so this try didn't count, though an earlier one may have/),
  ).toBeOnTheScreen();
  await act(async () => router.back());
  expect(await screen.findByText(/If you just approved it, give it a moment/)).toBeOnTheScreen();
});

test('closing the sheet without signing leaves the way in the app', async () => {
  jest.mocked(phone.openSheet).mockResolvedValue(null);
  await renderRouter('./src/app', { initialUrl: `/payment/${payment.id}` });
  const user = userEvent.setup();
  await user.press(await screen.findByRole('button', { name: /^Use another wallet/ }));
  await user.press(await screen.findByRole('button', { name: 'Approve in the app' }));
  expect(await screen.findByRole('button', { name: APPROVE })).toBeOnTheScreen();
});

test('when the site cannot be asked again, the form offers to check', async () => {
  api.approval = jest.fn().mockRejectedValue(new ApiError('conflict', undefined, null, 'public-notice'));
  const user = await form();
  const found = api.payment;
  api.payment = jest.fn().mockRejectedValue(new ApiError('offline'));
  await user.press(screen.getByRole('button', { name: APPROVE }));
  await loads();
  const again = await screen.findByRole('button', { name: 'Check again' });
  expect(screen.queryByRole('button', { name: APPROVE })).toBeNull();
  api.payment = found;
  await user.press(again);
  expect(await screen.findByRole('button', { name: APPROVE })).toBeEnabled();
});

test('a link to the form leads to the payment first', async () => {
  await renderRouter('./src/app', { initialUrl: `/approve/${payment.id}` });
  expect(await screen.findByRole('button', { name: GO })).toBeOnTheScreen();
});
