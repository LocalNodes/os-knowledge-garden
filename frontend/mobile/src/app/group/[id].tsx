import { Link, Stack, useLocalSearchParams } from 'expo-router';
import { useCallback } from 'react';
import { StyleSheet, View } from 'react-native';

import { memberSeats, type GroupSummary } from '@/api';
import { loadProblem, members, visibilityLabel } from '@/messages';
import { useCommunityApi } from '@/session';
import { EventRow, Loading, Notice, Problem, StageScreen, Type, Waiting, useWide } from '@/ui/components';
import { color, space, stage } from '@/ui/theme';
import { Destination, useSeen } from '@/ui/travel';
import { useLoad } from '@/use-load';

export default function GroupScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const wide = useWide();
  const load = useCallback(async () => {
    const [group, events] = await Promise.all([api.group(id), api.groupEvents(id)]);
    return { group, events };
  }, [api, id]);
  const { data, error, refreshing, refresh } = useLoad(load);

  // What the list knew fills the page until the rest is here.
  const seen = useSeen<GroupSummary>(id);
  const group = data?.group ?? (error ? null : seen);
  if (!group) {
    if (!error) return <Loading label="Loading this group" />;
    const problem = loadProblem(error, 'this group');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={refresh}
      stage={
        <View style={styles.stage}>
          <Destination id={id} onStage size={wide ? 280 : 168} seats={memberSeats(group.memberCount)} />
          <Type tone="display" style={[styles.centred, { color: stage.text }]}>
            {group.title}
          </Type>
          <Type tone="small" style={[styles.centred, { color: stage['text-muted'] }]}>
            {members(group)}
            {data?.group.membership === 'member' ? ", and you're one of them" : ''}
          </Type>
        </View>
      }>
      {/* The name is on the stage already; the header keeps only the way back. */}
      <Stack.Screen options={{ title: group.title, headerTitle: '' }} />
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      {data ? (
        <>
          <Type>{data.group.about}</Type>
          <Type tone="small">{visibilityLabel[group.visibility]}</Type>
          <View style={{ marginTop: space.md }}>
            <Type tone="heading">Events</Type>
            {data.events.length === 0 ? (
              <Type tone="muted">Nothing planned yet.</Type>
            ) : (
              data.events.map((event, index) => (
                <View key={event.id} style={index > 0 && styles.divided}>
                  <Link href={{ pathname: '/event/[id]', params: { id: event.id } }} asChild>
                    <EventRow event={event} />
                  </Link>
                </View>
              ))
            )}
          </View>
        </>
      ) : (
        <Waiting label="Loading this group" />
      )}
    </StageScreen>
  );
}

const styles = StyleSheet.create({
  stage: { alignItems: 'center', gap: space.xs },
  centred: { textAlign: 'center' },
  divided: { borderTopWidth: 1, borderTopColor: color.divider },
});
