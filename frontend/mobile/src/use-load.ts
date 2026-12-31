import { useIsFocused } from 'expo-router';
import { useCallback, useEffect, useRef, useState } from 'react';

import { ApiError } from '@/api';
import { useSession } from '@/session';

export interface Loaded<T> {
  data: T | null;
  /** Set when the last load failed. `data` keeps what was loaded before. */
  error: ApiError | null;
  refreshing: boolean;
  refresh: () => void;
  /** Shows a value the server just returned, without loading again. */
  replace: (data: T) => void;
}

export function toApiError(error: unknown): ApiError {
  return error instanceof ApiError ? error : new ApiError('unknown', String(error));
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
  const [refreshing, setRefreshing] = useState(false);
  // Only the newest load may write, so a slow old answer can't undo a new one.
  const newest = useRef(0);

  const run = useCallback(async () => {
    const mine = ++newest.current;
    try {
      const value = await load();
      if (mine !== newest.current) return;
      setData(value);
      setError(null);
    } catch (thrown) {
      if (mine !== newest.current) return;
      const problem = toApiError(thrown);
      if (problem.kind === 'signed-out') await signOut();
      else setError(problem);
    } finally {
      if (mine === newest.current) setRefreshing(false);
    }
  }, [load, signOut]);

  // Not useFocusEffect: right after sign-in swaps the screens it can miss that
  // the new screen has focus, and then the first load never starts.
  const focused = useIsFocused();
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
    refreshing,
    refresh: useCallback(() => {
      setRefreshing(true);
      void run();
    }, [run]),
    replace: useCallback((value: T) => {
      newest.current++;
      setData(value);
      setError(null);
      setRefreshing(false);
    }, []),
  };
}
