import { ApiError } from '@/api';
import type { Send } from '@/oauth';
import { parseSiteAddress } from '@/site-address';

/** A community in the list the app opens on. Being in it gives a site no trust: it only saves typing its address. */
export interface Community {
  site: string;
  name: string;
  /** One short line, or empty. */
  about: string;
  /** For trying things out, not a real community. */
  practice: boolean;
}

export const LIST = 'https://localnodes.xyz/communities.json';

const line = (value: unknown, most: number) =>
  typeof value === 'string' ? value.replace(/\s+/g, ' ').trim().slice(0, most) : '';

/** Reads the list. An entry the app can't use is left out, and what it doesn't know is ignored. */
export function readCommunities(answer: unknown): Community[] {
  const listed = (answer as { communities?: unknown } | null)?.communities;
  if (!Array.isArray(listed)) throw new ApiError('unknown', 'Not a list of communities.');
  const found = new Map<string, Community>();
  for (const one of listed as unknown[]) {
    const { site, name, about, practice } = (one ?? {}) as Record<string, unknown>;
    if (typeof site !== 'string' || parseSiteAddress(site) !== site || found.has(site)) continue;
    found.set(site, { site, name: line(name, 80) || site, about: line(about, 160), practice: practice === true });
  }
  return [...found.values()];
}

export async function listCommunities(send: Send): Promise<Community[]> {
  const response = await send(LIST, { method: 'GET', headers: { Accept: 'application/json' } }).catch(() => {
    throw new ApiError('offline');
  });
  if (!response.ok) throw new ApiError('unknown');
  return readCommunities(await response.json().catch(() => null));
}

/** Whether a site lets people look around who aren't signed in. An older site doesn't say, and then it doesn't. */
export async function takesVisitors(send: Send, site: string): Promise<boolean> {
  const response = await send(`https://${site}/api/app/v1/community`, {
    method: 'GET',
    headers: { Accept: 'application/json' },
  }).catch(() => {
    throw new ApiError('offline');
  });
  if (!response.ok) return false;
  const answer = (await response.json().catch(() => null)) as { visitors?: unknown } | null;
  return answer?.visitors === true;
}
