import { createContext, use, useCallback, useEffect, useMemo, useRef, useState, type PropsWithChildren } from 'react';
import { AppState } from 'react-native';

import type { CommunityApi } from '@/api';
import { endWaiting, finishSignIn, forget, restore, signInTo, type Connection } from '@/connect';

interface SessionState {
  /** True until the phone's saved session has been read. */
  loading: boolean;
  site: string | null;
  api: CommunityApi | null;
  /** False when the person closed the site's page before the end. */
  signIn: (site: string) => Promise<boolean>;
  /** Goes on with a sign-in that came back to the app as a link. */
  finish: (url: string) => Promise<void>;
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
  const [connection, setConnection] = useState<Connection | null>(null);
  // The connection in use right now, so that a late answer to an old one can't end it.
  const current = useRef<Connection | null>(null);
  const connect = useCallback((next: Connection | null) => {
    current.current = next;
    setConnection(next);
  }, []);
  const leaving = useRef<Promise<void>>(Promise.resolve());

  useEffect(() => {
    restore()
      .then(connect)
      // An unreadable keychain means signing in again, not a stuck launch.
      .catch(() => connect(null))
      .finally(() => setLoading(false));
    void endWaiting();
    // Someone who signed out offline is signed out on the site once the phone is back.
    const watch = AppState.addEventListener('change', (state) => {
      if (state === 'active') void endWaiting();
    });
    return () => watch.remove();
  }, [connect]);

  const signIn = useCallback(
    async (site: string) => {
      // Signing out clears the phone last, and must not clear the new session.
      await leaving.current;
      const next = await signInTo(site);
      if (next) connect(next);
      return next !== null;
    },
    [connect],
  );

  const finish = useCallback(
    async (url: string) => {
      await leaving.current;
      connect(await finishSignIn(url));
    },
    [connect],
  );

  const signOut = useCallback(() => {
    if (connection && current.current === connection) {
      connect(null);
      leaving.current = forget(connection);
    }
    return leaving.current;
  }, [connection, connect]);

  const value = useMemo(
    () => ({ loading, site: connection?.site ?? null, api: connection?.api ?? null, signIn, finish, signOut }),
    [loading, connection, signIn, finish, signOut],
  );
  return <SessionContext value={value}>{children}</SessionContext>;
}
