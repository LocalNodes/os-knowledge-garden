import { useCallback, useRef, useState } from 'react';

import type { ApiError, Page } from '@/api';
import { useSession } from '@/session';
import { toApiError, useLoad } from '@/use-load';

export interface Pages<T> {
  items: T[] | null;
  /** Set when the last load failed. `items` keeps what was loaded before. */
  error: ApiError | null;
  refreshing: boolean;
  refresh: () => void;
  /** Null at the end of the list. */
  showMore: (() => void) | null;
  busy: boolean;
  /** Puts something the person just made at the end, without loading again. */
  add: (item: T) => void;
}

/** The site checks who may see what after it has counted, so a part can come back empty before the end. */
const MOST_EMPTY = 5;

async function filled<T>(load: (after?: string) => Promise<Page<T>>, after?: string): Promise<Page<T>> {
  let page = await load(after);
  for (let tries = 0; page.items.length === 0 && page.next !== null && tries < MOST_EMPTY; tries++) {
    page = await load(page.next);
  }
  return page;
}

/** A long list, loaded in parts. `load` must be stable (wrap it in useCallback). */
export function usePages<T>(load: (after?: string) => Promise<Page<T>>): Pages<T> {
  const { signOut } = useSession();
  /** Once someone has asked for more, coming back to the screen keeps their place instead of starting over. */
  const grown = useRef<{ load: typeof load; page: Page<T> } | null>(null);
  const first = useLoad(
    useCallback(async () => (grown.current?.load === load ? grown.current.page : filled(load)), [load]),
  );
  const { data, replace, refresh } = first;
  const [busy, setBusy] = useState(false);
  const [moreError, setMoreError] = useState<ApiError | null>(null);

  const showMore = async (after: string, before: T[]) => {
    setBusy(true);
    setMoreError(null);
    try {
      const { items, next } = await filled(load, after);
      const page = { items: [...before, ...items], next };
      grown.current = { load, page };
      replace(page);
    } catch (thrown) {
      const error = toApiError(thrown);
      if (error.kind === 'signed-out') await signOut();
      else setMoreError(error);
    } finally {
      setBusy(false);
    }
  };

  return {
    items: data?.items ?? null,
    error: first.error ?? moreError,
    refreshing: first.refreshing,
    refresh: useCallback(() => {
      grown.current = null;
      setMoreError(null);
      refresh();
    }, [refresh]),
    showMore: data && data.next !== null ? () => void showMore(data.next!, data.items) : null,
    busy,
    add: (item) => {
      if (!data) return refresh();
      const page = { items: [...data.items, item], next: data.next };
      grown.current = { load, page };
      replace(page);
    },
  };
}
