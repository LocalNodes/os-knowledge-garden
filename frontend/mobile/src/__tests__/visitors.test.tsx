import { act, screen, userEvent, waitFor } from '@testing-library/react-native';
import { router } from 'expo-router';
import { renderRouter } from 'expo-router/testing-library';
import * as SecureStore from 'expo-secure-store';

import { ApiError, madeUpApi, type CommunityApi } from '@/api';
import { LIST, readCommunities } from '@/communities';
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
const listed = [
  { site: SITE, name: 'Hillside', about: 'Gardens on the hill', practice: true },
  { site: 'closed.example', name: 'Closed', about: '', practice: false },
  { site: 'old.example', name: 'Old', about: '', practice: false },
];

/** A stand-in for the site. It shows visitors what the made-up community has, and lets Alice in with a token. */
let community: CommunityApi;
let asked: { path: string; authorization?: string }[];
let list: () => unknown;
/** Never starts over: two sign-ins with the same secrets would count as one. */
let made = 0;
beforeEach(() => {
  kept.clear();
  asked = [];
  list = () => ({ communities: listed });
  community = madeUpApi({ now: new Date('2027-03-01T12:00:00Z') });
  phone.randomness.bytes = (size) => new Uint8Array(size).fill(++made);
  phone.randomness.sha256 = async (text) => `hash/of+${text}==`;
  jest
    .mocked(phone.openSheet)
    .mockReset()
    .mockImplementation(
      async (url) => `localnodes://sign-in?code=c&state=${new URLSearchParams(url.split('?')[1]).get('state')}`,
    );
  jest.mocked(phone.send).mockImplementation(async (url, { method, headers }) => {
    const answer = (status: number, data: unknown = {}) => ({ ok: status < 300, status, json: async () => data });
    if (url === LIST) return answer(200, list());
    const { host, pathname } = new URL(url);
    asked.push({ path: `${method} ${pathname}`, authorization: headers.Authorization });
    const path = pathname.replace('/api/app/v1', '');
    if (host === 'old.example') return answer(404);
    if (path === '/sign-out') return answer(400);
    if (path === '/community') return answer(200, { name: 'Hillside', visitors: host === SITE });
    if (path === '/oauth/token') return answer(200, { access_token: 'a', refresh_token: 'r', expires_in: 900 });
    const member = headers.Authorization === 'Bearer a';
    const [, kind, id, rest] = path.split('/');
    try {
      if (path === '/feed') return answer(200, await community.feed());
      if (kind === 'find') {
        const found = { groups: community.findGroups, events: community.findEvents, topics: community.findTopics };
        return answer(200, await found[id as keyof typeof found]({}));
      }
      if (kind === 'groups' && id && !rest) {
        const group = await community.group(id);
        return answer(200, { ...group, membership: 'none', join: 'open', canLeave: false });
      }
      if (rest === 'events') return answer(200, await community.groupEvents(id));
      if (rest === 'topics' || rest === 'posts' || rest === 'comments') return answer(200, { items: [], next: null });
      if (kind === 'events' && id) {
        const event = await community.event(id);
        return answer(
          200,
          member ? event : { ...event, canComment: false, signup: { state: 'sign-in', canCancel: false } },
        );
      }
      if (member && path === '/me') return answer(200, { id: '1', name: 'Alice' });
      if (member && path === '/create') return answer(200, { group: null, places: [], topicTypes: [] });
      if (member) return answer(rest ? 404 : 200, []);
    } catch (error) {
      if (error instanceof ApiError) return answer(404);
      throw error;
    }
    return answer(401);
  });
});

const open = async (path = '/') => {
  await renderRouter('./src/app', { initialUrl: path });
  return userEvent.setup();
};
const visit = async () => {
  const user = await open();
  await user.press(await screen.findByText('Hillside'));
  await screen.findByText('Latest');
  return user;
};

test('opens a community from the list without signing in, and comes back to it', async () => {
  const user = await open();
  expect(await screen.findByText('Gardens on the hill')).toBeOnTheScreen();
  expect(screen.getByText('garden.example. For practice')).toBeOnTheScreen();
  await user.press(screen.getByText('Hillside'));
  expect(await screen.findByText('Sign in to take part')).toBeOnTheScreen();
  expect(await screen.findByText('Garden work day')).toBeOnTheScreen();
  expect(screen.queryByText('Write a post')).toBeNull();
  expect(JSON.parse(kept.get(SESSION)!)).toEqual({ kind: 'visit', site: SITE });

  // What needs a member is never asked, and nothing says who is asking.
  const calls = asked.map(({ path }) => path);
  for (const path of ['/me', '/groups', '/events', '/votes', '/payments', '/create'])
    expect(calls).not.toContain(`GET /api/app/v1${path}`);
  expect(asked.every(({ authorization }) => authorization === undefined)).toBe(true);

  await act(async () => router.navigate('/you'));
  await user.press(await screen.findByRole('button', { name: 'Choose another community' }));
  expect(await screen.findByText('Choose a community')).toBeOnTheScreen();
  expect(kept.has(SESSION)).toBe(false);
});

test('signing in to join leads back to the same group, as a member', async () => {
  const user = await visit();
  const [group] = (await community.findGroups({})).items;
  await act(async () => router.push(`/group/${group.id}`));
  await user.press(await screen.findByRole('button', { name: 'Sign in to join' }));
  expect(await screen.findByText(`Sign in to ${SITE}`)).toBeOnTheScreen();
  await user.press(screen.getByRole('button', { name: 'Sign in' }));
  expect(await screen.findByRole('button', { name: 'Join this group' })).toBeOnTheScreen();
  expect(screen.getByText(group.title)).toBeOnTheScreen();
  expect(JSON.parse(kept.get(SESSION)!)).toEqual({ kind: 'site', site: SITE, refresh: 'r' });
});

test('an event asks a visitor to sign in, for a place and for a comment', async () => {
  await visit();
  const [event] = (await community.findEvents({})).items;
  await act(async () => router.push(`/event/${event.id}`));
  expect(await screen.findByRole('button', { name: 'Sign in to take part' })).toBeOnTheScreen();
  expect(await screen.findByRole('button', { name: 'Sign in to comment' })).toBeOnTheScreen();
  expect(screen.queryByRole('button', { name: 'Sign up' })).toBeNull();
});

test('what a visitor may not see looks like what is not there, and both offer signing in', async () => {
  const user = await visit();
  for (const path of ['/group/00000000-0000-4000-8000-000000000000', '/vote/00000000-0000-4000-8000-000000000000']) {
    await act(async () => router.push(path as '/'));
    expect(await screen.findByText('It may be for members only. Sign in to find out.')).toBeOnTheScreen();
  }
  // Nobody was signed in, so nobody is signed out.
  expect(JSON.parse(kept.get(SESSION)!)).toEqual({ kind: 'visit', site: SITE });
  await act(async () => router.dismissAll());
  await act(async () => router.navigate('/new'));
  await user.press(await screen.findByRole('button', { name: 'Sign in' }));
  expect(await screen.findByText(`Sign in to ${SITE}`)).toBeOnTheScreen();
});

test('a community without visitors asks to sign in, and one without the app says so', async () => {
  const user = await open();
  await user.press(await screen.findByText('Old'));
  expect(await screen.findByText(/old.example isn't open in the app yet/)).toBeOnTheScreen();
  await user.press(screen.getByText('Closed'));
  expect(await screen.findByText('Sign in to closed.example')).toBeOnTheScreen();
  expect(kept.has(SESSION)).toBe(false);
  await user.press(screen.getByRole('button', { name: 'Sign in' }));
  expect(await screen.findByText('Latest')).toBeOnTheScreen();
});

test('the sign-in page is for the community that was chosen, also when the phone keeps nothing', async () => {
  kept.set('localnodes.last-site', 'earlier.example');
  const user = await open();
  await screen.findByText('Closed');
  jest.mocked(SecureStore.setItemAsync).mockRejectedValueOnce(new Error('full'));
  await user.press(screen.getByText('Closed'));
  expect(await screen.findByText('Sign in to closed.example')).toBeOnTheScreen();
});

test('whatever a site says, a visitor gets no way to act', async () => {
  const answerNow = jest.mocked(phone.send).getMockImplementation()!;
  jest.mocked(phone.send).mockImplementation(async (url, init) => {
    const answer = await answerNow(url, init);
    const event = url.includes('/events/') && !url.endsWith('/comments');
    return event
      ? {
          ...answer,
          json: async () => ({
            ...((await answer.json()) as object),
            canComment: true,
            signup: { state: 'open', canCancel: false },
          }),
        }
      : answer;
  });
  await visit();
  const [event] = (await community.findEvents({})).items;
  await act(async () => router.push(`/event/${event.id}`));
  expect(await screen.findByRole('button', { name: 'Sign in to take part' })).toBeOnTheScreen();
  expect(await screen.findByRole('button', { name: 'Sign in to comment' })).toBeOnTheScreen();
  expect(screen.queryByLabelText('Add a comment')).toBeNull();
});

test('a community whose answers make no sense can be left, also after a restart', async () => {
  kept.set(SESSION, JSON.stringify({ kind: 'visit', site: SITE }));
  const answerNow = jest.mocked(phone.send).getMockImplementation()!;
  jest.mocked(phone.send).mockImplementation(async (url, init) => {
    const answer = await answerNow(url, init);
    return url.includes('/find/events')
      ? { ...answer, json: async () => ({ items: [{ id: 3 }], next: null }) }
      : answer;
  });
  const quiet = jest.spyOn(console, 'error').mockImplementation(() => {});
  const user = await open();
  expect(await screen.findByText("This page didn't work")).toBeOnTheScreen();
  await user.press(screen.getByRole('button', { name: 'Choose another community' }));
  expect(await screen.findByText('Choose a community')).toBeOnTheScreen();
  expect(kept.has(SESSION)).toBe(false);
  quiet.mockRestore();
});

test('a late answer of one community never takes the place of another', async () => {
  const user = await open();
  const answerNow = jest.mocked(phone.send).getMockImplementation()!;
  let late: (() => void) | null = null;
  jest.mocked(phone.send).mockImplementation(async (url, init) => {
    if (url.endsWith('/oauth/token')) await new Promise<void>((done) => (late = done));
    return answerNow(url, init);
  });
  await user.press(await screen.findByText('Closed'));
  await user.press(await screen.findByRole('button', { name: 'Sign in' }));
  await waitFor(() => expect(late).not.toBeNull());
  await act(async () => router.back());
  await user.press(await screen.findByText('Hillside'));
  await screen.findByText('Latest');
  await act(async () => late!());
  expect(JSON.parse(kept.get(SESSION)!)).toEqual({ kind: 'visit', site: SITE });
});

test('without the list, an address still opens a community', async () => {
  list = () => 'nonsense';
  const user = await open();
  expect(await screen.findByText("We couldn't load the list of communities.")).toBeOnTheScreen();
  await user.type(screen.getByLabelText('Community address'), `https://${SITE}/stream`);
  await user.press(screen.getByRole('button', { name: 'Open' }));
  expect(await screen.findByText('Latest')).toBeOnTheScreen();
});

test('takes only what it can use from the list', () => {
  expect(
    readCommunities({
      communities: [
        { site: 'a.example', name: ' A\n community ', about: 3, practice: 'yes', picture: 'later' },
        { site: 'a.example', name: 'Twice' },
        { site: 'https://evil.example/x', name: 'B' },
        null,
        { site: 'c.example' },
      ],
    }),
  ).toEqual([
    { site: 'a.example', name: 'A community', about: '', practice: false },
    { site: 'c.example', name: 'c.example', about: '', practice: false },
  ]);
  expect(() => readCommunities({})).toThrow(ApiError);
});
