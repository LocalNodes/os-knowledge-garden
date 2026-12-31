import { Link, Stack } from 'expo-router';
import { useCallback } from 'react';
import { Pressable, StyleSheet, View, type PressableProps } from 'react-native';

import { eventSeats, type EventSummary } from '@/api';
import { loadProblem, standing } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { Button, EventRow, GroupRow, Loading, Notice, Problem, StageScreen, Type, useWide } from '@/ui/components';
import { Ring } from '@/ui/ring';
import { color, font, radius, space, stage } from '@/ui/theme';
import { useDeparture } from '@/ui/travel';
import { useLoad } from '@/use-load';
import { formatStart, startDay } from '@/when';

/** Enough to see what is on without burying your groups. */
const SHOWN = 5;

export default function Home() {
  const api = useCommunityApi();
  const { site, signOut } = useSession();
  const load = useCallback(async () => {
    const [me, groups, events] = await Promise.all([api.me(), api.myGroups(), api.myEvents()]);
    return { me, groups, events };
  }, [api]);
  const { data, error, refreshing, refresh } = useLoad(load);

  if (!data) {
    if (!error) return <Loading label="Loading your community" />;
    const problem = loadProblem(error, 'your community');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  const { me, groups, events } = data;
  // Your own next event leads; without one, the community's.
  const next = events.find((event) => event.signup.state === 'going') ?? events[0];
  const rest = events.filter((event) => event !== next).slice(0, SHOWN);
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={refresh}
      stage={
        next ? (
          <Link href={{ pathname: '/event/[id]', params: { id: next.id } }} asChild>
            <NextUp event={next} />
          </Link>
        ) : (
          <Type style={{ color: stage.text }}>Nothing is planned yet. New events in your groups show up here.</Type>
        )
      }>
      <Stack.Screen options={{ title: site ?? 'Home' }} />
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      {rest.length > 0 ? (
        <View>
          <Type tone="heading">Coming up</Type>
          {rest.map((event, index) => (
            <View key={event.id} style={index > 0 && styles.divided}>
              <Link href={{ pathname: '/event/[id]', params: { id: event.id } }} asChild>
                <EventRow event={event} />
              </Link>
            </View>
          ))}
        </View>
      ) : null}
      <View style={{ marginTop: rest.length > 0 ? space.md : 0 }}>
        <Type tone="heading">Your groups</Type>
        {groups.length === 0 ? (
          <Type tone="muted">You haven&apos;t joined a group yet. Groups you join on {site} show up here.</Type>
        ) : (
          groups.map((group, index) => (
            <View key={group.id} style={index > 0 && styles.divided}>
              <Link href={{ pathname: '/group/[id]', params: { id: group.id } }} asChild>
                <GroupRow group={group} />
              </Link>
            </View>
          ))
        )}
      </View>
      <View style={styles.account}>
        <Type tone="muted">
          Signed in to {site} as {me.name}
        </Type>
        <Button label="Sign out" kind="quiet" onPress={() => void signOut()} />
      </View>
    </StageScreen>
  );
}

function NextUp({ event, onPress, ...props }: Omit<PressableProps, 'children'> & { event: EventSummary }) {
  const wide = useWide();
  const look = { seats: eventSeats(event), label: startDay(event), size: wide ? 300 : 136, onStage: true };
  const { ring, leave } = useDeparture(event, look);
  return (
    <Pressable
      role="link"
      {...props}
      onPress={(press) => {
        leave();
        onPress?.(press);
      }}
      style={({ pressed }) => [styles.next, wide && styles.nextWide, pressed && styles.nextPressed]}>
      <View ref={ring} collapsable={false}>
        <Ring opens {...look} />
      </View>
      <View style={wide ? { alignSelf: 'stretch' } : { flex: 1 }}>
        <Type tone="small" style={{ color: stage['text-muted'] }}>
          {event.signup.state === 'going' ? 'Your next event' : 'Next event'}
        </Type>
        <Type tone={wide ? 'display' : 'heading'} style={{ color: stage.text }}>
          {event.title}
        </Type>
        <Type tone="small" style={{ color: stage.text, marginTop: space.xs }}>
          {formatStart(event)}
        </Type>
        <Type tone="small" style={{ color: stage['text-muted'], fontFamily: font.strong }}>
          {standing(event)}
        </Type>
      </View>
    </Pressable>
  );
}

const styles = StyleSheet.create({
  divided: { borderTopWidth: 1, borderTopColor: color.divider },
  account: { marginTop: space.lg, gap: space.md },
  next: { flexDirection: 'row', alignItems: 'center', gap: space.md, borderRadius: radius.card },
  nextWide: { flexDirection: 'column', gap: space.xl },
  nextPressed: { transform: [{ scale: 0.98 }] },
});
