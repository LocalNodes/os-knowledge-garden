import { createContext, use, useCallback, useEffect, useRef, useState, type PropsWithChildren } from 'react';
import { BackHandler, KeyboardAvoidingView, Platform, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import { newId } from '@/phone';
import { useSession } from '@/session';
import { Button, Type } from '@/ui/components';
import { color, space } from '@/ui/theme';
import { WalletPage, type Page } from '@/wallet/page';
import { firstAccount, hear, isWallet, listen, showsWallet, tell, WALLET, type WalletMethod } from '@/wallet/talk';

/** Long enough for a slow connection to load the wallet. */
const LOADS_WITHIN = 30_000;

export class WalletClosed extends Error {}
export class WalletUnreachable extends Error {}
/** The wallet said no, or the person did. */
export class WalletRefused extends Error {}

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

/**
 * Lends the wallet to one piece of work at a time, so that an approval is only ever asked for under its own words.
 * Nothing more is asked once `wanted` says no, such as when the person has left the screen.
 */
export type WithWallet = <T>(wanted: () => boolean, work: (wallet: Wallet) => Promise<T>) => Promise<T>;

const WalletContext = createContext<WithWallet | null>(null);

/** Asks the member's WaaP wallet, which opens over the app whenever there is something to approve. */
export function useWallet(): WithWallet {
  const withWallet = use(WalletContext);
  if (!withWallet) throw new Error('useWallet needs a WalletProvider');
  return withWallet;
}

interface Waiting {
  shows: boolean;
  answer: (data: unknown) => void;
  fail: (error: Error) => void;
}

export function WalletProvider({ children }: PropsWithChildren) {
  const insets = useSafeAreaInsets();
  /** The key of the wallet page that is open. None is until it is needed, or after one has failed or been closed. */
  const [visit, setVisit] = useState<string | null>(null);
  const [shown, setShown] = useState(false);
  const [about, setAbout] = useState('');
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
  const { api, account: theirs } = useSession();
  useEffect(() => {
    if (!api) return;
    // The wallet someone signs in with stays open for what they do next. One left from another attempt doesn't.
    if (open.current !== theirs) end(new WalletClosed());
    return () => end(new WalletClosed());
  }, [api, theirs, end]);

  const ask = useCallback<Ask>(
    (method, params = [], about = '') =>
      new Promise((answer, fail) => {
        if (!WalletPage) return fail(new WalletUnreachable());
        const id = newId();
        waiting.current.set(id, { answer, fail, shows: showsWallet(method) });
        const send = () =>
          say({ messageType: 'request', id, method, params, interactionRequired: showsWallet(method) });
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
        setVisit(key.current);
      }),
    [end, say],
  );

  const taken = useRef(false);
  const withWallet = useCallback<WithWallet>(
    async (wanted, work) => {
      if (taken.current) throw new WalletBusy();
      taken.current = true;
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
            const next = firstAccount(await askNow('eth_accounts'));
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
    } else if (said.kind === 'show') setShown(waiting.current.size > 0);
    // Until it answers, the panel stays, so that people can always close it.
    else if (said.kind === 'hide') setShown([...waiting.current.values()].some(({ shows }) => shows));
    else if (said.kind === 'answer') {
      const asked = waiting.current.get(said.id);
      if (!asked) return;
      waiting.current.delete(said.id);
      if (waiting.current.size === 0) setShown(false);
      if (said.error) asked.fail(new WalletRefused());
      else asked.answer(said.data);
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
  const greet = (of: string, left = 40) => {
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
              <View style={{ flex: 1 }}>
                <Type tone="label">Your wallet</Type>
                {about ? <Type tone="small">{about}</Type> : null}
              </View>
              <Button label="Close" kind="quiet" onPress={() => end(new WalletClosed())} />
            </View>
            <WalletPage
              key={visit}
              ref={view}
              source={{ uri: `${WALLET}/iframe` }}
              // Anything left out here would open in another app before the check below sees it.
              originWhitelist={['*']}
              injectedJavaScriptBeforeContentLoaded={listen(visit)}
              injectedJavaScript={listen(visit)}
              onShouldStartLoadWithRequest={({ url, isTopFrame }) => isTopFrame === false || isWallet(url)}
              // Another page in the place of the one that was asked can't answer for it.
              onLoadStart={() => {
                if (ready.current) endVisit(visit, new WalletUnreachable());
              }}
              onLoadEnd={() => greet(visit)}
              onError={() => endVisit(visit, new WalletUnreachable())}
              onContentProcessDidTerminate={() => endVisit(visit, new WalletUnreachable())}
              onRenderProcessGone={() => endVisit(visit, new WalletUnreachable())}
              onMessage={({ nativeEvent }) => heard(nativeEvent.data, visit)}
              setSupportMultipleWindows={false}
              style={{ flex: 1, backgroundColor: color.surface }}
            />
          </View>
        </KeyboardAvoidingView>
      ) : null}
    </WalletContext>
  );
}
