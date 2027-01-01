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
import { parseSiteAddress, SAMPLE_SITE } from '@/site-address';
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
  close: () => Promise<Ended | null>;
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
  if (saved.kind === 'demo') return { site, account: null, api: madeUpApi({ delay: 250 }), close: async () => null };
  const keeper = new Keeper(site, saved.refresh, send, (refresh) => save({ ...saved, refresh }), first);
  return {
    site,
    account: saved.account ?? null,
    api: createClient({ baseUrl: `https://${site}`, fetch: keeper.send }),
    close: async () => ({ site, refresh: await keeper.close() }),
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

/** Lends the wallet in the app to a sign-in. */
export type LendWallet = (work: (wallet: Wallet) => Promise<Connection>) => Promise<Connection>;

/**
 * Signs in with the wallet in the app where the community takes that, and otherwise, or without `lend`, on the site's own
 * page. Null when the person closed that page before the end.
 */
export async function signInTo(site: string, lend: LendWallet | null): Promise<Connection | null> {
  if (site === SAMPLE_SITE) {
    await save({ kind: 'demo', site });
    return connect({ kind: 'demo', site });
  }
  // The browser build is a preview and can't keep a real sign-in safe.
  if (Platform.OS === 'web') throw new NoAppSignIn(site);
  const community = lend && (await takesWallet(send, site));
  if (lend && community) {
    const started = start(site, randomness);
    try {
      return await lend(async (wallet) => {
        const { code, account } = await signInWithWallet(send, randomness, started, community, wallet);
        return begin(started, code, account);
      });
    } catch (error) {
      // This site asks new people more than a wallet can answer, on its own page.
      if (!(error instanceof ApiError && error.reason === 'email-needed')) throw error;
    }
  }
  await checkSite(send, site);
  const started = start(site, randomness);
  await storage.set(STARTED, JSON.stringify(started));
  const url = await openSheet(await authorizeUrl(started, randomness));
  return url === null ? null : finishSignIn(url);
}

/** Goes on with a sign-in of someone who is new to the community and wants to join. */
export const joinAs = async (newHere: NewHere): Promise<Connection> =>
  begin(newHere.started, await join(send, newHere), newHere.account);

let finishing: { url: string; result: Promise<Connection> } | null = null;

/**
 * Takes the address the site sent the person back to. It can arrive from the sheet, as a link from the phone's browser
 * when the person came through their email, or as both at once, so the same address is only used once.
 */
export function finishSignIn(url: string): Promise<Connection> {
  if (finishing?.url !== url) finishing = { url, result: use(url) };
  return finishing.result;
}

async function use(url: string): Promise<Connection> {
  const answer = new URLSearchParams(url.replace(/^[^?]*\??/, '').replace(/#.*$/, ''));
  const started = parse(await storage.get(STARTED)) as Started | null;
  if (!started || answer.get('state') !== started.state || Date.now() - started.at > HOUR) throw new StaleSignIn();
  await storage.remove(STARTED);
  const code = answer.get('code');
  if (!code) throw answer.get('error') === 'access_denied' ? new Declined() : new ApiError('unknown');

  return begin(started, code);
}

/** Swaps the code for tokens and keeps them. */
async function begin(started: Started, code: string, account?: string): Promise<Connection> {
  const { site } = started;
  const tokens = await finish(send, started, code).catch((error: unknown) => {
    throw error instanceof ApiError && error.kind === 'signed-out' ? new StaleSignIn() : error;
  });
  const saved = { kind: 'site', site, refresh: tokens.refresh, ...(account && { account }) } as const;
  try {
    await save(saved);
  } catch (error) {
    await end(send, site, tokens.refresh).catch(() => undefined);
    throw error;
  }
  // Only a convenience: signing in works without it.
  await storage.set(LAST_SITE, site).catch(() => undefined);
  return connect(saved, tokens);
}

/** Forgets a session. The note to end it on the site comes first, so nothing is lost if the app stops halfway. */
export async function forget(connection: Connection): Promise<void> {
  finishing = null;
  const ended = await connection.close();
  if (ended) await note(ended).catch(() => undefined);
  await storage.remove(SESSION).catch(() => undefined);
  // Without room for a note, this is the only try.
  if (ended && !(await waiting()).some((other) => other.ended.refresh === ended.refresh)) {
    await end(send, ended.site, ended.refresh).catch(() => undefined);
  }
  await endWaiting();
}

async function note(ended: Ended): Promise<void> {
  const used = new Set((await waiting()).map(({ key }) => key));
  const key = ENDED.find((slot) => !used.has(slot));
  if (key) await storage.set(key, JSON.stringify(ended));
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
        // The place may hold a newer one by now.
        if (parse(await storage.get(key))?.refresh === ended.refresh) await storage.remove(key);
      } catch {
        // Next time.
      }
    }),
  );
}
