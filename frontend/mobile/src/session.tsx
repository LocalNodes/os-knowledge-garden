import { createContext, use, useCallback, useEffect, useMemo, useRef, useState, type PropsWithChildren } from 'react';
import { AppState } from 'react-native';

import type { CommunityApi } from '@/api';
import {
  endWaiting,
  finishSignIn,
  forget,
  joinAs,
  restore,
  signInTo,
  visit as visitSite,
  type Connection,
  type LendWallet,
} from '@/connect';
import type { NewHere } from '@/wallet/sign-in';

interface SessionState {
  /** True until the phone's saved session has been read. */
  loading: boolean;
  site: string | null;
  /** The community to sign in to: the one that is open, or else the one that was chosen last since the app started. */
  signInSite: string | null;
  api: CommunityApi | null;
  /** They look around and aren't signed in. */
  visiting: boolean;
  /** The wallet they signed in with in the app, if they did. */
  account: string | null;
  /** Right after signing in, when the site would like to know their email address. */
  emailTicket: string | null;
  /** Opens a community without signing in. False when it asks everyone to sign in first. */
  visit: (site: string) => Promise<boolean>;
  /** Uses the wallet in the app when it is lent. False when the person closed the site's page before the end. */
  signIn: (site: string, lend: LendWallet | null) => Promise<boolean>;
  /** Goes on with a sign-in that came back to the app as a link. */
  finish: (url: string) => Promise<void>;
  /** Makes someone new a member and signs them in. */
  join: (newHere: NewHere) => Promise<void>;
  signOut: () => Promise<void>;
}

const SessionContext = createContext<SessionState | null>(null);

export function useSession(): SessionState {
  const value = use(SessionContext);
  if (!value) throw new Error('useSession needs a SessionProvider above it');
  return value;
}

/** For screens that are only reachable inside a community. */
export function useCommunityApi(): CommunityApi {
  const { api } = useSession();
  if (!api) throw new Error('useCommunityApi was used on a signed-out screen');
  return api;
}

export function SessionProvider({ children }: PropsWithChildren) {
  const [loading, setLoading] = useState(true);
  const [connection, setConnection] = useState<Connection | null>(null);
  const [chosen, setChosen] = useState<string | null>(null);
  // The connection in use right now, so that a late answer to an old one can't end it.
  const current = useRef<Connection | null>(null);
  const signedIn = useCallback(() => current.current !== null && !current.current.visiting, []);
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

  // Each waits for signing out, which clears the phone last and must not clear the new session. Someone who is signed in
  // signs out before the next sign-in.
  const visit = useCallback(
    async (site: string) => {
      await leaving.current;
      if (current.current !== null) return true;
      const open = await visitSite(site, connect);
      if (!open) setChosen(site);
      return open;
    },
    [connect],
  );

  const signIn = useCallback(
    async (site: string, lend: LendWallet | null) => {
      await leaving.current;
      return signedIn() || signInTo(site, lend, connect);
    },
    [connect, signedIn],
  );

  const finish = useCallback(
    async (url: string) => {
      await leaving.current;
      if (!signedIn()) await finishSignIn(url, connect);
    },
    [connect, signedIn],
  );

  const join = useCallback(
    async (newHere: NewHere) => {
      await leaving.current;
      if (!signedIn()) await joinAs(newHere, connect);
    },
    [connect, signedIn],
  );

  const signOut = useCallback(() => {
    if (connection && current.current === connection) {
      connect(null);
      leaving.current = forget(connection);
    }
    return leaving.current;
  }, [connection, connect]);

  const value = useMemo(
    () => ({
      loading,
      site: connection?.site ?? null,
      signInSite: connection?.site ?? chosen,
      account: connection?.account ?? null,
      emailTicket: connection?.emailTicket ?? null,
      api: connection?.api ?? null,
      visiting: connection?.visiting ?? false,
      visit,
      signIn,
      finish,
      join,
      signOut,
    }),
    [loading, connection, chosen, visit, signIn, finish, join, signOut],
  );
  return <SessionContext value={value}>{children}</SessionContext>;
}
