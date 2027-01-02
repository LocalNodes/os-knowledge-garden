import { Link, Stack, useLocalSearchParams } from 'expo-router';
import { useCallback, useRef, useState, type ComponentRef } from 'react';
import { StyleSheet, View, type ScrollView } from 'react-native';

import { eventSeats, seatAt, signupAction, type Event } from '@/api';
import { attendance, loadProblem, signUpProblem } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { Comments } from '@/ui/comments';
import {
  Button,
  Fact,
  LinkRow,
  Loading,
  Notice,
  Problem,
  SignInButton,
  StageScreen,
  Type,
  Waiting,
  Where,
  useWide,
} from '@/ui/components';
import { Flight, type Point } from '@/ui/flight';
import { Appear, useMotion } from '@/ui/motion';
import { space, stage } from '@/ui/theme';
import { Destination, useSeen } from '@/ui/travel';
import { toApiError, useLoad } from '@/use-load';
import { formatWhen, startDay } from '@/when';

export { Broken as ErrorBoundary } from '@/ui/broken';

export default function EventScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const { site, visiting, signOut } = useSession();
  const { data: loaded, error, refreshing, refresh, replace } = useLoad(useCallback(() => api.event(id), [api, id]));
  // What the list knew fills the page until the rest is here.
  const seen = useSeen('event', id);
  const event = loaded ?? (error ? null : seen);
  const [busy, setBusy] = useState(false);
  const [problem, setProblem] = useState<string | null>(null);

  const motion = useMotion();
  const wide = useWide();
  const ringSize = wide ? 340 : 232;
  const [flight, setFlight] = useState<{ from: Point; to: Point } | null>(null);
  const land = useCallback(() => setFlight(null), []);
  const root = useRef<ComponentRef<typeof View>>(null);
  const ring = useRef<ComponentRef<typeof View>>(null);
  const button = useRef<ComponentRef<typeof View>>(null);
  const scroller = useRef<ComponentRef<typeof ScrollView>>(null);
  const scrolled = useRef(0);

  if (!event) {
    if (!error) return <Loading label="Loading this event" />;
    const { canRetry, ...text } = loadProblem(error, 'this event');
    return <Problem {...text} onRetry={canRetry ? refresh : undefined} />;
  }

  /** Where the ring and the button are, once the phone has said so. Without an answer the circle just appears. */
  const measure = () => {
    const at: { root?: Point; ring?: Point; button?: Point } = {};
    if (!motion) return at;
    const above = wide ? 0 : scrolled.current;
    root.current?.measureInWindow((x, y) => void (at.root = { x, y }));
    ring.current?.measureInWindow((x, y) => void (at.ring = { x, y: y + above }));
    button.current?.measureInWindow(
      (x, y, width, height) => void (at.button = { x: x + width / 2, y: y + height / 2 }),
    );
    if (!wide) scroller.current?.scrollTo({ y: 0, animated: true });
    return at;
  };

  const signUp = async () => {
    const at = measure();
    const joined = await api.signUp(id);
    const seats = eventSeats(joined);
    const mine = seats.indexOf('you');
    if (at.root && at.ring && at.button && mine >= 0) {
      const seat = seatAt(mine, seats.length, ringSize);
      setFlight({
        from: { x: at.button.x - at.root.x, y: at.button.y - at.root.y },
        to: { x: at.ring.x - at.root.x + seat.x, y: at.ring.y - at.root.y + seat.y },
      });
    }
    return joined;
  };

  const change = async (action: () => Promise<Event>) => {
    setBusy(true);
    setProblem(null);
    setFlight(null);
    try {
      replace(await action());
    } catch (thrown) {
      const failure = toApiError(thrown);
      if (failure.kind === 'signed-out') {
        await signOut();
        return;
      }
      setProblem(signUpProblem(failure));
      // The answer may have been lost after the change was made, so look again.
      refresh();
    } finally {
      setBusy(false);
    }
  };

  const when = formatWhen(event);
  const going = attendance(event);
  return (
    <View ref={root} collapsable={false} style={{ flex: 1 }}>
      <StageScreen
        scroller={scroller}
        onScrolled={(y) => {
          scrolled.current = y;
        }}
        refreshing={refreshing}
        onRefresh={refresh}
        stage={
          <View style={styles.stage}>
            <View ref={ring} collapsable={false}>
              <Destination
                id={id}
                onStage
                size={ringSize}
                seats={eventSeats(event)}
                label={startDay(event)}
                arriving={flight !== null}
              />
            </View>
            <Type tone="display" style={[styles.centred, { color: stage.text }]}>
              {event.title}
            </Type>
            {event.group ? <Where what="" group={event.group} onStage /> : null}
          </View>
        }
        footer={
          loaded ? (
            <>
              {problem ? <Notice tone="danger">{problem}</Notice> : null}
              <View ref={button} collapsable={false} style={{ gap: space.sm }}>
                <SignUp
                  event={loaded}
                  site={site}
                  visiting={visiting}
                  busy={busy}
                  onSignUp={() => change(signUp)}
                  onCancel={() => change(() => api.cancelSignUp(id))}
                />
              </View>
            </>
          ) : null
        }>
        {/* The name is on the stage already; the header keeps only the way back. */}
        <Stack.Screen options={{ title: event.title, headerTitle: '' }} />
        {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
        <View style={{ gap: 12 }}>
          <Fact icon="clock">{[when.day, when.hours].filter(Boolean).join(', ')}</Fact>
          {event.location ? <Fact icon="place">{event.location}</Fact> : null}
          {going ? <Fact icon="people">{going}</Fact> : null}
        </View>
        {loaded ? (
          <>
            <Type>{loaded.description}</Type>
            {/* A site that has no comments here yet doesn't say whether one may. */}
            {loaded.canComment === undefined ? null : <Comments on="events" id={id} canComment={loaded.canComment} />}
          </>
        ) : (
          <Waiting label="Loading this event" />
        )}
      </StageScreen>
      {flight ? <Flight {...flight} across={ringSize * 0.13} onLanded={land} /> : null}
    </View>
  );
}

const styles = StyleSheet.create({
  stage: { alignItems: 'center', gap: space.xs },
  centred: { textAlign: 'center' },
});

function SignUp({
  event,
  site,
  visiting,
  busy,
  onSignUp,
  onCancel,
}: {
  event: Event;
  site: string | null;
  visiting: boolean;
  busy: boolean;
  onSignUp: () => void;
  onCancel: () => void;
}) {
  const { state } = event.signup;
  if (visiting && (state === 'open' || state === 'going' || state === 'sign-in'))
    return <SignInButton label="Sign in to take part" />;
  const action = signupAction(event);
  if (action === 'sign-up') return <Button label="Sign up" busy={busy} onPress={onSignUp} />;
  switch (event.signup.state) {
    case 'going':
      return (
        <Appear style={{ gap: space.sm }}>
          <Notice tone="success">{action === 'cancel' ? "You're going." : 'You signed up for this event.'}</Notice>
          {action === 'cancel' ? (
            <Button label="Cancel my sign-up" kind="quiet" busy={busy} onPress={onCancel} />
          ) : null}
        </Appear>
      );
    case 'full':
      return <Notice>This event is full.</Notice>;
    case 'request-only':
      return <Notice>An organizer confirms each place. Ask for yours on {site}.</Notice>;
    case 'members-only':
      return (
        <>
          <Notice>Only members of {event.group?.title ?? "this event's group"} can sign up.</Notice>
          {event.group ? (
            <Link href={{ pathname: '/group/[id]', params: { id: event.group.id } }} asChild>
              <LinkRow title="See the group" />
            </Link>
          ) : null}
        </>
      );
    // They just signed in, and what they may do hasn't loaded yet.
    case 'sign-in':
      return null;
    case 'open':
    case 'closed':
      return <Notice>Sign-ups are closed.</Notice>;
  }
}
