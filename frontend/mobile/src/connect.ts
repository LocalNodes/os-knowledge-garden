import { Platform } from 'react-native';

import { ApiError, createClient, madeUpApi, type CommunityApi } from '@/api';
import {
  authorizeUrl,
  checkSite,
  Declined,
  end,
  finish,
  Keeper,
  NoAppSignIn,
  start,
  type Started,
  type Tokens,
} from '@/oauth';
import { openSheet, randomness, send } from '@/phone';
import { isOurs, parseSiteAddress, SAMPLE_SITE } from '@/site-address';
import { storage } from '@/storage';
import { join, signInWithWallet, takesWallet, type NewHere } from '@/wallet/sign-in';
import type { Wallet } from '@/wallet/wallet';

/** What is kept on the phone between launches. The access token isn't: it lasts minutes, and a new one is easy to get. */
/** `account` is the wallet they signed in with, when they did that in the app. */
export type SavedSession =
  { kind: 'demo'; site: string } | { kind: 'site'; site: string; refresh: string; account?: string };

export interface Connection {
  site: string;
  api: CommunityApi;
  /** The wallet they signed in with in the app, in lower case. Null when they signed in on the site's own page. */
  account: string | null;
  /** Stops all requests and says which sign-in to end on the site, if any. */
  close: () => { now: Ended; last: Promise<Ended> } | null;
}

interface Ended {
  site: string;
  refresh: string;
}

/** The answer to a sign-in that this phone didn't start, or started too long ago. */
export class StaleSignIn extends Error {}

const SESSION = 'localnodes.session';
const STARTED = 'localnodes.sign-in';
const LAST_SITE = 'localnodes.last-site';
/** Sign-ins to end on their site once it can be reached. One key each, because a phone may refuse long values. */
const ENDED = [0, 1, 2, 3].map((slot) => `localnodes.ended.${slot}`);
/** Joining a community takes a detour through the person's email. */
const HOUR = 3_600_000;

function parse(text: string | null): Record<string, unknown> | null {
  try {
    const value: unknown = JSON.parse(text ?? 'null');
    return typeof value === 'object' ? (value as Record<string, unknown> | null) : null;
  } catch {
    return null;
  }
}

export function parseSavedSession(text: string | null): SavedSession | null {
  const { kind, site, refresh, account } = parse(text) ?? {};
  if (typeof site !== 'string') return null;
  if (kind === 'demo') return site === SAMPLE_SITE ? { kind, site } : null;
  if (kind !== 'site' || typeof refresh !== 'string' || parseSiteAddress(site) !== site) return null;
  return { kind, site, refresh, ...(typeof account === 'string' && /^0x[0-9a-f]{40}$/.test(account) && { account }) };
}

/** The only place that decides where a session's data comes from. */
export function connect(saved: SavedSession, first?: Tokens): Connection {
  const { site } = saved;
  if (saved.kind === 'demo') return { site, account: null, api: madeUpApi({ delay: 250 }), close: () => null };
  const keeper = new Keeper(site, saved.refresh, send, (refresh) => inTurn(() => save({ ...saved, refresh })), first);
  return {
    site,
    account: saved.account ?? null,
    api: createClient({ baseUrl: `https://${site}`, fetch: keeper.send }),
    close: () => {
      const { now, last } = keeper.close();
      return { now: { site, refresh: now }, last: last.then((refresh) => ({ site, refresh })) };
    },
  };
}

const save = (session: SavedSession) => storage.set(SESSION, JSON.stringify(session));

export async function restore(): Promise<Connection | null> {
  const saved = parseSavedSession(await storage.get(SESSION));
  if (!saved) return null;
  // Signed out, but the phone didn't delete it.
  if (saved.kind === 'site' && (await waiting()).some(({ ended }) => ended.refresh === saved.refresh)) return null;
  return connect(saved);
}

/** The community this phone last signed in to, so that nobody types its address twice. */
export async function lastSite(): Promise<string | null> {
  const site = await storage.get(LAST_SITE).catch(() => null);
  return site !== null && parseSiteAddress(site) === site ? site : null;
}

/** A newer sign-in, or signing out, took the place of this one. */
export class Superseded extends Error {}
/** They are a member now, or may be when the answer got lost, but aren't signed in. */
export class JoinedOnly extends Error {
  constructor(readonly sure: boolean) {
    super();
  }
}

/** Only the newest sign-in may end with someone signed in, however late an older one is answered. */
let newest = 0;

/** What is kept on the phone changes in one step at a time. */
let turn: Promise<unknown> = Promise.resolve();
function inTurn<T>(step: () => Promise<T>): Promise<T> {
  const mine = turn.then(step);
  turn = mine.catch(() => undefined);
  return mine;
}

/** Ends every sign-in that isn't finished, also one that waits on the site's own page or in an email. */
function supersede(): Promise<void> {
  newest += 1;
  return inTurn(() => storage.remove(STARTED).catch(() => storage.set(STARTED, 'null')));
}

/** Puts a new session to use. Called at most once for a sign-in, and never for one that was superseded. */
export type Take = (connection: Connection) => void;

/** Keeps a session and puts it to use, unless a newer sign-in or signing out came first. */
function settle(attempt: number, saved: SavedSession, take: Take, tokens?: Tokens): Promise<void> {
  const superseded = () => attempt !== newest;
  return inTurn(async () => {
    if (superseded()) throw new Superseded();
    await save(saved);
    // Only a convenience: signing in works without it.
    if (saved.kind === 'site') await storage.set(LAST_SITE, saved.site).catch(() => undefined);
    if (superseded()) {
      await storage.remove(SESSION).catch(() => undefined);
      throw new Superseded();
    }
    take(connect(saved, tokens));
  });
}

/** Lends the wallet in the app to a sign-in. */
export type LendWallet = (work: (wallet: Wallet) => Promise<void>) => Promise<void>;

/**
 * Signs in with the wallet in the app where LocalNodes runs the community and it takes that, and otherwise, or without `lend`, on the site's own
 * page. False when the person closed that page before the end.
 */
export async function signInTo(site: string, lend: LendWallet | null, take: Take): Promise<boolean> {
  const cleared = supersede();
  const attempt = newest;
  await cleared;
  if (site === SAMPLE_SITE) {
    await settle(attempt, { kind: 'demo', site }, take);
    return true;
  }
  // The browser build is a preview and can't keep a real sign-in safe.
  if (Platform.OS === 'web') throw new NoAppSignIn(site);
  const community = lend && isOurs(site) && (await takesWallet(send, site));
  if (lend && community) {
    const started = start(site, randomness);
    try {
      await lend(async (wallet) => {
        const { code, account } = await signInWithWallet(send, randomness, started, community, wallet);
        await begin(attempt, started, code, take, account);
      });
      return true;
    } catch (error) {
      // This site asks new people more than a wallet can answer, on its own page.
      if (!(error instanceof ApiError && error.reason === 'email-needed')) throw error;
    }
  }
  await checkSite(send, site);
  const started = start(site, randomness);
  await inTurn(async () => {
    if (attempt !== newest) throw new Superseded();
    await storage.set(STARTED, JSON.stringify(started));
  });
  const url = await openSheet(await authorizeUrl(started, randomness));
  if (url === null) return false;
  await finishSignIn(url, take);
  return true;
}

/** Goes on with a sign-in of someone who is new to the community and wants to join. */
export async function joinAs(newHere: NewHere, take: Take): Promise<void> {
  const cleared = supersede();
  const attempt = newest;
  await cleared;
  const code = await join(send, newHere).catch((error: unknown) => {
    // Refused is clear. Without an answer, they may have joined.
    throw error instanceof ApiError && error.reason === null ? new JoinedOnly(false) : error;
  });
  await begin(attempt, newHere.started, code, take, newHere.account).catch((error: unknown) => {
    throw error instanceof Superseded ? error : new JoinedOnly(true);
  });
}

let finishing: { url: string; result: Promise<void> } | null = null;

/**
 * Takes the address the site sent the person back to. It can arrive from the sheet, as a link from the phone's browser
 * when the person came through their email, or as both at once, so the same address is only used once.
 */
export function finishSignIn(url: string, take: Take): Promise<void> {
  if (finishing?.url !== url) finishing = { url, result: use(url, take) };
  return finishing.result;
}

async function use(url: string, take: Take): Promise<void> {
  const attempt = newest;
  const answer = new URLSearchParams(url.replace(/^[^?]*\??/, '').replace(/#.*$/, ''));
  const started = await inTurn(async () => {
    // Gone once a newer sign-in starts or someone signs out.
    const kept = parse(await storage.get(STARTED)) as Started | null;
    if (!kept || answer.get('state') !== kept.state || Date.now() - kept.at > HOUR) throw new StaleSignIn();
    await storage.remove(STARTED);
    return kept;
  });
  const code = answer.get('code');
  if (!code) throw answer.get('error') === 'access_denied' ? new Declined() : new ApiError('unknown');
  await begin(attempt, started, code, take);
}

/** Swaps the code for tokens, keeps them and puts them to use. */
async function begin(attempt: number, started: Started, code: string, take: Take, account?: string): Promise<void> {
  const { site } = started;
  if (attempt !== newest) throw new Superseded();
  const tokens = await finish(send, started, code).catch((error: unknown) => {
    throw error instanceof ApiError && error.kind === 'signed-out' ? new StaleSignIn() : error;
  });
  const saved = { kind: 'site', site, refresh: tokens.refresh, ...(account && { account }) } as const;
  try {
    await settle(attempt, saved, take, tokens);
  } catch (error) {
    await discard({ site, refresh: tokens.refresh });
    throw error;
  }
}

/** Forgets a session, and ends any sign-in that is still under way. The phone forgets before anything waits for the site. */
export async function forget(connection: Connection): Promise<void> {
  finishing = null;
  const cleared = supersede().catch(() => undefined);
  const ended = connection.close();
  // The note comes first, so nothing is lost if the app stops halfway.
  if (ended) await note(ended.now).catch(() => undefined);
  await inTurn(() => storage.remove(SESSION).catch(() => storage.set(SESSION, 'null'))).catch(() => undefined);
  await cleared;
  if (!ended) return endWaiting();
  const last = await ended.last;
  if (last.refresh !== ended.now.refresh) {
    await note(last).catch(() => undefined);
    // The renewal used this one up.
    await unnote(ended.now).catch(() => undefined);
  }
  await endNoted(last);
}

/** Ends a sign-in on its site that the phone never used. */
async function discard(ended: Ended): Promise<void> {
  await note(ended).catch(() => undefined);
  await endNoted(ended);
}

async function endNoted(ended: Ended): Promise<void> {
  // Without room for a note, this is the only try.
  if (!(await waiting()).some((other) => other.ended.refresh === ended.refresh)) {
    await end(send, ended.site, ended.refresh).catch(() => undefined);
  }
  await endWaiting();
}

async function note(ended: Ended): Promise<void> {
  const used = new Set((await waiting()).map(({ key }) => key));
  const key = ENDED.find((slot) => !used.has(slot));
  if (key) await storage.set(key, JSON.stringify(ended));
}

async function unnote({ refresh }: Ended): Promise<void> {
  for (const { key, ended } of await waiting()) if (ended.refresh === refresh) await storage.remove(key);
}

async function waiting(): Promise<{ key: string; ended: Ended }[]> {
  const found = await Promise.all(
    ENDED.map(async (key) => {
      const { site, refresh } = parse(await storage.get(key).catch(() => null)) ?? {};
      return typeof site === 'string' && typeof refresh === 'string' ? { key, ended: { site, refresh } } : null;
    }),
  );
  return found.filter((one) => one !== null);
}

/** Ends signed-out sign-ins on their sites. One that can't be reached stays for the next time. */
export async function endWaiting(): Promise<void> {
  await Promise.all(
    (await waiting()).map(async ({ key, ended }) => {
      try {
        await end(send, ended.site, ended.refresh);
        await unnote(ended);
      } catch {
        // Next time.
      }
    }),
  );
}
