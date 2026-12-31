import { madeUpApi, type CommunityApi } from '@/api';
import { SAMPLE_SITE } from '@/site-address';

/** What is kept on the phone between launches. Real sign-in adds its tokens here. */
export interface SavedSession {
  kind: 'demo';
  site: string;
}

export class UnknownCommunity extends Error {}

/**
 * The only place that decides how a person signs in and where data comes from.
 *
 * Today it opens one made-up community. Real sign-in (frontend/mobile/SIGN-IN.md)
 * replaces the body of both functions; no screen changes.
 */
export async function signInTo(site: string): Promise<SavedSession> {
  if (site !== SAMPLE_SITE) throw new UnknownCommunity(site);
  return { kind: 'demo', site };
}

export function openApi(_session: SavedSession): CommunityApi {
  return madeUpApi({ delay: 250 });
}

export function parseSavedSession(saved: string | null): SavedSession | null {
  if (!saved) return null;
  try {
    const value: unknown = JSON.parse(saved);
    const known =
      typeof value === 'object' && value !== null && 'kind' in value && value.kind === 'demo' &&
      'site' in value && value.site === SAMPLE_SITE;
    return known ? { kind: 'demo', site: SAMPLE_SITE } : null;
  } catch {
    return null;
  }
}
