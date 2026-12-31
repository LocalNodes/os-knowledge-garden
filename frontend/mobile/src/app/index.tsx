import { Link, Stack } from 'expo-router';
import { useCallback } from 'react';
import { Pressable, StyleSheet, View, type PressableProps } from 'react-native';

import type { Event } from '@/api';
import { loadProblem, members, standing } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { Button, EventRow, Loading, Notice, Problem, Row, StageScreen, Type, useWide } from '@/ui/components';
import { Ring } from '@/ui/ring';
import { eventSeats, memberSeats } from '@/ui/seats';
import { color, font, radius, space, stage } from '@/ui/theme';
import { upcoming } from '@/upcoming';
import { useLoad } from '@/use-load';
import { formatStart, startDay } from '@/when';

const SHOWN = 6;

export default function Home() {
  const api = useCommunityApi();
  const { site, signOut } = useSession();
  const load = useCallback(async () => {
    const [me, groups] = await Promise.all([api.me(), api.myGroups()]);
    const events = await upcoming(
      api,
      groups.map(({ id }) => id),
      SHOWN,
    );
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
  const rest = events.filter((event) => event !== next);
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
                <Row title={group.title} ring={<Ring size={64} seats={memberSeats(group.memberCount)} />}>
                  <Type tone="small">{group.summary}</Type>
                  <Type tone="small">{members(group)}</Type>
                </Row>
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

function NextUp({ event, ...props }: Omit<PressableProps, 'children'> & { event: Event }) {
  const wide = useWide();
  return (
    <Pressable role="link" {...props} style={({ pressed }) => [styles.next, wide && styles.nextWide, pressed && styles.nextPressed]}>
      <Ring opens onStage size={wide ? 300 : 136} seats={eventSeats(event)} label={startDay(event)} />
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
