import { act, screen, userEvent } from '@testing-library/react-native';
import * as SecureStore from 'expo-secure-store';
import { router } from 'expo-router';
import { renderRouter } from 'expo-router/testing-library';

import { ApiError, madeUpApi, type CommunityApi } from '@/api';
import * as phone from '@/phone';

jest.mock('expo-secure-store', () => {
  const kept = new Map<string, string>();
  return {
    getItemAsync: jest.fn(async (key: string) => kept.get(key) ?? null),
    setItemAsync: jest.fn(async (key: string, value: string) => void kept.set(key, value)),
    deleteItemAsync: jest.fn(async (key: string) => void kept.delete(key)),
  };
});
// The made-up community is replaced per test, so that a test can change what it answers.
jest.mock('@/api', () => ({ ...jest.requireActual('@/api'), madeUpApi: jest.fn() }));
jest.mock('@/phone');
jest.mock('expo-font', () => ({ ...jest.requireActual('expo-font'), useFonts: () => [true, null] }));

const SAVED = JSON.stringify({ kind: 'demo', site: 'maple-street.example' });
const KEY = 'localnodes.session';

const { madeUpApi: realMadeUpApi } = jest.requireActual<typeof import('@/api')>('@/api');
let api: CommunityApi;

beforeEach(async () => {
  api = realMadeUpApi({ now: new Date('2027-03-01T12:00:00Z') });
  jest.mocked(madeUpApi).mockImplementation(() => api);
  await SecureStore.deleteItemAsync(KEY);
});

async function open(path = '/', signedIn = true) {
  if (signedIn) await SecureStore.setItemAsync(KEY, SAVED);
  await renderRouter('./src/app', { initialUrl: path });
  return userEvent.setup();
}

async function garden() {
  const [event] = await api.groupEvents((await api.myGroups())[0].id);
  return event;
}

test('signs in, signs up for an event and sees it after going back in', async () => {
  const user = await open('/', false);
  await user.press(await screen.findByRole('button', { name: 'Sign in' }));
  await user.press(await screen.findByText('Maple Street Garden'));
  await user.press(await screen.findByText('Garden work day'));
  expect(await screen.findByText('4 people are going. 8 places left')).toBeOnTheScreen();

  await user.press(screen.getByRole('button', { name: 'Sign up' }));
  expect(await screen.findByText("You're going.")).toBeOnTheScreen();
  expect(screen.getByText('5 people are going. 7 places left')).toBeOnTheScreen();
  expect((await api.event((await garden()).id)).signup.state).toBe('going');

  await user.press(screen.getByRole('button', { name: 'Cancel my sign-up' }));
  expect(await screen.findByRole('button', { name: 'Sign up' })).toBeOnTheScreen();
});

test('shows what the list knew while the event loads, but no way to sign up yet', async () => {
  const user = await open();
  const row = await screen.findByText('Garden work day');
  const load = api.event;
  let finish = () => {};
  api.event = (id) => new Promise((resolve) => (finish = () => resolve(load(id))));
  await user.press(row);
  expect(await screen.findByText('4 people are going. 8 places left')).toBeOnTheScreen();
  expect(screen.queryByRole('button', { name: 'Sign up' })).toBeNull();

  finish();
  expect(await screen.findByRole('button', { name: 'Sign up' })).toBeOnTheScreen();
});

test("never shows a group as an event when a link carries the group's id", async () => {
  const user = await open();
  await user.press(await screen.findByText('Maple Street Garden'));
  await screen.findByText('Community members can see this group');
  const [{ id }] = await api.myGroups();
  await act(async () => router.push(`/event/${id}`));
  expect(await screen.findByText("We can't find this")).toBeOnTheScreen();
});

test('a link straight to an event still leads to Home', async () => {
  const user = await open(`/event/${(await garden()).id}`);
  await screen.findByRole('button', { name: 'Sign up' });
  await user.press(screen.getByRole('link', { name: 'Home' }));
  expect(await screen.findByText('Coming up')).toBeOnTheScreen();
});

test('looks again after a sign-up whose answer was lost', async () => {
  const { id } = await garden();
  const user = await open(`/event/${id}`);
  const real = api.signUp;
  api.signUp = async (event) => {
    await real(event);
    throw new ApiError('offline');
  };
  await user.press(await screen.findByRole('button', { name: 'Sign up' }));
  expect(await screen.findByText("You're going.")).toBeOnTheScreen();
  expect(screen.getByText(/The connection dropped/)).toBeOnTheScreen();
});

test('refuses a community it cannot open and saves nothing', async () => {
  jest.mocked(phone.send).mockResolvedValue({ ok: false, status: 404, json: async () => ({}) });
  const user = await open('/', false);
  const field = await screen.findByLabelText('Community address');
  await user.clear(field);
  await user.type(field, 'other.example');
  await user.press(screen.getByRole('button', { name: 'Sign in' }));
  expect(await screen.findByText(/other.example doesn't offer sign-in from this app/)).toBeOnTheScreen();
  expect(await SecureStore.getItemAsync(KEY)).toBeNull();
});

test('signing out forgets the saved session', async () => {
  const user = await open();
  await user.press(await screen.findByRole('button', { name: 'Sign out' }));
  expect(await screen.findByText('Sign in to your community')).toBeOnTheScreen();
  expect(await SecureStore.getItemAsync(KEY)).toBeNull();
});

test('goes to sign-in when the site says the session is over', async () => {
  api = realMadeUpApi({ signedIn: false });
  await open();
  expect(await screen.findByText('Sign in to your community')).toBeOnTheScreen();
  expect(await SecureStore.getItemAsync(KEY)).toBeNull();
});

test('an event that filled up meanwhile shows as full, not as signed up', async () => {
  const { id } = await garden();
  const full = { ...(await api.event(id)), spotsLeft: 0, signup: { state: 'full' as const, canCancel: false } };
  const user = await open(`/event/${id}`);
  await screen.findByRole('button', { name: 'Sign up' });
  api.signUp = async () => {
    throw new ApiError('conflict');
  };
  api.event = async () => full;
  await user.press(screen.getByRole('button', { name: 'Sign up' }));
  expect(await screen.findByText('This event is full.')).toBeOnTheScreen();
  expect(screen.getByText(/changed while you were looking/)).toBeOnTheScreen();
});

test('offers to load again when offline', async () => {
  const { id } = await garden();
  const real = api.event;
  api.event = async () => {
    throw new ApiError('offline');
  };
  const user = await open(`/event/${id}`);
  const again = await screen.findByRole('button', { name: 'Load again' });
  api.event = real;
  await user.press(again);
  expect(await screen.findByRole('button', { name: 'Sign up' })).toBeOnTheScreen();
});

test('says who can sign up when an event is for group members only', async () => {
  const { id } = await garden();
  const event = await api.event(id);
  api.event = async () => ({ ...event, attendeeCount: null, signup: { state: 'members-only', canCancel: false } });
  await open(`/event/${id}`);
  expect(await screen.findByText(/^Only members of Maple Street Garden can sign up/)).toBeOnTheScreen();
  expect(screen.queryByRole('button', { name: 'Sign up' })).toBeNull();
  // A hidden attendee count leaves only the places.
  expect(screen.getByText('8 places left')).toBeOnTheScreen();
});
