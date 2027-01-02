import { router, useLocalSearchParams } from 'expo-router';
import { useEffect, useRef, useState } from 'react';
import { View } from 'react-native';

import { Superseded } from '@/connect';
import { signInProblem } from '@/messages';
import { REDIRECT } from '@/oauth';
import { useSession } from '@/session';
import { Button, Notice, StageScreen, Type } from '@/ui/components';
import { Ring } from '@/ui/ring';
import { space, stage } from '@/ui/theme';
import { NewHere } from '@/wallet/sign-in';
import { hasWallet, refusedText, useWallet, WalletClosed, WalletRefused, WalletUnreachable } from '@/wallet/wallet';

/** What was asked or went wrong for one community never stands under the name of another. */
export default function SignIn() {
  const { signInSite } = useSession();
  return <SignInTo key={signInSite} site={signInSite} />;
}

/** `site` is never one from a link, which anyone can make. */
function SignInTo({ site }: { site: string | null }) {
  const { signIn, finish, join } = useSession();
  // Someone who joined through their email comes back here from the phone's own browser.
  const { state, code, error } = useLocalSearchParams<{ state?: string; code?: string; error?: string }>();
  const [problem, setProblem] = useState<string | null>(null);
  const [unfinished, setUnfinished] = useState(false);
  const [newHere, setNewHere] = useState<NewHere | null>(null);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    if (!state) return;
    const answer = new URLSearchParams({ state, ...(code ? { code } : null), ...(error ? { error } : null) });
    // Used once; the address must not be tried again when this screen returns.
    router.setParams({ state: undefined, code: undefined, error: undefined });
    setBusy(true);
    finish(`${REDIRECT}?${answer}`)
      .catch((thrown) => {
        if (!(thrown instanceof Superseded)) setProblem(signInProblem(thrown));
      })
      .finally(() => setBusy(false));
  }, [state, code, error, finish]);

  const withWallet = useWallet();
  const running = useRef(false);
  const gone = useRef(false);
  useEffect(() => {
    gone.current = false;
    return () => void (gone.current = true);
  }, []);

  const submit = async (inApp = hasWallet) => {
    if (!site) return;
    await attempt(site, async () => {
      setUnfinished(!(await signIn(site, inApp ? (work) => withWallet(site, () => !gone.current, work) : null)));
    });
  };

  const onWebsite = unfinished ? 'Continue on the website' : 'Sign in on the website';

  const attempt = async (site: string, steps: () => Promise<void>) => {
    // The keyboard can send the form too, so busy buttons aren't enough.
    if (running.current) return;
    running.current = true;
    setProblem(null);
    setUnfinished(false);
    setBusy(true);
    try {
      await steps();
    } catch (thrown) {
      setNewHere(thrown instanceof NewHere ? thrown : null);
      if (thrown instanceof NewHere) return;
      if (thrown instanceof WalletRefused) setProblem(refusedText(thrown, "you're not signed in"));
      else if (thrown instanceof WalletUnreachable)
        setProblem("Your wallet didn't load. Check your connection and try again.");
      else if (!(thrown instanceof WalletClosed || thrown instanceof Superseded))
        setProblem(signInProblem(thrown, site));
    } finally {
      running.current = false;
      setBusy(false);
    }
  };

  if (newHere)
    return (
      <StageScreen
        stage={
          <View style={{ gap: space.sm }}>
            <Ring opens onStage size={128} seats={['taken', 'taken', 'open']} />
            <Type tone="display" style={{ color: stage.text }}>
              Join {newHere.community}?
            </Type>
          </View>
        }>
        <Type>
          Nobody at {newHere.started.site} uses this wallet yet, so you would join as a new member. If you&apos;re a
          member already, you probably signed in with another email.
        </Type>
        <Button
          label="Join"
          description={`Join ${newHere.community}`}
          busy={busy}
          onPress={() => void attempt(newHere.started.site, () => join(newHere))}
        />
        <Button
          label="Use another email"
          kind="quiet"
          busy={busy}
          onPress={() => {
            setNewHere(null);
            void submit();
          }}
        />
      </StageScreen>
    );

  return (
    <StageScreen
      stage={
        <View style={{ gap: space.sm }}>
          <Ring opens onStage size={128} seats={['taken', 'taken', 'taken']} />
          <Type tone="display" style={{ color: stage.text }}>
            {site ? `Sign in to ${site}` : 'Sign in'}
          </Type>
          <Type style={{ color: stage['text-muted'] }}>Join groups, sign up for events, post and vote.</Type>
        </View>
      }>
      {problem ? <Notice tone="danger">{problem}</Notice> : null}
      {site ? <Button label="Sign in" busy={busy} onPress={() => void submit()} /> : null}
      {site && hasWallet ? (
        <Button
          label={onWebsite}
          description={unfinished ? onWebsite : `${onWebsite}. For another wallet, such as MetaMask`}
          kind="quiet"
          busy={busy}
          onPress={() => void submit(false)}
        />
      ) : null}
      {site ? null : <Button label="Choose your community" onPress={() => router.replace('/')} />}
      {unfinished ? (
        <Notice>
          Sign-in isn&apos;t finished. If you just joined, press {hasWallet ? onWebsite : 'Sign in'} to go on.
        </Notice>
      ) : null}
    </StageScreen>
  );
}
