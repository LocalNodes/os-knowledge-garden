import { useState } from 'react';
import { Image, KeyboardAvoidingView, Platform, StyleSheet, TextInput, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import { UnknownCommunity } from '@/connect';
import { useSession } from '@/session';
import { parseSiteAddress, SAMPLE_SITE } from '@/site-address';
import { Button, Notice, Screen, Type } from '@/ui/components';
import { color, font, radius, size, space, touchTarget } from '@/ui/theme';

export default function SignIn() {
  const { signIn } = useSession();
  const insets = useSafeAreaInsets();
  const [address, setAddress] = useState(SAMPLE_SITE);
  const [problem, setProblem] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);

  const submit = async () => {
    const site = parseSiteAddress(address);
    if (!site) {
      setProblem(`Enter your community's web address, such as ${SAMPLE_SITE}.`);
      return;
    }
    setProblem(null);
    setBusy(true);
    try {
      await signIn(site);
    } catch (error) {
      setProblem(
        error instanceof UnknownCommunity
          ? `This early version only opens the sample community, ${SAMPLE_SITE}.`
          : "We couldn't sign you in. Nothing was saved.",
      );
      setBusy(false);
    }
  };

  return (
    <KeyboardAvoidingView style={{ flex: 1 }} behavior={Platform.OS === 'ios' ? 'padding' : undefined}>
      <Screen>
        <View style={{ paddingTop: insets.top + space['2xl'], gap: space.sm }}>
          <Image source={require('../../assets/mark.png')} style={styles.mark} alt="" />
          <Type tone="display">Sign in to your community</Type>
          <Type tone="muted">See your groups and sign up for events.</Type>
        </View>

        <View style={{ gap: space.xs, marginTop: space.md }}>
          <Type tone="label" nativeID="address-label">
            Community address
          </Type>
          <TextInput
            aria-label="Community address"
            aria-labelledby="address-label"
            value={address}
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
        <Notice>This early version shows a made-up community. No account is needed, and nothing you do is sent anywhere.</Notice>
      </Screen>
    </KeyboardAvoidingView>
  );
}

const styles = StyleSheet.create({
  mark: { width: 64, height: 64, marginBottom: space.md },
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
