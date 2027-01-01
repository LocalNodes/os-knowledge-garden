import { useIsFocused } from 'expo-router';
import { useCallback, useEffect, useState, useSyncExternalStore } from 'react';

import type { CommunityApi } from '@/api';
import { openSheet } from '@/phone';
import { useSession } from '@/session';
import type { Answer } from '@/use-load';

/** Where the site's page sends the sheet when it is done. It carries nothing, so the app asks the site what happened. */
const BACK = 'localnodes://back';

/** A page of this community, for the sheet. Null for anything else, whatever the answer holds. */
function sheetPage(site: string | null, page: string): string | null {
  return site && /^\/(?![/\\])[^?#\s]*$/.test(page) ? `https://${site}${page}?sheet=1` : null;
}

export interface Trip {
  /** Null when there is no page to go to. */
  page: string | null;
  /** The sheet is open. */
  open: boolean;
  failed: boolean;
  /** How far the app is in finding out what happened in the sheet. Null when there is nothing to find out. */
  check: 'checking' | 'failed' | 'unchanged' | 'changed' | null;
  /** False when the page couldn't be opened. */
  go: () => Promise<boolean>;
}

/**
 * How things stood when their page was opened, until the site has settled what came of it. The site may take a moment to record
 * what someone just signed, so this holds for every screen of the same thing, and for as long as they are signed in.
 */
const tried = new WeakMap<CommunityApi, Map<string, string>>();
const watching = new Set<() => void>();

function watch(changed: () => void) {
  watching.add(changed);
  return () => void watching.delete(changed);
}

function remember(api: CommunityApi, id: string, mark: string | null) {
  const all = tried.get(api) ?? new Map<string, string>();
  if (mark === null) all.delete(id);
  else all.set(id, mark);
  tried.set(api, all);
  watching.forEach((changed) => changed());
}

/** Forgets a trip, once something later has replaced whatever came of it. */
export const forgetTrip = (api: CommunityApi, id: string) => remember(api, id, null);

/**
 * A trip to something's own page on the site, where people sign with their wallet, and what came of it.
 * The screen holds this, since its footer is rebuilt when the phone turns.
 */
export function useTrip<T extends { id: string; page: string }>(
  item: T | null,
  answer: Answer,
  look: () => void,
  /** What a trip can change, as one text. */
  mark: (item: T) => string,
  /** Whether nothing is left that the trip may have done without the site having recorded it. Usually, that it changed. */
  settled: (item: T) => boolean = () => true,
): Trip {
  const { site, api } = useSession();
  const focused = useIsFocused();
  const [open, setOpen] = useState(false);
  const [failed, setFailed] = useState(false);
  const id = item?.id;
  const kept = useSyncExternalStore(
    watch,
    useCallback(() => (api && id && tried.get(api)?.get(id)) || null, [api, id]),
  );
  // Only the screen in view asks again on arrival, so only its answer is surely from after the trip.
  const known = focused && !open && answer === 'fresh' && item !== null;
  const changed = known && mark(item) !== kept;
  const over = kept !== null && changed && settled(item);
  useEffect(() => {
    if (over && api && id) remember(api, id, null);
  }, [over, api, id]);

  const page = item && sheetPage(site, item.page);
  const go = async () => {
    if (!item || !page || !api) return false;
    setOpen(true);
    setFailed(false);
    let went = true;
    try {
      await openSheet(page, BACK);
      remember(api, item.id, mark(item));
    } catch {
      // Whatever an earlier trip left unknown still is.
      setFailed(true);
      went = false;
    }
    // However the sheet closed, only the site knows what happened there.
    look();
    setOpen(false);
    return went;
  };
  const check =
    kept === null || over
      ? null
      : answer === 'fresh'
        ? changed
          ? 'changed'
          : 'unchanged'
        : answer === 'failed'
          ? 'failed'
          : 'checking';
  return { page, open, failed, check, go };
}
