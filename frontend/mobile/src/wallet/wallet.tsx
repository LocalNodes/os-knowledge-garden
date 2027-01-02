import { createContext, use, useCallback, useEffect, useRef, useState, type PropsWithChildren } from 'react';
import { BackHandler, KeyboardAvoidingView, Platform, ScrollView, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import { newId } from '@/phone';
import { useSession } from '@/session';
import { Button, Type } from '@/ui/components';
import { isOurs } from '@/site-address';
import { color, space } from '@/ui/theme';
import { WalletPage, type Page } from '@/wallet/page';
import {
  firstAccount,
  hear,
  holderOf,
  isHolder,
  listen,
  refusal,
  showsWallet,
  tell,
  type WalletMethod,
} from '@/wallet/talk';

/** Long enough for a slow connection to load the wallet. */
const LOADS_WITHIN = 30_000;
/** The wallet says at once that it shows something. After this it won't. */
const SHOWS_WITHIN = 15_000;
/** By now the person has seen what the wallet shows, or sees that it shows nothing. */
const LOOKS_EMPTY_AFTER = 20_000;

export class WalletClosed extends Error {}
export class WalletUnreachable extends Error {}
export const PERSONS_NO = 4001;

/** The person said no, or with a `code` the wallet did by itself. */
export class WalletRefused extends Error {
  constructor(readonly code: number | null = null) {
    super();
  }

  get byPerson(): boolean {
    return this.code === null || this.code === PERSONS_NO;
  }
}

/** Something else is still waiting for the wallet. */
export class WalletBusy extends Error {}

/** False where there is no web view to show the wallet in. */
export const hasWallet = WalletPage !== null;

/** `about` stands over the wallet and says what it is opened for. */
export type Ask = (method: WalletMethod, params?: unknown[], about?: string) => Promise<unknown>;

export interface Wallet {
  ask: Ask;
  /**
   * The address of the wallet that is open, after the person has signed in to it. With an `account`, they needn't if the
   * wallet still has that one open. Null has them start over, and without one it is whoever signed in on this page.
   */
  signIn: (about: string, account?: string | null) => Promise<string>;
  /** Forgets who is signed in, so that the next `signIn` starts over. */
  signOut: () => void;
}

/** The codes for a request that was wrong in itself. */
const OUR_MISTAKE = [-32600, -32601, -32602];
/** What to tell someone after a `WalletRefused`, with what that means for what they were doing. */
export function refusedText({ code, byPerson }: WalletRefused, so: string): string {
  if (code === null || byPerson) return `Your wallet didn't approve it, so ${so}.`;
  const why = `The wallet couldn't do it (error ${code}), so ${so}.`;
  return OUR_MISTAKE.includes(code) ? `${why} That's our mistake, not yours.` : `${why} Try again.`;
}

/**
 * Lends the wallet to one piece of work at a time, so that an approval is only ever asked for under its own words.
 * `site` is the community that asks, and the wallet shows it. Nothing more is asked once `wanted` says no, such as when the person has left the screen.
 */
export type WithWallet = <T>(site: string, wanted: () => boolean, work: (wallet: Wallet) => Promise<T>) => Promise<T>;

const WalletContext = createContext<WithWallet | null>(null);

/** Asks the member's WaaP wallet, which opens over the app whenever there is something to approve. */
export function useWallet(): WithWallet {
  const withWallet = use(WalletContext);
  if (!withWallet) throw new Error('useWallet needs a WalletProvider');
  return withWallet;
}

interface Waiting {
  shows: boolean;
  /** The wallet said that it shows the question. */
  seen: boolean;
  answer: (data: unknown) => void;
  fail: (error: Error) => void;
}

export function WalletProvider({ children }: PropsWithChildren) {
  const insets = useSafeAreaInsets();
  /** The key of the wallet page that is open. None is until it is needed, or after one has failed or been closed. */
  const [visit, setVisit] = useState<{ key: string; site: string } | null>(null);
  /** The community the wallet is open for. */
  const host = useRef('');
  const [shown, setShown] = useState(false);
  const [about, setAbout] = useState('');
  const [long, setLong] = useState(false);
  useEffect(() => {
    setLong(false);
    if (!shown) return;
    const timer = setTimeout(() => setLong(true), LOOKS_EMPTY_AFTER);
    return () => clearTimeout(timer);
  }, [shown, about]);
  const view = useRef<Page>(null);
  const waiting = useRef(new Map<string, Waiting>());
  const ready = useRef(false);
  /**
   * Who signed in on the wallet page that is open. WaaP keeps people signed in, also after they sign out of the community
   * or close the app, so someone else's wallet may be open there. It is used only if it is the one that is asked for.
   */
  const open = useRef<string | null>(null);
  const whenReady = useRef<(() => void)[]>([]);

  const key = useRef('');
  /** How often the wallet has ended, and why it last did. Work that began before that is over, whatever it waits for. */
  const ended = useRef<{ times: number; error: Error }>({ times: 0, error: new WalletClosed() });
  const say = useCallback((message: object) => view.current?.injectJavaScript(tell(message, key.current)), []);

  /** Ends everything that was asked, so that a late answer can't count for a later question. */
  const end = useCallback((error: Error) => {
    ended.current = { times: ended.current.times + 1, error };
    const all = [...waiting.current.values()];
    waiting.current.clear();
    whenReady.current = [];
    ready.current = false;
    open.current = null;
    setShown(false);
    key.current = '';
    setVisit(null);
    all.forEach(({ fail }) => fail(error));
  }, []);

  // Whatever was open belongs to the person who just left.
  const { api, visiting, site: where, account: theirs } = useSession();
  // A visitor has no wallet here yet, and signing in mustn't end the one they just used for it.
  const member = visiting ? null : api;
  useEffect(() => {
    if (!member) return;
    // The wallet someone signs in with stays open for what they do next. One left from another attempt doesn't.
    if (!theirs || open.current !== theirs || host.current !== where) end(new WalletClosed());
    return () => end(new WalletClosed());
  }, [member, where, theirs, end]);

  const ask = useCallback<Ask>(
    (method, params = [], about = '') =>
      new Promise((answer, fail) => {
        if (!WalletPage) return fail(new WalletUnreachable());
        const id = newId();
        waiting.current.set(id, { answer, fail, shows: showsWallet(method), seen: false });
        const send = () => {
          if (__DEV__) console.log('Asked the wallet', method);
          say({ messageType: 'request', id, method, params, interactionRequired: showsWallet(method) });
          if (showsWallet(method))
            setTimeout(() => {
              if (waiting.current.get(id)?.seen === false) end(new WalletUnreachable());
            }, SHOWS_WITHIN);
        };
        if (showsWallet(method)) {
          setAbout(about);
          setShown(true);
        }
        setTimeout(() => {
          // People take their time to approve. A question they never see gets a quick answer or none.
          if (waiting.current.has(id) && !(ready.current && showsWallet(method))) end(new WalletUnreachable());
        }, LOADS_WITHIN);
        if (ready.current) return send();
        whenReady.current.push(send);
        key.current ||= newId();
        setVisit({ key: key.current, site: host.current });
      }),
    [end, say],
  );

  const taken = useRef(false);
  const withWallet = useCallback<WithWallet>(
    async (site, wanted, work) => {
      if (!isOurs(site)) throw new WalletUnreachable();
      if (taken.current) throw new WalletBusy();
      taken.current = true;
      // A wallet that is open for one community never answers another.
      if (key.current && host.current !== site) end(new WalletClosed());
      host.current = site;
      const { times } = ended.current;
      const goesOn = () => {
        // A new page would know nothing of who signed in on the last one, so the work has to start over there.
        if (ended.current.times !== times) throw ended.current.error;
        if (!wanted()) throw new WalletClosed();
      };
      try {
        const askNow: Ask = async (...question) => {
          goesOn();
          const said = await ask(...question);
          // What was approved for a screen they have left goes nowhere.
          goesOn();
          return said;
        };
        return await work({
          ask: askNow,
          signIn: async (about, account = open.current) => {
            const known = account?.toLowerCase();
            const unlessRefused = (error: unknown) => {
              if (!(error instanceof WalletRefused)) throw error;
            };
            // A wallet that won't say who is signed in has them start over.
            const now = known && firstAccount(await askNow('eth_accounts').catch(unlessRefused));
            if (known && now === known) return (open.current = known);
            open.current = null;
            // It may refuse this when nobody is signed in. What counts is that it then says so.
            await askNow('logout').catch(unlessRefused);
            if (firstAccount(await askNow('eth_accounts')) !== null) throw new WalletUnreachable();
            await askNow('login', [], about);
            // Right after signing in the wallet may need a moment to say who they are.
            const next =
              firstAccount(await askNow('eth_accounts')) ||
              (await new Promise((done) => setTimeout(done, 1000)), firstAccount(await askNow('eth_accounts')));
            if (!next) throw new WalletRefused();
            return (open.current = next);
          },
          signOut: () => end(new WalletClosed()),
        });
      } finally {
        taken.current = false;
      }
    },
    [ask, end],
  );

  /** Nothing that an earlier page still reports can end the one that is open now. */
  const endVisit = (of: string, error: Error) => {
    if (key.current === of) end(error);
  };

  const heard = (text: string, of: string) => {
    if (key.current !== of) return;
    const said = hear(text, of);
    if (!said) return;
    if (said.kind === 'ready') {
      if (ready.current) return;
      ready.current = true;
      say({
        messageType: 'request',
        id: newId(),
        method: 'set_custom_config',
        params: [{ authenticationMethods: ['email'], allowedSocials: [], styles: { darkMode: false } }],
      });
      whenReady.current.splice(0).forEach((send) => send());
    } else if (said.kind === 'gone') end(new WalletUnreachable());
    else if (said.kind === 'show') {
      waiting.current.forEach((one) => (one.seen ||= one.shows));
      setShown(waiting.current.size > 0);
    }
    // Until it answers, the panel stays, so that people can always close it.
    else if (said.kind === 'hide') setShown([...waiting.current.values()].some(({ shows }) => shows));
    else if (said.kind === 'answer') {
      const asked = waiting.current.get(said.id);
      if (!asked) return;
      waiting.current.delete(said.id);
      if (waiting.current.size === 0) setShown(false);
      if (said.error) {
        if (__DEV__) console.log('The wallet refused', said.error);
        asked.fail(new WalletRefused(refusal(said.error)));
      } else asked.answer(said.data);
    }
  };

  // Android's Back closes the wallet, not the screen behind it.
  useEffect(() => {
    if (!shown) return;
    const back = BackHandler.addEventListener('hardwareBackPress', () => {
      end(new WalletClosed());
      return true;
    });
    return () => back.remove();
  }, [shown, end]);

  /** The page listens only once its own code runs, so it is asked until it answers. */
  const greet = (of: string, left = 60) => {
    if (key.current !== of || ready.current || left === 0) return;
    say({ messageType: 'notification', data: 'ready' });
    setTimeout(() => greet(of, left - 1), 500);
  };

  return (
    <WalletContext value={withWallet}>
      {children}
      {WalletPage && visit ? (
        <KeyboardAvoidingView
          behavior={Platform.OS === 'ios' ? 'padding' : undefined}
          accessibilityViewIsModal={shown}
          accessibilityElementsHidden={!shown}
          importantForAccessibility={shown ? 'yes' : 'no-hide-descendants'}
          pointerEvents={shown ? 'auto' : 'none'}
          style={{
            position: 'absolute',
            inset: 0,
            justifyContent: 'flex-end',
            backgroundColor: 'rgba(0, 0, 0, 0.5)',
            opacity: shown ? 1 : 0,
          }}>
          <View
            style={{
              flex: 1,
              maxHeight: 720,
              width: '100%',
              maxWidth: 480,
              alignSelf: 'center',
              marginTop: insets.top + space.md,
              paddingBottom: insets.bottom,
              backgroundColor: color.surface,
              borderTopLeftRadius: 24,
              borderTopRightRadius: 24,
              overflow: 'hidden',
            }}>
            <View
              style={{
                flexDirection: 'row',
                alignItems: 'center',
                justifyContent: 'space-between',
                padding: space.sm,
              }}>
              {/* With large letters this may be long. The wallet's own buttons need the room. */}
              <ScrollView style={{ flex: 1, maxHeight: 132 }}>
                <Type tone="label">Your wallet</Type>
                {about ? <Type tone="small">{about}</Type> : null}
                {long ? <Type tone="small">Is it empty below? Press Close and try again.</Type> : null}
              </ScrollView>
              <Button label="Close" kind="quiet" onPress={() => end(new WalletClosed())} />
            </View>
            <WalletPage
              key={visit.key}
              ref={view}
              source={{ uri: holderOf(visit.site) }}
              // Anything left out here would open in another app before the check below sees it.
              originWhitelist={['*']}
              injectedJavaScript={listen(visit.key, visit.site)}
              onShouldStartLoadWithRequest={({ url, isTopFrame }) => isTopFrame === false || isHolder(url, visit.site)}
              // Another page in the place of the one that was asked can't answer for it.
              onLoadStart={() => {
                if (ready.current) endVisit(visit.key, new WalletUnreachable());
              }}
              onLoadEnd={() => greet(visit.key)}
              onError={() => endVisit(visit.key, new WalletUnreachable())}
              onHttpError={({ nativeEvent }) => {
                if (isHolder(nativeEvent.url, visit.site)) endVisit(visit.key, new WalletUnreachable());
              }}
              onContentProcessDidTerminate={() => endVisit(visit.key, new WalletUnreachable())}
              onRenderProcessGone={() => endVisit(visit.key, new WalletUnreachable())}
              onMessage={({ nativeEvent }) => heard(nativeEvent.data, visit.key)}
              setSupportMultipleWindows={false}
              style={{ flex: 1, backgroundColor: color.surface }}
            />
          </View>
        </KeyboardAvoidingView>
      ) : null}
    </WalletContext>
  );
}
