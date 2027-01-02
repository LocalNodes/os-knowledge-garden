import { router } from 'expo-router';
import { useCallback, useEffect, useRef, useState } from 'react';
import { KeyboardAvoidingView, Platform, StyleSheet, TextInput, View } from 'react-native';

import { listCommunities, type Community } from '@/communities';
import { lastSite, Superseded } from '@/connect';
import { openProblem } from '@/messages';
import { send } from '@/phone';
import { useSession } from '@/session';
import { parseSiteAddress, SAMPLE_SITE } from '@/site-address';
import { Button, LinkRow, Notice, StageScreen, Type, Waiting } from '@/ui/components';
import { Rows } from '@/ui/lists';
import { Ring } from '@/ui/ring';
import { color, font, radius, size, space, stage, touchTarget } from '@/ui/theme';

/** The last one comes first, also when it isn't in the list. */
function inOrder(listed: Community[], last: string | null): Community[] {
  if (last === null || last === SAMPLE_SITE) return listed;
  const known = listed.find(({ site }) => site === last);
  return [known ?? { site: last, name: last, about: '', practice: false }, ...listed.filter((one) => one !== known)];
}

/** Where the app starts: pick a community, look around in it, and sign in only to take part. */
export default function Communities() {
  const { visit, signIn } = useSession();
  const [listed, setListed] = useState<Community[] | 'failed' | null>(null);
  const [last, setLast] = useState<string | null>(null);
  const [typing, setTyping] = useState(false);
  const [address, setAddress] = useState('');
  /** The one being opened, and what went wrong with the last one. */
  const [opening, setOpening] = useState<string | null>(null);
  const [problem, setProblem] = useState<{ at: string; text: string } | null>(null);

  const load = useCallback(() => {
    setListed(null);
    listCommunities(send).then(setListed, () => setListed('failed'));
  }, []);
  useEffect(() => {
    load();
    void lastSite().then(setLast);
  }, [load]);

  const running = useRef(false);
  const open = async (site: string, at = site) => {
    if (running.current) return;
    running.current = true;
    setOpening(at);
    setProblem(null);
    try {
      if (site === SAMPLE_SITE) await signIn(site, null);
      else if (!(await visit(site))) router.navigate('/sign-in');
      // Under a second list, opened from a link, another community's sign-in page may still be waiting.
      else router.dismissTo('/');
    } catch (thrown) {
      if (!(thrown instanceof Superseded)) setProblem({ at, text: openProblem(thrown, site) });
    } finally {
      running.current = false;
      setOpening(null);
    }
  };

  const TYPED = 'typed';
  const openTyped = () => {
    const site = parseSiteAddress(address);
    if (site) void open(site, TYPED);
    else setProblem({ at: TYPED, text: "Enter your community's web address, such as garden.example.org." });
  };
  const wrong = (at: string) => (problem?.at === at ? <Notice tone="danger">{problem.text}</Notice> : null);
  const row = ({ site, name, about, practice }: Community) => (
    <View key={site}>
      <LinkRow
        title={name}
        detail={about}
        below={
          opening === site
            ? 'Opening…'
            : [name === site ? '' : site, practice ? 'For practice' : ''].filter(Boolean).join('. ')
        }
        onPress={() => void open(site)}
      />
      {wrong(site)}
    </View>
  );
  const all = inOrder(Array.isArray(listed) ? listed : [], last);

  return (
    <KeyboardAvoidingView style={{ flex: 1 }} behavior={Platform.OS === 'ios' ? 'padding' : undefined}>
      <StageScreen
        topInset
        stage={
          <View style={{ gap: space.sm, paddingTop: space.lg }}>
            <Ring opens onStage size={128} seats={['taken', 'taken', 'taken']} />
            <Type tone="display" style={{ color: stage.text }}>
              Choose a community
            </Type>
            <Type style={{ color: stage['text-muted'] }}>Look around first. Sign in when you want to take part.</Type>
          </View>
        }>
        <View>
          <Rows>{all.map(row)}</Rows>
          {listed === null ? <Waiting label="Loading communities" /> : null}
        </View>
        {listed === 'failed' ? (
          <View style={{ gap: space.sm }}>
            <Notice tone="danger">We couldn&apos;t load the list of communities.</Notice>
            <Button label="Load again" kind="quiet" onPress={load} />
          </View>
        ) : null}
        {typing || listed === 'failed' ? (
          <View style={{ gap: space.sm }}>
            <Type tone="label" nativeID="address-label">
              Community address
            </Type>
            <TextInput
              aria-label="Community address"
              aria-labelledby="address-label"
              value={address}
              onChangeText={setAddress}
              editable={opening === null}
              autoFocus={typing}
              onSubmitEditing={openTyped}
              autoCapitalize="none"
              autoCorrect={false}
              inputMode="url"
              enterKeyHint="go"
              style={[styles.input, problem?.at === TYPED && { borderColor: color.danger }]}
            />
            {wrong(TYPED)}
            <Button label="Open" busy={opening === TYPED} onPress={openTyped} />
          </View>
        ) : (
          <Button label="Enter an address instead" kind="quiet" onPress={() => setTyping(true)} />
        )}
        <View style={{ marginTop: space.md }}>
          <Type tone="heading">Just curious?</Type>
          {row({
            site: SAMPLE_SITE,
            name: 'Maple Street',
            about: 'A made-up community to try things in. Nothing you do there is sent anywhere.',
            practice: false,
          })}
        </View>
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
