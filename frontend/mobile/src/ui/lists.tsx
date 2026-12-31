import { Link } from 'expo-router';
import { Children, type PropsWithChildren, type ReactNode } from 'react';
import { StyleSheet, View } from 'react-native';

import type {
  Author,
  EventSummary,
  FeedItem,
  GroupSummary,
  PaymentSummary,
  Post,
  TopicSummary,
  VoteSummary,
} from '@/api';
import { byline, kindOf, loadProblem, talk } from '@/messages';
import type { Pages } from '@/use-pages';
import { formatStart } from '@/when';

import { Button, EventRow, GroupRow, LinkRow, Notice, PaymentRow, Type, VoteRow, Waiting, Where } from './components';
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

export const VoteLink = ({ vote }: { vote: VoteSummary }) => (
  <Link href={{ pathname: '/vote/[id]', params: { id: vote.id } }} asChild>
    <VoteRow vote={vote} />
  </Link>
);

export const PaymentLink = ({ payment }: { payment: PaymentSummary }) => (
  <Link href={{ pathname: '/payment/[id]', params: { id: payment.id } }} asChild>
    <PaymentRow payment={payment} />
  </Link>
);

const below = (author: Author, at: string, comments: number) =>
  [byline(author, at), talk(comments)].filter(Boolean).join('. ');

/** Something in the feed. The group's name above it is a link of its own, so it stands outside the row's. */
export function FeedRow({
  item,
  inGroup = false,
}: {
  item: FeedItem;
  /** On the group's own page, which needn't name it. */ inGroup?: boolean;
}) {
  const { group } = item.kind === 'topic' ? item.topic : item.kind === 'event' ? item.event : item.post;
  // In a list of posts, "Post" says nothing.
  const what = inGroup && item.kind === 'post' ? null : kindOf(item);
  return (
    <View style={{ paddingTop: space.sm }}>
      {what === null ? null : <Where what={what} group={inGroup ? null : group} />}
      <FeedLink item={item} />
    </View>
  );
}

function FeedLink({ item }: { item: FeedItem }) {
  switch (item.kind) {
    case 'topic': {
      const { id, title, summary, author, postedAt, commentCount } = item.topic;
      return (
        <Link href={{ pathname: '/topic/[id]', params: { id } }} asChild>
          <LinkRow title={title} detail={summary} below={below(author, postedAt, commentCount)} />
        </Link>
      );
    }
    case 'post': {
      const { id, text, author, postedAt, commentCount } = item.post;
      return (
        <Link href={{ pathname: '/post/[id]', params: { id } }} asChild>
          <LinkRow plain title={text} below={below(author, postedAt, commentCount)} />
        </Link>
      );
    }
    case 'event':
      return (
        <Link href={{ pathname: '/event/[id]', params: { id: item.event.id } }} asChild>
          <LinkRow title={item.event.title} detail={formatStart(item.event)} below={byline(null, item.at)} />
        </Link>
      );
  }
}

export const TopicLink = ({ topic, inGroup }: { topic: TopicSummary; inGroup?: boolean }) => (
  <FeedRow item={{ kind: 'topic', at: topic.postedAt, topic }} inGroup={inGroup} />
);

export const PostLink = ({ post, inGroup }: { post: Post; inGroup?: boolean }) => (
  <FeedRow item={{ kind: 'post', at: post.postedAt, post }} inGroup={inGroup} />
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
