import { act, screen, userEvent, waitFor } from '@testing-library/react-native';
import * as SecureStore from 'expo-secure-store';
import { router } from 'expo-router';
import { renderRouter } from 'expo-router/testing-library';
import { AppState, Dimensions } from 'react-native';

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
  let made = 0;
  jest.mocked(phone.openSheet).mockReset();
  jest.mocked(phone.newId).mockImplementation(() => `9d1f3c44-2b1e-4c55-8a77-0d3e5f6a7f0${++made}`);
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
  await user.press(await screen.findByText('Maple Street'));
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
  const user = await open('/you');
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
  // The list couldn't be loaded either, so the address is asked for at once.
  await user.type(await screen.findByLabelText('Community address'), 'other.example');
  await user.press(screen.getByRole('button', { name: 'Open' }));
  expect(await screen.findByText(/other.example isn't open in the app yet/)).toBeOnTheScreen();
  expect(await SecureStore.getItemAsync(KEY)).toBeNull();
});

test('signing out forgets the saved session', async () => {
  const user = await open('/you');
  await user.press(await screen.findByRole('button', { name: 'Sign out' }));
  expect(await screen.findByText('Choose a community')).toBeOnTheScreen();
  expect(await SecureStore.getItemAsync(KEY)).toBeNull();
});

test('goes to sign-in when the site says the session is over', async () => {
  api = realMadeUpApi({ signedIn: false });
  await open();
  expect(await screen.findByText('Choose a community')).toBeOnTheScreen();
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

test('the feed shows what is new, and more of it on request', async () => {
  const user = await open();
  expect(await screen.findByText('What should go in the north bed?')).toBeOnTheScreen();
  expect(screen.getByText(/^Bo Lindqvist, .*4 comments$/)).toBeOnTheScreen();
  expect(screen.queryByText(/carried chairs/)).toBeNull();
  await user.press(screen.getByRole('button', { name: 'Show more' }));
  expect(await screen.findByText(/carried chairs/)).toBeOnTheScreen();
  expect(screen.getByText('What should go in the north bed?')).toBeOnTheScreen();
  expect(screen.queryByRole('button', { name: 'Show more' })).toBeNull();
});

test('a community without a feed yet still shows the rest of Home', async () => {
  api.feed = async () => {
    throw new ApiError('not-found');
  };
  await open();
  expect(await screen.findByText(/doesn't show what's new here yet/)).toBeOnTheScreen();
  expect(screen.getByText('Garden work day')).toBeOnTheScreen();
});

test('goes on past a part of a list that came back empty', async () => {
  const real = api.findTopics;
  api.findTopics = async ({ words, after }) =>
    after ? real({ words, after: after === 'start' ? undefined : after }) : { items: [], next: 'start' };
  const user = await open('/find');
  await user.press(await screen.findByRole('tab', { name: 'Topics' }));
  expect(await screen.findByText('Who has the long ladder?')).toBeOnTheScreen();
});

test('finds a group, joins it, and leaves it again', async () => {
  const user = await open('/find');
  expect(await screen.findByText('Street Kitchen')).toBeOnTheScreen();
  await user.type(screen.getByLabelText('Search this community'), 'repair');
  await waitFor(() => expect(screen.queryByText('Street Kitchen')).toBeNull());
  await user.press(screen.getByText('Repair Evenings'));
  await user.press(await screen.findByRole('button', { name: 'Join this group' }));
  expect(await screen.findByText("16 members, and you're one of them")).toBeOnTheScreen();
  expect(await screen.findByText('Start a topic')).toBeOnTheScreen();

  await user.press(screen.getByRole('button', { name: 'Leave this group' }));
  await user.press(screen.getByRole('button', { name: 'Leave' }));
  expect(await screen.findByRole('button', { name: 'Join this group' })).toBeOnTheScreen();
  expect(screen.queryByText('Start a topic')).toBeNull();
});

test('says so when an organizer has to let you in', async () => {
  const [kitchen] = (await api.findGroups({ words: 'kitchen' })).items;
  await open(`/group/${kitchen.id}`);
  expect(await screen.findByText(/An organizer lets people in/)).toBeOnTheScreen();
  expect(screen.queryByRole('button', { name: 'Join this group' })).toBeNull();
});

test('starts a topic from a group, once, even when the first answer is lost', async () => {
  const [group] = await api.myGroups();
  const real = api.createTopic;
  let lost = false;
  api.createTopic = async (topic) => {
    const created = await real(topic);
    if (lost) return created;
    lost = true;
    throw new ApiError('offline');
  };
  const user = await open(`/new/topic?group=${group.id}`);
  await user.press(await screen.findByRole('button', { name: 'Add topic' }));
  expect(await screen.findByText('Give your topic a title.')).toBeOnTheScreen();
  await user.type(screen.getByLabelText('Title'), 'Frost tonight');
  await user.type(screen.getByLabelText('What do you want to say?'), 'Cover the beans.');
  await user.press(screen.getByRole('button', { name: 'Add topic' }));
  expect(await screen.findByText(/won't be added twice/)).toBeOnTheScreen();
  await user.press(screen.getByRole('button', { name: 'Add topic' }));
  expect(await screen.findByText('Ana Reyes, just now')).toBeOnTheScreen();
  const { items } = await api.groupTopics(group.id);
  expect(items.filter(({ title }) => title === 'Frost tonight')).toHaveLength(1);
});

test('what someone wrote is still there after leaving the form', async () => {
  const user = await open('/new/topic');
  await user.type(await screen.findByLabelText('Title'), 'Half a thought');
  await act(async () => router.replace('/'));
  await screen.findByText('Latest');
  await act(async () => router.navigate('/new/topic'));
  expect(await screen.findByDisplayValue('Half a thought')).toBeOnTheScreen();
});

test('plans an event for the whole community', async () => {
  // The form offers tomorrow, so this community has to live today.
  api = realMadeUpApi();
  const sent = jest.spyOn(api, 'createEvent');
  const user = await open('/new');
  await user.press(await screen.findByText('Event'));
  await user.type(await screen.findByLabelText('Name'), 'Film night');
  await user.type(screen.getByLabelText('What will happen?'), 'We vote on the film at the door.');
  await user.press(screen.getByRole('button', { name: 'Add event' }));
  expect(await screen.findByRole('button', { name: 'Sign up' })).toBeOnTheScreen();
  const [event] = sent.mock.calls[0];
  expect(event).toMatchObject({ title: 'Film night', groupId: null, visibility: 'community', location: null });
  expect(Date.parse(event.endsAt) - Date.parse(event.startsAt)).toBe(2 * 3_600_000);
});

test("starts a group, and shows the site's own words when it refuses something", async () => {
  const real = api.createGroup;
  api.createGroup = async () => {
    throw new ApiError('invalid', 'That name is taken.', 'title');
  };
  const user = await open('/new/group');
  await user.type(await screen.findByLabelText('Name'), 'Night Owls');
  await user.type(screen.getByLabelText('What is it for?'), 'Watching the sky.');
  await user.press(screen.getByRole('radio', { name: 'Only people you invite' }));
  await user.press(screen.getByRole('button', { name: 'Start group' }));
  expect(await screen.findByText('That name is taken.')).toBeOnTheScreen();
  api.createGroup = real;
  await user.press(screen.getByRole('button', { name: 'Start group' }));
  expect(await screen.findByText("1 member, and you're one of them")).toBeOnTheScreen();
  expect(await api.myGroups()).toHaveLength(3);
});

test("a group's name opens the group, from the feed, a topic and an event", async () => {
  const user = await open();
  await user.press((await screen.findAllByRole('link', { name: 'Maple Street Garden' }))[0]);
  expect(await screen.findByText('Community members can see this group')).toBeOnTheScreen();
  const [topic] = (await api.findTopics({ words: 'ladder' })).items;
  for (const path of [`/topic/${topic.id}`, `/event/${(await garden()).id}`] as const) {
    await act(async () => router.navigate(path as '/topic/[id]'));
    const name = path.startsWith('/topic') ? 'Tool Library Crew' : 'Maple Street Garden';
    await user.press(await screen.findByRole('link', { name }));
    expect(await screen.findByText(/, and you're one of them/)).toBeOnTheScreen();
  }
});

test('reads the comments on a topic, answers one and adds another, once each', async () => {
  const [topic] = (await api.findTopics({ words: 'north bed' })).items;
  const user = await open(`/topic/${topic.id}`);
  expect(await screen.findByText('Three hours is little even for garlic. Spinach?')).toBeOnTheScreen();
  await user.press(screen.getByRole('button', { name: 'Reply to Idris Kaya' }));
  await user.type(screen.getByLabelText('Reply to Idris Kaya'), 'Good idea.');
  const real = api.addComment;
  api.addComment = async (...args) => {
    await real(...args);
    throw new ApiError('offline');
  };
  await user.press(screen.getByRole('button', { name: 'Reply' }));
  expect(await screen.findByText(/won't be added twice/)).toBeOnTheScreen();
  api.addComment = real;
  await user.press(screen.getByRole('button', { name: 'Reply' }));
  expect(await screen.findByText('Good idea.')).toBeOnTheScreen();

  await user.type(screen.getByLabelText('Add a comment'), 'Settled then.');
  await user.press(screen.getByRole('button', { name: 'Send comment' }));
  expect(await screen.findByText('Settled then.')).toBeOnTheScreen();
  expect(screen.getByLabelText('Add a comment')).toHaveDisplayValue('');
  const { items } = await api.comments('topics', topic.id);
  expect(items.map(({ text }) => text).slice(4)).toEqual(['Good idea.', 'Settled then.']);
  expect(items[4].replyTo).toBe(items[1].id);
});

test('a post opens with its comments, which take no answers', async () => {
  const user = await open();
  await user.press(await screen.findByText(/The gate was left open/));
  expect(await screen.findByText('That was me, sorry. It sticks in the cold.')).toBeOnTheScreen();
  expect(screen.queryByRole('button', { name: /^Reply/ })).toBeNull();
  await user.type(screen.getByLabelText('Add a comment'), 'I will oil it.');
  await user.press(screen.getByRole('button', { name: 'Send comment' }));
  expect(await screen.findByText('I will oil it.')).toBeOnTheScreen();
});

test('someone outside the group reads along without a place to write', async () => {
  const [topic] = (await api.findTopics({ words: 'spare' })).items;
  await open(`/topic/${topic.id}`);
  expect(await screen.findByText('I have two lamp sockets.')).toBeOnTheScreen();
  expect(screen.getByText("You can't comment here.")).toBeOnTheScreen();
  expect(screen.queryByLabelText('Add a comment')).toBeNull();
});

test('writes a post in a group', async () => {
  const [group] = await api.myGroups();
  const user = await open(`/new/post?group=${group.id}`);
  await user.type(await screen.findByLabelText('What do you want to share?'), 'The first snowdrops are up.');
  await user.press(screen.getByRole('button', { name: 'Share post' }));
  expect(await screen.findByText('Nobody has said anything yet.')).toBeOnTheScreen();
  expect((await api.groupPosts(group.id)).items[0]).toMatchObject({ text: 'The first snowdrops are up.' });
});

test('a vote waiting for you stands on Home and says what it pays, to whom, and what is still needed', async () => {
  const user = await open();
  expect(await screen.findByText('Waiting for your vote')).toBeOnTheScreen();
  expect(screen.queryByText('Open the garden on Wednesdays too')).toBeNull();
  await user.press(screen.getByText('Buy a second water barrel'));
  expect(await screen.findByText('Pays 0.05 ETH to Mina Osei')).toBeOnTheScreen();
  expect(screen.getByText(/^0x5e1f.*a001$/)).toBeOnTheScreen();
  expect(screen.getByText(/practice money/)).toBeOnTheScreen();
  expect(screen.getByText('5 votes so far. It needs at least 8')).toBeOnTheScreen();
  expect(await screen.findByText(/You can only vote in a real community/)).toBeOnTheScreen();
  // The made-up community has no site to vote on.
  expect(screen.queryByRole('button', { name: /^Vote on/ })).toBeNull();
});

const onSite = (page: string) => {
  const load = api.vote;
  const answer = { page } as Partial<Awaited<ReturnType<typeof load>>>;
  api.vote = async (id) => ({ ...(await load(id)), ...answer });
  return answer;
};
/** The phone comes back to the app. */
let wake: () => void;
beforeEach(() => {
  const listeners = new Set<(state: 'active') => void>();
  jest.spyOn(AppState, 'addEventListener').mockImplementation((_, listener) => {
    listeners.add(listener);
    return { remove: () => void listeners.delete(listener) } as ReturnType<typeof AppState.addEventListener>;
  });
  wake = () => listeners.forEach((listener) => listener('active'));
});
const VOTE_PAGE = 'https://maple-street.example/group/1/votes/3?sheet=1';

test("voting opens this community's page in the sheet, and counts only once the site has it", async () => {
  const answer = onSite('/group/1/votes/3');
  const [{ id }] = await api.openVotes();
  const user = await open(`/vote/${id}`);

  // Closed by hand, or signed in there as someone else.
  jest.mocked(phone.openSheet).mockResolvedValue(null);
  await user.press(await screen.findByRole('button', { name: /^Vote\. / }));
  expect(await screen.findByText(/We don't see your vote yet/)).toBeOnTheScreen();
  expect(phone.openSheet).toHaveBeenLastCalledWith(VOTE_PAGE, 'localnodes://back');

  jest.mocked(phone.openSheet).mockImplementation(async () => {
    Object.assign(answer, { yourVote: 'against', needsVote: false });
    return 'localnodes://back';
  });
  await user.press(screen.getByRole('button', { name: /^Vote\. / }));
  expect(await screen.findByText(/You voted Against\. You can change it/)).toBeOnTheScreen();
  expect(screen.queryByText(/pull down to look again/)).toBeNull();
  expect(phone.openSheet).toHaveBeenCalledTimes(2);
});

test('a vote seen only later settles the doubt for good', async () => {
  const answer = onSite('/group/1/votes/3');
  answer.yourVote = 'for';
  const [{ id }] = await api.openVotes();
  const user = await open(`/vote/${id}`);
  jest.mocked(phone.openSheet).mockResolvedValue(null);
  await user.press(await screen.findByRole('button', { name: /^Change your vote\. / }));
  expect(await screen.findByText(/If you just changed it/)).toBeOnTheScreen();

  answer.yourVote = 'against';
  await act(async () => wake());
  expect(await screen.findByText(/You voted Against/)).toBeOnTheScreen();
  expect(screen.queryByText(/If you just changed it/)).toBeNull();

  // Changed back on another phone.
  answer.yourVote = 'for';
  await act(async () => wake());
  expect(await screen.findByText(/You voted For/)).toBeOnTheScreen();
  expect(screen.queryByText(/If you just changed it/)).toBeNull();
});

test('a look that hangs after voting blocks nothing, and its late answer replaces nothing', async () => {
  onSite('/group/1/votes/3');
  const [{ id }] = await api.openVotes();
  const user = await open(`/vote/${id}`);
  const old = await api.vote(id);
  let answerOld = () => {};
  jest.mocked(phone.openSheet).mockImplementation(async () => {
    api.vote = () => new Promise((resolve) => (answerOld = () => resolve(old)));
    return null;
  });
  await user.press(await screen.findByRole('button', { name: /^Vote\. / }));
  expect(await screen.findByText('Checking your vote…')).toBeOnTheScreen();
  expect(screen.queryByText(/We don't see your vote yet/)).toBeNull();
  expect(screen.getByRole('button', { name: /^Vote\. / })).toBeEnabled();
  api.vote = async () => old;
  await act(async () => wake());
  expect(await screen.findByText(/We don't see your vote yet/)).toBeOnTheScreen();
  expect(screen.getByRole('button', { name: /^Vote\. / })).toBeEnabled();

  api.vote = async () => ({ ...old, yourVote: 'against', needsVote: false });
  await act(async () => wake());
  await act(async () => answerOld());
  expect(await screen.findByText(/You voted Against/)).toBeOnTheScreen();
});

test('an old vote is not shown as confirmed while the new one is unchecked', async () => {
  const answer = onSite('/group/1/votes/3');
  answer.yourVote = 'for';
  const [{ id }] = await api.openVotes();
  const user = await open(`/vote/${id}`);
  expect(await screen.findByText('For (your vote)')).toBeOnTheScreen();
  const load = api.vote;
  jest.mocked(phone.openSheet).mockImplementation(async () => {
    api.vote = async () => Promise.reject(new ApiError('offline'));
    return null;
  });
  await user.press(screen.getByRole('button', { name: /^Change your vote\. / }));
  expect(await screen.findByText(/We couldn't check your vote. Last we knew, it was For/)).toBeOnTheScreen();
  expect(screen.queryByText(/You voted For/)).toBeNull();
  expect(screen.queryByText('For (your vote)')).toBeNull();

  answer.yourVote = 'against';
  api.vote = load;
  await act(async () => wake());
  expect(await screen.findByText(/You voted Against\. You can change it/)).toBeOnTheScreen();
  expect(screen.getByText('Against (your vote)')).toBeOnTheScreen();
});

test('coming back by the link waits for the site before it doubts the vote', async () => {
  onSite('/group/1/votes/3');
  const [{ id }] = await api.openVotes();
  const user = await open(`/vote/${id}`);
  const old = await api.vote(id);
  const answers: (() => void)[] = [];
  jest.mocked(phone.openSheet).mockImplementation(async () => {
    api.vote = () => new Promise((resolve) => answers.push(() => resolve({ ...old })));
    return null;
  });
  await user.press(await screen.findByRole('button', { name: /^Vote\. / }));
  await act(async () => router.push('/back'));
  await waitFor(() => expect(answers).toHaveLength(2));
  expect(await screen.findByText('Checking your vote…')).toBeOnTheScreen();
  await act(async () => answers[1]());
  expect(await screen.findByText(/We don't see your vote yet/)).toBeOnTheScreen();
});

test('a second try that never opens leaves the first one unchecked', async () => {
  const answer = onSite('/group/1/votes/3');
  answer.yourVote = 'for';
  const [{ id }] = await api.openVotes();
  const user = await open(`/vote/${id}`);
  jest.mocked(phone.openSheet).mockImplementationOnce(async () => {
    api.vote = async () => Promise.reject(new ApiError('offline'));
    return null;
  });
  await user.press(await screen.findByRole('button', { name: /^Change your vote\. / }));
  expect(await screen.findByText(/We couldn't check your vote/)).toBeOnTheScreen();
  jest.mocked(phone.openSheet).mockRejectedValue(new Error('no browser'));
  await user.press(screen.getByRole('button', { name: /^Change your vote\. / }));
  expect(await screen.findByText(/We couldn't open the page/)).toBeOnTheScreen();
  expect(screen.getByText(/We couldn't check your vote/)).toBeOnTheScreen();
  expect(screen.queryByText(/You voted For/)).toBeNull();
});

test('turning the phone keeps what is known about a vote just tried', async () => {
  onSite('/group/1/votes/3');
  const [{ id }] = await api.openVotes();
  const user = await open(`/vote/${id}`);
  jest.mocked(phone.openSheet).mockResolvedValue(null);
  await user.press(await screen.findByRole('button', { name: /^Vote\. / }));
  expect(await screen.findByText(/We don't see your vote yet/)).toBeOnTheScreen();
  const size = Dimensions.get('window');
  await act(async () => Dimensions.set({ window: { ...size, width: 844, height: 390 } }));
  expect(screen.getByText(/We don't see your vote yet/)).toBeOnTheScreen();
  await act(async () => Dimensions.set({ window: size }));
});

test('a late answer to an ended sign-in never ends the one after it', async () => {
  onSite('/group/1/votes/3');
  const [{ id, group }] = await api.openVotes();
  const user = await open('/you');
  await act(async () => router.push(`/vote/${id}`));
  await screen.findByRole('button', { name: /^Vote\. / });
  await act(async () => router.push(`/group/${group.id}`));
  let refuse = () => {};
  const load = api.vote;
  api.vote = () => new Promise((_, reject) => (refuse = () => reject(new ApiError('signed-out'))));
  await act(async () => wake());
  api.vote = load;

  await act(async () => router.dismissAll());
  await user.press(await screen.findByRole('button', { name: 'Sign out' }));
  await user.press(await screen.findByText('Maple Street'));
  expect(await screen.findByText('Latest')).toBeOnTheScreen();
  await act(async () => refuse());
  expect(screen.getByText('Latest')).toBeOnTheScreen();
  expect(await SecureStore.getItemAsync(KEY)).toBe(SAVED);
});

test('a page that will not open says so', async () => {
  onSite('/group/1/votes/3');
  const [{ id }] = await api.openVotes();
  const user = await open(`/vote/${id}`);
  jest.mocked(phone.openSheet).mockRejectedValue(new Error('no browser'));
  await user.press(await screen.findByRole('button', { name: /^Vote\. / }));
  expect(await screen.findByText(/We couldn't open the page of maple-street.example/)).toBeOnTheScreen();
  expect(screen.getByRole('button', { name: /^Vote\. / })).toBeEnabled();
});

test.each(['//evil.example/3', '/\\evil.example', 'https://evil.example/3', '/votes/3?choice=for', '.evil.example/3'])(
  'never opens %s to vote',
  async (page) => {
    onSite(page);
    const [{ id }] = await api.openVotes();
    await open(`/vote/${id}`);
    expect(await screen.findByText(/You can only vote in a real community/)).toBeOnTheScreen();
    expect(screen.queryByRole('button', { name: /^Vote/ })).toBeNull();
  },
);

test('someone without a wallet links one in the same sheet', async () => {
  const answer = onSite('/group/1/votes/3');
  answer.standing = 'no-wallet';
  const [{ id }] = await api.openVotes();
  const user = await open(`/vote/${id}`);
  jest.mocked(phone.openSheet).mockImplementation(async () => {
    answer.standing = 'can';
    return null;
  });
  await user.press(await screen.findByRole('button', { name: 'Link a wallet' }));
  expect(await screen.findByRole('button', { name: /^Vote\. / })).toBeOnTheScreen();
  expect(screen.queryByText(/We don't see your vote yet/)).toBeNull();
  expect(phone.openSheet).toHaveBeenLastCalledWith(VOTE_PAGE, 'localnodes://back');
});

test('the way back from the sheet only leads to the page before it', async () => {
  const [{ id }] = await api.openVotes();
  await open(`/vote/${id}`);
  await screen.findByText(/You can only vote/);
  await act(async () => router.push('/back'));
  expect(await screen.findByText(/You can only vote/)).toBeOnTheScreen();
});

test('the way back leads to Home when the app was closed meanwhile', async () => {
  await open('/back');
  expect(await screen.findByText('Latest')).toBeOnTheScreen();
});

test('a group shows how its votes ended, and one that does not vote has no such part', async () => {
  const [{ id }, tools] = await api.myGroups();
  await open(`/group/${id}`);
  expect(await screen.findByText('Passed and paid')).toBeOnTheScreen();
  expect(screen.getByText("Didn't pass")).toBeOnTheScreen();
  await act(async () => router.push(`/group/${tools.id}`));
  expect(await screen.findByText('Sharpening evening')).toBeOnTheScreen();
  expect(screen.queryByText('Votes')).toBeNull();
});

test('a site without votes still shows Home', async () => {
  api.openVotes = async () => {
    throw new ApiError('not-found');
  };
  await open();
  expect(await screen.findByText('Latest')).toBeOnTheScreen();
  expect(screen.queryByText('Waiting for your vote')).toBeNull();
});

test('a payment waiting for you stands on Home and says what it pays, to whom, and who approved', async () => {
  const user = await open();
  expect(await screen.findByText('Payments waiting for you')).toBeOnTheScreen();
  await user.press(screen.getByText('Two loads of compost'));
  expect(await screen.findByText('Pays 0.03 ETH to Idris Kaya')).toBeOnTheScreen();
  expect(await screen.findByText(/^0x5e1f.*c001$/)).toBeOnTheScreen();
  expect(screen.getByText('2 of 3 approvals')).toBeOnTheScreen();
  expect(await screen.findByText('Ana Reyes (you)')).toBeOnTheScreen();
  expect(screen.getAllByText("Hasn't approved")).toHaveLength(2);
  expect(screen.getByText(/You can only approve this in a real community/)).toBeOnTheScreen();
});

test("approving opens the payment's own page in the sheet, and counts only once the site has it", async () => {
  const load = api.payment;
  let answer = {};
  api.payment = async (id) => ({ ...(await load(id)), page: '/group/1/treasury/7', ...answer });
  const [{ id }] = await api.waitingPayments();
  const user = await open(`/payment/${id}`);
  jest.mocked(phone.openSheet).mockResolvedValue(null);
  await user.press(await screen.findByRole('button', { name: /^Approve\. / }));
  expect(await screen.findByText(/The site doesn't show your approval/)).toBeOnTheScreen();
  expect(phone.openSheet).toHaveBeenLastCalledWith(
    'https://maple-street.example/group/1/treasury/7?sheet=1',
    'localnodes://back',
  );

  jest.mocked(phone.openSheet).mockImplementation(async () => {
    answer = { state: 'ready', approvals: 3, youApproved: true, yourStep: 'send' };
    return 'localnodes://back';
  });
  expect(screen.queryByRole('button', { name: /^Approve/ })).toBeNull();
  await user.press(screen.getByRole('button', { name: /^Open its page/ }));
  expect(await screen.findByText('Approved and ready to send.')).toBeOnTheScreen();
  expect(screen.queryByText(/The site doesn't show/)).toBeNull();
  // It may have been sent on the same trip, with the site still recording that.
  expect(screen.getByText(/If you haven't sent it yet, you can on its page/)).toBeOnTheScreen();
  expect(screen.queryByRole('button', { name: /^Send/ })).toBeNull();

  jest.mocked(phone.openSheet).mockImplementation(async () => {
    answer = { state: 'unconfirmed', approvals: 3, youApproved: true, yourStep: null };
    return null;
  });
  await user.press(screen.getByRole('button', { name: /^Open its page/ }));
  expect(await screen.findByText("Couldn't confirm whether it went out.")).toBeOnTheScreen();
  expect(screen.getByText('Was to pay 0.03 ETH to Idris Kaya')).toBeOnTheScreen();
  expect(screen.queryByText(/^Paid/)).toBeNull();
  expect(screen.queryByRole('button', { name: /^Send/ })).toBeNull();
});

/** The first payment of the made-up community as the site has it now. */
async function toSend() {
  const load = api.payment;
  const answer: Partial<Awaited<ReturnType<typeof load>>> = {
    page: '/group/1/treasury/7',
    state: 'ready',
    approvals: 3,
    youApproved: true,
    yourStep: 'send',
  };
  const now: typeof load = async (id) => ({ ...(await load(id)), ...answer });
  api.payment = now;
  const [{ id }] = await api.waitingPayments();
  return { id, answer, now, user: await open(`/payment/${id}`) };
}

const noSend = () => {
  expect(screen.queryByRole('button', { name: /^Send/ })).toBeNull();
  expect(screen.queryByText(/You can send it now/)).toBeNull();
};

test('nobody is asked to send again before the site has said what came of the first time', async () => {
  const { answer, now, user } = await toSend();
  let late = () => {};
  jest.mocked(phone.openSheet).mockImplementation(async () => {
    api.payment = () => new Promise((_, reject) => (late = () => reject(new ApiError('offline'))));
    return null;
  });
  await user.press(await screen.findByRole('button', { name: /^Send\. / }));
  expect(await screen.findByText('Checking where this stands…')).toBeOnTheScreen();
  noSend();
  await act(async () => late());
  expect(await screen.findByText(/We couldn't check where this stands/)).toBeOnTheScreen();
  noSend();

  api.payment = now;
  await user.press(screen.getByRole('button', { name: 'Check again' }));
  expect(await screen.findByText(/The site doesn't show this as sent/)).toBeOnTheScreen();
  // The site may still be recording it.
  noSend();

  Object.assign(answer, { state: 'sent', yourStep: null });
  await act(async () => wake());
  expect(await screen.findByText('Sent.')).toBeOnTheScreen();
  expect(screen.queryByText(/The site doesn't show/)).toBeNull();
});

test('an answer that lands as the sheet closes is not taken for one from afterwards', async () => {
  const { id, now, user } = await toSend();
  let close = () => {};
  jest.mocked(phone.openSheet).mockImplementation(() => new Promise((resolve) => (close = () => resolve(null))));
  await user.press(await screen.findByRole('button', { name: /^Send\. / }));
  const old = await now(id);
  let early = () => {};
  api.payment = () => new Promise((resolve) => (early = () => resolve(old)));
  await act(async () => wake());
  api.payment = () => new Promise(() => {});
  await act(async () => {
    early();
    close();
  });
  expect(await screen.findByText('Checking where this stands…')).toBeOnTheScreen();
  noSend();
});

test('the same payment opened twice offers nothing on the first page either', async () => {
  const { id, user } = await toSend();
  await screen.findByRole('button', { name: /^Send\. / });
  await act(async () => router.push(`/group/${(await api.myGroups())[0].id}`));
  await act(async () => router.push(`/payment/${id}`));
  jest.mocked(phone.openSheet).mockImplementation(async () => {
    api.payment = () => new Promise(() => {});
    return null;
  });
  await user.press(await screen.findByRole('button', { name: /^Send\. / }));
  await act(async () => router.back());
  await act(async () => router.back());
  expect(await screen.findByText('Checking where this stands…')).toBeOnTheScreen();
  noSend();
});

test('no page of a payment just tried offers it again while the site shows no change', async () => {
  const { id, answer, user } = await toSend();
  await screen.findByRole('button', { name: /^Send\. / });
  await act(async () => router.push(`/group/${(await api.myGroups())[0].id}`));
  await act(async () => router.push(`/payment/${id}`));
  jest.mocked(phone.openSheet).mockResolvedValue(null);
  await user.press(await screen.findByRole('button', { name: /^Send\. / }));
  expect(await screen.findByText(/The site doesn't show this as sent/)).toBeOnTheScreen();
  noSend();
  await act(async () => router.back());
  await act(async () => router.back());
  expect(await screen.findByText(/The site doesn't show this as sent/)).toBeOnTheScreen();
  noSend();

  Object.assign(answer, { state: 'failed', yourStep: null });
  await user.press(screen.getByRole('button', { name: 'Check again' }));
  expect(await screen.findByText("Didn't go through, so no money moved.")).toBeOnTheScreen();
  expect(screen.queryByText(/The site doesn't show/)).toBeNull();
});

test('a site that never answers counts as no answer after a while', async () => {
  const { user } = await toSend();
  await screen.findByRole('button', { name: /^Send\. / });
  const timers = jest.spyOn(globalThis, 'setTimeout');
  jest.mocked(phone.openSheet).mockImplementation(async () => {
    api.payment = () => new Promise(() => {});
    return null;
  });
  await user.press(screen.getByRole('button', { name: /^Send\. / }));
  const giveUp = timers.mock.calls.find(([, wait]) => wait === 30_000)![0] as () => void;
  timers.mockRestore();
  await act(async () => giveUp());
  expect(await screen.findByRole('button', { name: 'Check again' })).toBeEnabled();
  noSend();
});

test('a payment seen as sent while the sheet was still open is not doubted afterwards', async () => {
  const { answer, user } = await toSend();
  let close = () => {};
  jest.mocked(phone.openSheet).mockImplementation(() => new Promise((resolve) => (close = () => resolve(null))));
  await user.press(await screen.findByRole('button', { name: /^Send\. / }));
  Object.assign(answer, { state: 'sent', yourStep: null });
  await act(async () => wake());
  await act(async () => close());
  expect(await screen.findByText('Sent.')).toBeOnTheScreen();
  expect(screen.queryByText(/doesn't show|Checking|couldn't check/)).toBeNull();
});

test('a longer list of payments shows on the way back what changed meanwhile', async () => {
  const [{ id }] = await api.myGroups();
  const all = (await api.groupPayments(id)).items;
  let changed = false;
  api.groupPayments = async (_, after) => {
    const items = all.map((payment, n) =>
      changed && n === 0 ? { ...payment, state: 'sent' as const, yourStep: null } : payment,
    );
    return after ? { items: items.slice(2), next: null } : { items: items.slice(0, 2), next: 'more' };
  };
  const user = await open(`/group/${id}`);
  expect(await screen.findByText(/^Waiting for you/)).toBeOnTheScreen();
  await user.press(screen.getByRole('button', { name: 'Show more' }));
  expect(await screen.findByText('A second wheelbarrow')).toBeOnTheScreen();
  await user.press(screen.getByText('Two loads of compost'));
  await screen.findByText('Who can approve');
  changed = true;
  await act(async () => router.back());
  await waitFor(() => expect(screen.queryByText(/^Waiting for you/)).toBeNull());
  expect(screen.getByText('A second wheelbarrow')).toBeOnTheScreen();
});

test('a group shows its payments, a stranger sees no details, and a group without a fund has no such part', async () => {
  const [{ id }, tools] = await api.myGroups();
  await open(`/group/${id}`);
  expect(await screen.findByText('Let Noor approve payments')).toBeOnTheScreen();
  expect(screen.getByText("Couldn't confirm whether it went out")).toBeOnTheScreen();
  await act(async () => router.push(`/group/${tools.id}`));
  expect(await screen.findByText('Sharpening evening')).toBeOnTheScreen();
  expect(screen.queryByText('Payments')).toBeNull();

  const [{ id: payment }] = await api.waitingPayments();
  await api.leaveGroup(id);
  await act(async () => router.push(`/payment/${payment}`));
  expect(await screen.findByText('A payment')).toBeOnTheScreen();
  expect(screen.getByText(/an amount we can't show right now to someone only/)).toBeOnTheScreen();
  expect(screen.queryByText('Who can approve')).toBeNull();
});

test('a site without payments still shows Home, and is asked for them only once', async () => {
  const ask = jest.fn().mockRejectedValue(new ApiError('not-found'));
  api.waitingPayments = ask;
  await open();
  expect(await screen.findByText('Latest')).toBeOnTheScreen();
  await act(async () => router.navigate('/find'));
  await act(async () => router.navigate('/'));
  expect(ask).toHaveBeenCalledTimes(1);
  expect(screen.queryByText('Payments waiting for you')).toBeNull();
});
