import { router, useLocalSearchParams } from 'expo-router';
import { useEffect, useRef, useState } from 'react';
import { KeyboardAvoidingView, Platform, StyleSheet, TextInput, View } from 'react-native';

import { lastSite, Superseded } from '@/connect';
import { signInProblem } from '@/messages';
import { REDIRECT } from '@/oauth';
import { useSession } from '@/session';
import { parseSiteAddress, SAMPLE_SITE } from '@/site-address';
import { Button, Notice, StageScreen, Type } from '@/ui/components';
import { Ring } from '@/ui/ring';
import { color, font, radius, size, space, stage, touchTarget } from '@/ui/theme';
import { NewHere } from '@/wallet/sign-in';
import { hasWallet, refusedText, useWallet, WalletClosed, WalletRefused, WalletUnreachable } from '@/wallet/wallet';

export default function SignIn() {
  const { signIn, finish, join } = useSession();
  // Someone who joined through their email comes back here from the phone's own browser.
  const { state, code, error } = useLocalSearchParams<{ state?: string; code?: string; error?: string }>();
  const [address, setAddress] = useState<string | null>(null);
  const [problem, setProblem] = useState<string | null>(null);
  const [unfinished, setUnfinished] = useState(false);
  const [newHere, setNewHere] = useState<NewHere | null>(null);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    // Whatever the person typed meanwhile stays.
    void lastSite().then((site) => setAddress((typed) => typed ?? site ?? SAMPLE_SITE));
  }, []);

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
    const site = parseSiteAddress(address ?? '');
    if (!site) {
      setProblem(`Enter your community's web address, such as ${SAMPLE_SITE}.`);
      return;
    }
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
        topInset
        stage={
          <View style={{ gap: space.sm, paddingTop: space.lg }}>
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
    <KeyboardAvoidingView style={{ flex: 1 }} behavior={Platform.OS === 'ios' ? 'padding' : undefined}>
      <StageScreen
        topInset
        stage={
          <View style={{ gap: space.sm, paddingTop: space.lg }}>
            <Ring opens onStage size={128} seats={['taken', 'taken', 'taken']} />
            <Type tone="display" style={{ color: stage.text }}>
              Sign in to your community
            </Type>
            <Type style={{ color: stage['text-muted'] }}>See your groups and sign up for events.</Type>
          </View>
        }>
        <View style={{ gap: space.xs }}>
          <Type tone="label" nativeID="address-label">
            Community address
          </Type>
          <TextInput
            aria-label="Community address"
            aria-labelledby="address-label"
            value={address ?? ''}
            onChangeText={setAddress}
            editable={!busy}
            onSubmitEditing={() => void submit()}
            autoCapitalize="none"
            autoCorrect={false}
            inputMode="url"
            enterKeyHint="go"
            style={[styles.input, problem !== null && { borderColor: color.danger }]}
          />
        </View>
        {problem ? <Notice tone="danger">{problem}</Notice> : null}
        <Button label="Sign in" busy={busy} onPress={() => void submit()} />
        {hasWallet && parseSiteAddress(address ?? '') !== SAMPLE_SITE ? (
          <Button
            label={onWebsite}
            description={unfinished ? onWebsite : `${onWebsite}. For another wallet, such as MetaMask`}
            kind="quiet"
            busy={busy}
            onPress={() => void submit(false)}
          />
        ) : null}
        {unfinished ? (
          <Notice>
            Sign-in isn&apos;t finished. If you just joined, press {hasWallet ? onWebsite : 'Sign in'} to go on.
          </Notice>
        ) : (
          <Notice>
            {SAMPLE_SITE} is a made-up community to look around in. No account is needed, and nothing you do there is
            sent anywhere.
          </Notice>
        )}
      </StageScreen>
    </KeyboardAvoidingView>
  );
}

const styles = StyleSheet.create({
  input: {
    minHeight: touchTarget,
    paddingHorizontal: space.md,
    borderWidth: 1,
    borderColor: color['border-control'],
    borderRadius: radius.control,
    backgroundColor: color.surface,
    fontFamily: font.regular,
    fontSize: size.body,
    color: color.text,
  },
});
