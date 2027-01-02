import { useIsFocused } from 'expo-router';
import { useCallback, useEffect, useRef, useState } from 'react';

import { ApiError } from '@/api';
import { useSession } from '@/session';

/** What became of the newest question to the site. Until it is answered, `data` may be old. */
export type Answer = 'awaited' | 'fresh' | 'failed';

export interface Loaded<T> {
  data: T | null;
  /** Set when the last load failed. `data` keeps what was loaded before. */
  error: ApiError | null;
  answer: Answer;
  refreshing: boolean;
  refresh: () => void;
  /** Shows a value the server just returned, without loading again. */
  replace: (data: T) => void;
}

export function toApiError(error: unknown): ApiError {
  return error instanceof ApiError ? error : new ApiError('unknown', String(error));
}

/** Refuses an answer about something else than what was asked for. */
export function theOne<T extends { id: string }>(id: string, found: T): T {
  if (found?.id !== id) throw new ApiError('unknown', 'The site answered about something else');
  return found;
}

/** Longer than this and a question counts as failed, so that nobody waits for an answer that never comes. */
const GIVE_UP = 30_000;

export async function inTime<T>(answer: Promise<T>): Promise<T> {
  let timer: ReturnType<typeof setTimeout>;
  const late = new Promise<never>((_, reject) => {
    timer = setTimeout(() => reject(new ApiError('unknown', 'No answer')), GIVE_UP);
  });
  return Promise.race([answer, late]).finally(() => clearTimeout(timer));
}

/**
 * Loads when the screen comes into view and again each time it returns to
 * view, so a sign-up on one screen shows on the one behind it.
 * `load` must be stable (wrap it in useCallback).
 */
export function useLoad<T>(load: () => Promise<T>): Loaded<T> {
  const { signOut } = useSession();
  const [data, setData] = useState<T | null>(null);
  const [error, setError] = useState<ApiError | null>(null);
  const [answer, setAnswer] = useState<Answer>('awaited');
  const [refreshing, setRefreshing] = useState(false);
  // Only the newest load may write, so a slow old answer can't undo a new one.
  const newest = useRef(0);

  const run = useCallback(async () => {
    const mine = ++newest.current;
    setAnswer('awaited');
    try {
      const value = await inTime(load());
      if (mine !== newest.current) return;
      // Nothing at all is no answer, and waiting for one would never end.
      if (value === undefined || value === null) throw new ApiError('unknown');
      setData(value);
      setError(null);
      setAnswer('fresh');
    } catch (thrown) {
      if (mine !== newest.current) return;
      const problem = toApiError(thrown);
      if (problem.kind === 'signed-out') await signOut();
      else {
        setError(problem);
        setAnswer('failed');
      }
    } finally {
      if (mine === newest.current) setRefreshing(false);
    }
  }, [load, signOut]);

  // Not useFocusEffect: right after sign-in swaps the screens it can miss that
  // the new screen has focus, and then the first load never starts.
  const focused = useIsFocused();
  // Set while drawing, so that not even the first picture after a return passes off what was known before as fresh.
  const [drawn, setDrawn] = useState(focused);
  if (drawn !== focused) {
    setDrawn(focused);
    setAnswer('awaited');
  }
  useEffect(() => {
    if (!focused) return;
    void run();
    return () => {
      newest.current++;
      setRefreshing(false);
    };
  }, [focused, run]);

  return {
    data,
    error,
    answer,
    refreshing,
    refresh: useCallback(() => {
      setRefreshing(true);
      void run();
    }, [run]),
    replace: useCallback((value: T) => {
      newest.current++;
      setData(value);
      setError(null);
      setAnswer('fresh');
      setRefreshing(false);
    }, []),
  };
}
