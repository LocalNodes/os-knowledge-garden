import { createContext, use, useCallback, useMemo, useRef, useState, type PropsWithChildren } from 'react';
import { KeyboardAvoidingView, Platform, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import { newId } from '@/phone';
import { Button, Type } from '@/ui/components';
import { color, space } from '@/ui/theme';
import { WalletPage, type Page } from '@/wallet/page';
import { hear, isWallet, LISTEN, showsWallet, tell, WALLET, type WalletMethod } from '@/wallet/talk';

/** Long enough for a slow connection to load the wallet. */
const LOADS_WITHIN = 30_000;

export class WalletClosed extends Error {}
export class WalletUnreachable extends Error {}
/** The wallet said no, or the person did. */
export class WalletRefused extends Error {}

type Ask = (method: WalletMethod, params?: unknown[]) => Promise<unknown>;

const WalletContext = createContext<Ask | null>(null);

/** Asks the member's WaaP wallet, which opens over the app whenever there is something to approve. */
export function useWallet(): Ask {
  const ask = use(WalletContext);
  if (!ask) throw new Error('useWallet needs a WalletProvider');
  return ask;
}

interface Waiting {
  answer: (data: unknown) => void;
  fail: (error: Error) => void;
}

export function WalletProvider({ children }: PropsWithChildren) {
  const insets = useSafeAreaInsets();
  /** Each number is a fresh wallet page. Zero is none: it loads only once it is needed. */
  const [visit, setVisit] = useState(0);
  const [shown, setShown] = useState(false);
  const view = useRef<Page>(null);
  const waiting = useRef(new Map<string, Waiting>());
  const ready = useRef(false);
  const whenReady = useRef<(() => void)[]>([]);

  const say = useCallback((message: object) => view.current?.injectJavaScript(tell(message)), []);

  /** Ends everything that was asked, so that a late answer can't count for a later question. */
  const end = useCallback((error: Error) => {
    const all = [...waiting.current.values()];
    waiting.current.clear();
    whenReady.current = [];
    ready.current = false;
    setShown(false);
    setVisit((last) => last + 1);
    all.forEach(({ fail }) => fail(error));
  }, []);

  const ask = useCallback<Ask>(
    (method, params = []) =>
      new Promise((answer, fail) => {
        if (!WalletPage) return fail(new WalletUnreachable());
        const id = newId();
        waiting.current.set(id, { answer, fail });
        const send = () =>
          say({ messageType: 'request', id, method, params, interactionRequired: showsWallet(method) });
        if (showsWallet(method)) setShown(true);
        if (ready.current) return send();
        whenReady.current.push(send);
        setVisit((last) => last || 1);
        setTimeout(() => {
          if (!ready.current && waiting.current.has(id)) end(new WalletUnreachable());
        }, LOADS_WITHIN);
      }),
    [end, say],
  );

  const heard = (text: string) => {
    const said = hear(text);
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
    } else if (said.kind === 'show') setShown(true);
    else if (said.kind === 'hide') setShown(false);
    else if (said.kind === 'answer') {
      const asked = waiting.current.get(said.id);
      if (!asked) return;
      waiting.current.delete(said.id);
      if (waiting.current.size === 0) setShown(false);
      if (said.error) asked.fail(new WalletRefused());
      else asked.answer(said.data);
    }
  };

  /** The page listens only once its own code runs, so it is asked until it answers. */
  const greet = (left = 40) => {
    if (ready.current || left === 0) return;
    say({ messageType: 'notification', data: 'ready' });
    setTimeout(() => greet(left - 1), 500);
  };

  return (
    <WalletContext value={useMemo(() => ask, [ask])}>
      {children}
      {WalletPage && visit > 0 ? (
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
              <Type tone="label">Your wallet</Type>
              <Button label="Close" kind="quiet" onPress={() => end(new WalletClosed())} />
            </View>
            <WalletPage
              key={visit}
              ref={view}
              source={{ uri: `${WALLET}/iframe` }}
              originWhitelist={[WALLET]}
              injectedJavaScriptBeforeContentLoaded={LISTEN}
              injectedJavaScript={LISTEN}
              onShouldStartLoadWithRequest={({ url, isTopFrame }) => isTopFrame === false || isWallet(url)}
              onLoadEnd={() => greet()}
              onError={() => end(new WalletUnreachable())}
              onContentProcessDidTerminate={() => end(new WalletUnreachable())}
              onRenderProcessGone={() => end(new WalletUnreachable())}
              onMessage={({ nativeEvent }) => {
                if (isWallet(nativeEvent.url)) heard(nativeEvent.data);
              }}
              setSupportMultipleWindows={false}
              style={{ flex: 1, backgroundColor: color.surface }}
            />
          </View>
        </KeyboardAvoidingView>
      ) : null}
    </WalletContext>
  );
}
