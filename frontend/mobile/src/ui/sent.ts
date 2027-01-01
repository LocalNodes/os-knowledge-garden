import { useCallback, useSyncExternalStore } from 'react';

import type { CommunityApi, VoteSummary } from '@/api';
import { useSession } from '@/session';

/**
 * When the last vote that the app sent was signed, for each decision, while the person is signed in. The site's answers
 * can run behind, so until one is at least this recent, the app calls no choice theirs. It never fills in a choice itself.
 */
const sent = new WeakMap<CommunityApi, Map<string, number>>();
const watching = new Set<() => void>();

export const lastSent = (api: CommunityApi, id: string): number | null => sent.get(api)?.get(id) ?? null;

/** Null puts things back as they were before anything was sent. */
export function noteSent(api: CommunityApi, id: string, at: number | null) {
  const all = sent.get(api) ?? new Map<string, number>();
  if (at === null) all.delete(id);
  else all.set(id, at);
  sent.set(api, all);
  watching.forEach((changed) => changed());
}

function watch(changed: () => void) {
  watching.add(changed);
  return () => void watching.delete(changed);
}

export function useLastSent(id: string | undefined): number | null {
  const { api } = useSession();
  return useSyncExternalStore(
    watch,
    useCallback(() => (api && id ? lastSent(api, id) : null), [api, id]),
  );
}

/** When the vote was signed that this answer of the site doesn't know of yet. Null when it is up to date. */
export function useMissing(vote: Pick<VoteSummary, 'id' | 'yourVoteAt'> | null): number | null {
  const at = useLastSent(vote?.id);
  return at !== null && (vote?.yourVoteAt ?? 0) < at ? at : null;
}
