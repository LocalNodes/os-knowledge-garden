import { ApiError, kindFromStatus } from '@/api';
import { challenge, type Randomness, type Send, type Started } from '@/oauth';
import { signature } from '@/wallet/talk';
import type { Wallet } from '@/wallet/wallet';

/** What people agree to when they sign. The site takes no other text, so it stands for "Continue as" on the site's page. */
const STATEMENT =
  'Sign in to the LocalNodes app. It can show your groups and act for you there. Votes and payments always ask your wallet again.';

const ROOT = '/api/app/v1/sign-in';

/** The site gives ten minutes. A signature that works for much longer isn't for signing in once. */
const HOUR = 3_600_000;

class Ticket extends Error {}

async function ask(send: Send, site: string, path: string, sent?: object): Promise<Record<string, unknown>> {
  const response = await send(`https://${site}${path}`, {
    method: sent ? 'POST' : 'GET',
    headers: { Accept: 'application/json', ...(sent && { 'Content-Type': 'application/json' }) },
    ...(sent && { body: JSON.stringify(sent) }),
  }).catch(() => {
    throw new ApiError('offline');
  });
  const body = (await response.json().catch(() => null)) as Record<string, unknown> | null;
  if (response.ok && body) return body;
  const reason = typeof body?.reason === 'string' ? body.reason : response.status === 429 ? 'busy' : null;
  if (path === ROOT && response.status === 409 && reason === 'new' && typeof body?.ticket === 'string' && body.ticket)
    throw new Ticket(body.ticket);
  throw new ApiError(response.ok ? 'unknown' : kindFromStatus(response.status), undefined, null, reason);
}

/** Nobody here has this wallet yet. Joining makes them a member, so a wrong email doesn't quietly become a second one. */
export class NewHere extends Error {
  constructor(
    /** The community's own name. */
    readonly community: string,
    /** Only for the app: turns the signature that was given into a membership, once. */
    readonly started: Started,
    readonly ticket: string,
    readonly account: string,
  ) {
    super();
  }
}

/** The name of a community that lets people sign in with the wallet in the app. Null where only the site's page does. */
export async function takesWallet(send: Send, site: string): Promise<string | null> {
  try {
    const { wallet, name } = await ask(send, site, ROOT);
    return wallet === true ? (typeof name === 'string' && name.trim()) || site : null;
  } catch (error) {
    if (error instanceof ApiError && error.kind === 'offline') throw error;
    return null;
  }
}

/**
 * The text to sign (EIP-4361). The app writes it from the address the person typed, so a dishonest site can't pass on
 * another community's question and use the answer there.
 */
export function signInText(site: string, account: string, given: Record<string, unknown>): string {
  const { nonce, address, chainId, issuedAt, expirationTime } = given;
  const lasts = (from: string, to: string) => Date.parse(to) - Date.parse(from);
  const moment = /^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d(?:\.\d+)?Z$/;
  if (
    typeof nonce !== 'string' ||
    !/^[a-zA-Z0-9]{8,128}$/.test(nonce) ||
    typeof address !== 'string' ||
    !/^0x[0-9a-fA-F]{40}$/.test(address) ||
    address.toLowerCase() !== account.toLowerCase() ||
    !Number.isSafeInteger(chainId) ||
    (chainId as number) < 1 ||
    typeof issuedAt !== 'string' ||
    !moment.test(issuedAt) ||
    typeof expirationTime !== 'string' ||
    !moment.test(expirationTime) ||
    !(lasts(issuedAt, expirationTime) > 0 && lasts(issuedAt, expirationTime) <= HOUR)
  )
    throw new ApiError('unknown', 'The site sent something else to sign.');
  return [
    `${site} wants you to sign in with your Ethereum account:`,
    address,
    '',
    STATEMENT,
    '',
    `URI: https://${site}`,
    'Version: 1',
    `Chain ID: ${chainId}`,
    `Nonce: ${nonce}`,
    `Issued At: ${issuedAt}`,
    `Expiration Time: ${expirationTime}`,
  ].join('\n');
}

/** Every character of the text is plain ASCII. */
const hex = (text: string) => `0x${[...text].map((one) => one.charCodeAt(0).toString(16).padStart(2, '0')).join('')}`;

/** What a sign-in gives: a code that works once, and a ticket when the site would like to know their email address. */
export interface Given {
  code: string;
  emailTicket: string | null;
}

/** Has the person sign in to their wallet and then to the community with it. The code it returns works once, here only. */
export async function signInWithWallet(
  send: Send,
  randomness: Randomness,
  started: Started,
  community: string,
  { signIn, ask: askWallet }: Wallet,
): Promise<Given & { account: string }> {
  const { site } = started;
  const about = `To sign in to ${site}`;
  // Whoever the wallet still knows may be someone else, so this always starts over.
  const account = await signIn(about, null);
  const given = await ask(send, site, `${ROOT}/start`, {
    address: account,
    challenge: await challenge(started, randomness),
  });
  const message = signInText(site, account, given);
  const signed = signature(await askWallet('personal_sign', [hex(message), account], about));
  if (!signed) throw new ApiError('unknown', 'The wallet gave no signature.');
  const answer = await ask(send, site, ROOT, { message, signature: signed }).catch((error: unknown) => {
    throw error instanceof Ticket ? new NewHere(community, started, error.message, account) : error;
  });
  return { ...answerIn(answer), account };
}

/** Makes someone a member who said so, with the signature they gave a moment ago. */
export async function join(send: Send, { started, ticket }: NewHere): Promise<Given> {
  return answerIn(await ask(send, started.site, `${ROOT}/join`, { ticket }));
}

function answerIn({ code, emailTicket }: Record<string, unknown>): Given {
  if (typeof code !== 'string' || code === '') throw new ApiError('unknown');
  return { code, emailTicket: typeof emailTicket === 'string' && emailTicket !== '' ? emailTicket : null };
}

/** Answers the site's question for an email address, once. Empty when the person or the wallet gives none. */
export async function giveEmail(send: Send, site: string, ticket: string, email: string): Promise<void> {
  await ask(send, site, `${ROOT}/email`, { ticket, email });
}
