import { ApiError } from '@/api';

/**
 * Sign-in with a real community, as the site's localnodes_app_sign_in module expects it: OAuth's authorization code
 * flow with PKCE. The design is in SIGN-IN.md.
 */
export const REDIRECT = 'localnodes://sign-in';
const CLIENT = 'localnodes_app';

export interface Tokens {
  access: string;
  refresh: string;
  /** When the access token ends, in milliseconds since 1970. */
  until: number;
}

/** A sign-in that was started and not finished yet. The verifier proves that the same phone finishes it. */
export interface Started {
  site: string;
  state: string;
  verifier: string;
  at: number;
}

/** The person said no on the site's own page. */
export class Declined extends Error {}
/** The site is up but doesn't let the app sign people in. */
export class NoAppSignIn extends Error {}

export type Send = (
  url: string,
  init: { method: string; headers: Record<string, string>; body?: string; wanted?: () => boolean },
) => Promise<{ ok: boolean; status: number; json(): Promise<unknown> }>;

export interface Randomness {
  bytes: (count: number) => Uint8Array;
  /** The SHA-256 hash of a text, in base64. */
  sha256: (text: string) => Promise<string>;
}

const urlSafe = (base64: string) => base64.replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');

export function start(site: string, { bytes }: Randomness, at = Date.now()): Started {
  const secret = () => urlSafe(btoa(String.fromCharCode(...bytes(32))));
  return { site, state: secret(), verifier: secret(), at };
}

/** Ties a sign-in to this phone: only who knows the verifier behind it can use the code. */
export const challenge = async ({ verifier }: Started, { sha256 }: Randomness) => urlSafe(await sha256(verifier));

export async function authorizeUrl(started: Started, randomness: Randomness): Promise<string> {
  const query = new URLSearchParams({
    response_type: 'code',
    client_id: CLIENT,
    redirect_uri: REDIRECT,
    scope: CLIENT,
    state: started.state,
    code_challenge: await challenge(started, randomness),
    code_challenge_method: 'S256',
  });
  return `https://${started.site}/oauth/authorize?${query}`;
}

async function reach(send: Send, url: string, init: Parameters<Send>[1]) {
  try {
    return await send(url, init);
  } catch {
    throw new ApiError('offline');
  }
}

/** Asks the sign-out call without a token. Only a site with app sign-in answers that this is a bad request. */
export async function checkSite(send: Send, site: string): Promise<void> {
  const { status } = await reach(send, `https://${site}/api/app/v1/sign-out`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: '{}',
  });
  if (status >= 500) throw new ApiError('unknown');
  if (status !== 400) throw new NoAppSignIn(site);
}

async function askForTokens(send: Send, site: string, fields: Record<string, string>): Promise<Tokens> {
  const response = await reach(send, `https://${site}/oauth/token`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded', Accept: 'application/json' },
    body: new URLSearchParams({ client_id: CLIENT, ...fields }).toString(),
  });
  // OAuth refuses with 400 or 401. Anything else is the site having trouble, and must not end a sign-in.
  if (response.status === 400 || response.status === 401) throw new ApiError('signed-out');
  if (!response.ok) throw new ApiError('unknown');
  const answer = (await response.json().catch(() => null)) as Record<string, unknown> | null;
  const { access_token: access, refresh_token: refresh, expires_in: seconds } = answer ?? {};
  if (typeof access !== 'string' || typeof refresh !== 'string' || typeof seconds !== 'number') {
    throw new ApiError('unknown');
  }
  return { access, refresh, until: Date.now() + seconds * 1000 };
}

export function finish(send: Send, { site, verifier }: Started, code: string): Promise<Tokens> {
  return askForTokens(send, site, {
    grant_type: 'authorization_code',
    redirect_uri: REDIRECT,
    code_verifier: verifier,
    code,
  });
}

export function renew(send: Send, site: string, refresh: string): Promise<Tokens> {
  return askForTokens(send, site, { grant_type: 'refresh_token', refresh_token: refresh });
}

/** Ends both tokens on the site. No Authorization header: an ended access token there would be refused. */
export async function end(send: Send, site: string, refresh: string): Promise<void> {
  const { ok, status } = await reach(send, `https://${site}/api/app/v1/sign-out`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ refreshToken: refresh }),
  });
  // 404: the site no longer has app sign-in, so the token opens nothing there.
  if (!ok && status !== 404) throw new ApiError('unknown');
}

/**
 * Adds the access token to every request and renews it when it ends. A refresh token works once, so there is never
 * more than one renewal at a time, and the new one is kept before it is used.
 */
export class Keeper {
  private tokens: Tokens | null = null;
  private renewing: Promise<Tokens> | null = null;
  private closed = false;

  constructor(
    private readonly site: string,
    private refresh: string,
    private readonly network: Send,
    private readonly keep: (refresh: string) => Promise<void>,
    first?: Tokens,
  ) {
    this.tokens = first ?? null;
  }

  readonly send: Send = async (url, { wanted, ...init }) => {
    const ask = ({ access }: Tokens) => {
      // Renewing may have taken a while.
      if (wanted && !wanted()) throw new ApiError('conflict', 'Not wanted any more', null, 'left');
      return this.network(url, { ...init, headers: { ...init.headers, Authorization: `Bearer ${access}` } });
    };
    const used = await this.current();
    const response = await ask(used);
    if (response.status !== 401) return response;
    // The site ended it early, or this phone's clock is off.
    const next = this.tokens === used ? await this.renew() : await this.current();
    // The site took nothing. What was looked at before this may be old by now, so whoever sent it looks again first.
    if (wanted) throw new ApiError('conflict', 'Signed in again', null, 'renewed');
    return ask(next);
  };

  /**
   * Says which refresh token to end: the one of now, and the last one, which waits for a running renewal because its new
   * token would live on. Nothing is kept from here on.
   */
  close(): { now: string; last: Promise<string> } {
    this.closed = true;
    const done = this.renewing?.catch(() => undefined) ?? Promise.resolve();
    return { now: this.refresh, last: done.then(() => this.refresh) };
  }

  private async current(): Promise<Tokens> {
    if (this.closed) throw new ApiError('signed-out');
    const early = 30_000;
    return this.tokens && Date.now() < this.tokens.until - early ? this.tokens : this.renew();
  }

  private renew(): Promise<Tokens> {
    if (this.closed) throw new ApiError('signed-out');
    this.renewing ??= renew(this.network, this.site, this.refresh)
      .then(async (tokens) => {
        this.refresh = tokens.refresh;
        this.tokens = tokens;
        // If the phone can't save it, this run still works and the next one asks to sign in.
        if (!this.closed) await this.keep(tokens.refresh).catch(() => undefined);
        return tokens;
      })
      .finally(() => {
        this.renewing = null;
      });
    return this.renewing;
  }
}
