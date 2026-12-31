import { createContext, use, useCallback, useEffect, useMemo, useState, type PropsWithChildren } from 'react';

import type { CommunityApi } from '@/api';
import { openApi, parseSavedSession, signInTo, type SavedSession } from '@/connect';
import { storage } from '@/storage';

const KEY = 'localnodes.session';

interface SessionState {
  /** True until the phone's saved session has been read. */
  loading: boolean;
  site: string | null;
  api: CommunityApi | null;
  signIn: (site: string) => Promise<void>;
  signOut: () => Promise<void>;
}

const SessionContext = createContext<SessionState | null>(null);

export function useSession(): SessionState {
  const value = use(SessionContext);
  if (!value) throw new Error('useSession needs a SessionProvider above it');
  return value;
}

/** For screens that are only reachable when signed in. */
export function useCommunityApi(): CommunityApi {
  const { api } = useSession();
  if (!api) throw new Error('useCommunityApi was used on a signed-out screen');
  return api;
}

export function SessionProvider({ children }: PropsWithChildren) {
  const [loading, setLoading] = useState(true);
  const [saved, setSaved] = useState<SavedSession | null>(null);

  useEffect(() => {
    storage
      .get(KEY)
      .then((text) => setSaved(parseSavedSession(text)))
      // An unreadable keychain means signing in again, not a stuck launch.
      .catch(() => setSaved(null))
      .finally(() => setLoading(false));
  }, []);

  const signIn = useCallback(async (site: string) => {
    const session = await signInTo(site);
    await storage.set(KEY, JSON.stringify(session));
    setSaved(session);
  }, []);

  const signOut = useCallback(async () => {
    try {
      await storage.remove(KEY);
    } finally {
      setSaved(null);
    }
  }, []);

  const api = useMemo(() => (saved ? openApi(saved) : null), [saved]);
  const value = useMemo(
    () => ({ loading, site: saved?.site ?? null, api, signIn, signOut }),
    [loading, saved, api, signIn, signOut],
  );
  return <SessionContext value={value}>{children}</SessionContext>;
}
