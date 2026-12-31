import { Link } from 'expo-router';
import { Children, type PropsWithChildren, type ReactNode } from 'react';
import { StyleSheet, View } from 'react-native';

import type { EventSummary, GroupSummary, TopicSummary } from '@/api';
import { loadProblem } from '@/messages';
import type { Pages } from '@/use-pages';

import { Button, EventRow, GroupRow, Notice, TopicRow, Type, Waiting } from './components';
import { color, space } from './theme';

/** Rows with a line between them. */
export function Rows({ children }: PropsWithChildren) {
  return Children.toArray(children).map((child, index) => (
    <View key={index} style={index > 0 && styles.divided}>
      {child}
    </View>
  ));
}

export const EventLink = ({ event }: { event: EventSummary }) => (
  <Link href={{ pathname: '/event/[id]', params: { id: event.id } }} asChild>
    <EventRow event={event} />
  </Link>
);

export const GroupLink = ({ group }: { group: GroupSummary }) => (
  <Link href={{ pathname: '/group/[id]', params: { id: group.id } }} asChild>
    <GroupRow group={group} />
  </Link>
);

export const TopicLink = ({ topic, inGroup }: { topic: TopicSummary; inGroup?: boolean }) => (
  <Link href={{ pathname: '/topic/[id]', params: { id: topic.id } }} asChild>
    <TopicRow topic={topic} inGroup={inGroup} />
  </Link>
);

/** A list that arrives in parts, with a button for the next one. */
export function PagedRows<T>({
  pages: { items, error, showMore, busy, refresh },
  thing,
  empty,
  row,
}: {
  pages: Pages<T>;
  /** Such as 'topics', for when they can't be loaded. */
  thing: string;
  empty: string;
  row: (item: T) => ReactNode;
}) {
  const problem = error ? loadProblem(error, thing) : null;
  if (!items) {
    if (!problem) return <Waiting label={`Loading ${thing}`} />;
    if (error?.kind === 'not-found')
      return <Type tone="muted">Your community doesn&apos;t show {thing} here yet.</Type>;
    return (
      <View style={{ gap: space.sm }}>
        <Notice tone="danger">{problem.detail}</Notice>
        {problem.canRetry ? <Button label="Load again" kind="quiet" onPress={refresh} /> : null}
      </View>
    );
  }
  return (
    <View>
      {items.length === 0 && !showMore ? <Type tone="muted">{empty}</Type> : <Rows>{items.map(row)}</Rows>}
      {problem ? <Notice tone="danger">{problem.detail}</Notice> : null}
      {showMore ? (
        <View style={{ marginTop: space.sm }}>
          <Button label="Show more" kind="quiet" busy={busy} onPress={showMore} />
        </View>
      ) : null}
    </View>
  );
}

const styles = StyleSheet.create({ divided: { borderTopWidth: 1, borderTopColor: color.divider } });
