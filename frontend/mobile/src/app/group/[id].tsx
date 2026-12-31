import { Link, Stack, useLocalSearchParams } from 'expo-router';
import { useCallback } from 'react';
import { Pressable, StyleSheet, View } from 'react-native';

import { loadProblem, members, visibilityLabel } from '@/messages';
import { useCommunityApi } from '@/session';
import { Loading, Notice, Problem, Screen, Type } from '@/ui/components';
import { color, radius, space } from '@/ui/theme';
import { useLoad } from '@/use-load';
import { formatWhen } from '@/when';

export default function GroupScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const load = useCallback(async () => {
    const [group, events] = await Promise.all([api.group(id), api.groupEvents(id)]);
    return { group, events };
  }, [api, id]);
  const { data, error, refreshing, refresh } = useLoad(load);

  if (!data) {
    if (!error) return <Loading label="Loading this group" />;
    const problem = loadProblem(error, 'this group');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  const { group, events } = data;
  return (
    <Screen refreshing={refreshing} onRefresh={refresh}>
      <Stack.Screen options={{ title: group.title }} />
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      <View style={{ gap: space.xs }}>
        <Type tone="display">{group.title}</Type>
        <Type tone="muted">
          {members(group)}
          {group.membership === 'member' ? ", and you're one of them" : ''}
        </Type>
        <Type tone="muted">{visibilityLabel[group.visibility]}</Type>
      </View>
      <Type>{group.about}</Type>

      <Type tone="heading" style={{ marginTop: space.md }}>
        Events
      </Type>
      {events.length === 0 ? (
        <Type tone="muted">Nothing planned yet.</Type>
      ) : (
        <View style={styles.list}>
          {events.map((event, index) => {
            const when = formatWhen(event.startsAt, event.endsAt);
            return (
              <Link key={event.id} href={{ pathname: '/event/[id]', params: { id: event.id } }} asChild>
                <Pressable
                  role="link"
                  style={StyleSheet.flatten([styles.row, index > 0 && styles.divided])}>
                  <Type tone="label" style={{ color: color.link }}>
                    {when.day}
                  </Type>
                  <Type style={{ color: color['text-strong'] }}>{event.title}</Type>
                  <Type tone="muted">
                    {when.hours}
                    {event.location ? `, ${event.location}` : ''}
                  </Type>
                </Pressable>
              </Link>
            );
          })}
        </View>
      )}
    </Screen>
  );
}

const styles = StyleSheet.create({
  list: { borderWidth: 1, borderColor: color.divider, borderRadius: radius.card },
  row: { padding: space.md, gap: space.xs },
  divided: { borderTopWidth: 1, borderTopColor: color.divider },
});
