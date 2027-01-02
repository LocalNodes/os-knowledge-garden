import { useIsFocused } from 'expo-router';
import { useCallback, useEffect, useState, useSyncExternalStore } from 'react';

import type { CommunityApi, Payment } from '@/api';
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
const tried = new WeakMap<CommunityApi, Map<string, Mark>>();
interface Mark {
  text: string;
  /** For an approval from the app: the trip to the site's page that was still open then, which it doesn't settle. */
  under?: Mark | null;
}
const markOf = (api: CommunityApi, id: string): Mark | null => tried.get(api)?.get(id) ?? null;

const watching = new Set<() => void>();

function watch(changed: () => void) {
  watching.add(changed);
  return () => void watching.delete(changed);
}

function remember(api: CommunityApi, id: string, mark: Mark | null) {
  const all = tried.get(api) ?? new Map<string, Mark>();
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
    useCallback(() => (api && id ? markOf(api, id) : null), [api, id]),
  );
  // Only the screen in view asks again on arrival, so only its answer is surely from after the trip.
  const known = focused && !open && answer === 'fresh' && item !== null;
  const changed = known && mark(item) !== kept?.text;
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
      remember(api, item.id, { text: mark(item) });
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

/** On one trip someone can approve and then send, so it is settled only once nothing is theirs to do. */
const nothingLeft = ({ yourStep }: Payment) => yourStep === null;
/** What a trip to the site's page can change about a payment. */
const paymentMark = ({ state, youApproved, yourStep }: Payment) => `${state} ${youApproved} ${yourStep}`;

export function usePaymentTrip(id: string, payment: Payment | null, answer: Answer, look: () => void): Trip {
  const { api } = useSession();
  const focused = useIsFocused();
  // Also while it loads for the first time, since that answer may be from before the approval.
  useEffect(() => {
    if (!focused) return;
    const ended = (of: CommunityApi, what: string) => {
      if (of === api && what === id) look();
    };
    ends.add(ended);
    return () => void ends.delete(ended);
  }, [focused, api, id, look]);
  return useTrip(payment, answer, look, paymentMark, nothingLeft);
}

/** Screens that want to ask the site again once an approval has been answered. */
const ends = new Set<(api: CommunityApi, id: string) => void>();

/**
 * An approval from the app is on its way, which the site may not show yet, so it counts as a trip. Gives what to call with
 * what came of it. An earlier one that may still arrive stays noted when this one is refused.
 */
export function noteApproval(api: CommunityApi, payment: Payment) {
  const { id } = payment;
  const before = markOf(api, id);
  const under = before?.under === undefined ? before : before.under;
  const mark: Mark = { text: paymentMark(payment), under };
  remember(api, id, mark);
  return (came: 'taken' | 'refused' | 'unknown') => {
    // Only its own mark. A trip to the site's page since then isn't settled by this.
    if (came !== 'unknown' && markOf(api, id) === mark) remember(api, id, came === 'taken' ? under : before);
    ends.forEach((ended) => ended(api, id));
  };
}
