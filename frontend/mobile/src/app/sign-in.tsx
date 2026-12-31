import { router, useLocalSearchParams } from 'expo-router';
import { useEffect, useState } from 'react';
import { KeyboardAvoidingView, Platform, StyleSheet, TextInput, View } from 'react-native';

import { lastSite } from '@/connect';
import { signInProblem } from '@/messages';
import { REDIRECT } from '@/oauth';
import { useSession } from '@/session';
import { parseSiteAddress, SAMPLE_SITE } from '@/site-address';
import { Button, Notice, StageScreen, Type } from '@/ui/components';
import { Ring } from '@/ui/ring';
import { color, font, radius, size, space, stage, touchTarget } from '@/ui/theme';

export default function SignIn() {
  const { signIn, finish } = useSession();
  // Someone who joined through their email comes back here from the phone's own browser.
  const { state, code, error } = useLocalSearchParams<{ state?: string; code?: string; error?: string }>();
  const [address, setAddress] = useState<string | null>(null);
  const [problem, setProblem] = useState<string | null>(null);
  const [unfinished, setUnfinished] = useState(false);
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
      .catch((thrown) => setProblem(signInProblem(thrown)))
      .finally(() => setBusy(false));
  }, [state, code, error, finish]);

  const submit = async () => {
    const site = parseSiteAddress(address ?? '');
    if (!site) {
      setProblem(`Enter your community's web address, such as ${SAMPLE_SITE}.`);
      return;
    }
    setProblem(null);
    setUnfinished(false);
    setBusy(true);
    try {
      setUnfinished(!(await signIn(site)));
    } catch (thrown) {
      setProblem(signInProblem(thrown, site));
    } finally {
      setBusy(false);
    }
  };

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
            onSubmitEditing={submit}
            autoCapitalize="none"
            autoCorrect={false}
            inputMode="url"
            enterKeyHint="go"
            style={[styles.input, problem !== null && { borderColor: color.danger }]}
          />
        </View>
        {problem ? <Notice tone="danger">{problem}</Notice> : null}
        <Button label="Sign in" busy={busy} onPress={submit} />
        {unfinished ? (
          <Notice>Sign-in isn&apos;t finished. If you just joined, press Sign in again to go on.</Notice>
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
