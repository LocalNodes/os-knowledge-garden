import { Link } from 'expo-router';
import { Tabs } from 'expo-router/js-tabs';
import { useCallback, useMemo } from 'react';
import { Pressable, StyleSheet, View, type PressableProps } from 'react-native';

import { ApiError, eventSeats, type EventSummary, type FeedItem } from '@/api';
import { loadProblem, standing } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { LinkRow, Loading, Notice, Problem, StageScreen, Type, useWide } from '@/ui/components';
import { EventLink, FeedRow, PagedRows, PaymentLink, Rows, VoteLink } from '@/ui/lists';
import { Ring } from '@/ui/ring';
import { font, radius, space, stage } from '@/ui/theme';
import { useDeparture } from '@/ui/travel';
import { useLoad } from '@/use-load';
import { usePages } from '@/use-pages';
import { formatStart, startDay } from '@/when';

/** Enough to see what is on without burying what's new. All events are under Find, your groups under You. */
const SHOWN = 2;

/** Loads a list that not every site has. One that isn't there is only asked for once. */
function unlessMissing<T>(load: () => Promise<T[]>): () => Promise<T[]> {
  let missing = false;
  return async () => {
    if (missing) return [];
    try {
      return await load();
    } catch (error) {
      missing = error instanceof ApiError && error.kind === 'not-found';
      return [];
    }
  };
}

export default function Home() {
  const api = useCommunityApi();
  const { site, visiting } = useSession();
  const { data: events, error, refreshing, refresh } = useLoad(useCallback(() => api.myEvents(), [api]));
  // A site without votes, or one that can't answer, only leaves this part out.
  const votes = useLoad(useMemo(() => unlessMissing(() => api.openVotes()), [api]));
  const waiting = votes.data?.filter((vote) => vote.needsVote) ?? [];
  const payments = useLoad(useMemo(() => unlessMissing(() => api.waitingPayments()), [api]));
  const toSign = payments.data ?? [];
  const feed = usePages(useCallback((after?: string) => api.feed(after), [api]));

  if (!events) {
    if (!error) return <Loading label="Loading your community" />;
    const problem = loadProblem(error, 'your community');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  // Your own next event leads; without one, the community's.
  const next = events.find((event) => event.signup.state === 'going') ?? events[0];
  const rest = events.filter((event) => event !== next).slice(0, SHOWN);
  /** An event that already stands above isn't news. */
  const unseen = (item: FeedItem) =>
    item.kind !== 'event' || (item.event.id !== next?.id && !rest.some(({ id }) => id === item.event.id));
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={() => {
        refresh();
        votes.refresh();
        payments.refresh();
        feed.refresh();
      }}
      stage={
        next ? (
          <Link href={{ pathname: '/event/[id]', params: { id: next.id } }} asChild>
            <NextUp event={next} />
          </Link>
        ) : (
          <Type style={{ color: stage.text }}>Nothing is planned yet. New events show up here.</Type>
        )
      }>
      <Tabs.Screen options={{ headerTitle: site ?? 'Home' }} />
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      {visiting ? (
        <Link href="/sign-in" asChild>
          <LinkRow title="Sign in to take part" detail="Join groups, sign up for events, post and vote." />
        </Link>
      ) : null}
      {waiting.length > 0 ? (
        <View>
          <Type tone="heading">Waiting for your vote</Type>
          <Rows>
            {waiting.map((vote) => (
              <VoteLink key={vote.id} vote={vote} />
            ))}
          </Rows>
        </View>
      ) : null}
      {toSign.length > 0 ? (
        <View style={{ marginTop: waiting.length > 0 ? space.md : 0 }}>
          <Type tone="heading">Payments waiting for you</Type>
          <Rows>
            {toSign.map((payment) => (
              <PaymentLink key={payment.id} payment={payment} />
            ))}
          </Rows>
        </View>
      ) : null}
      {rest.length > 0 ? (
        <View style={{ marginTop: waiting.length + toSign.length > 0 ? space.md : 0 }}>
          <Type tone="heading">Coming up</Type>
          <Rows>
            {rest.map((event) => (
              <EventLink key={event.id} event={event} />
            ))}
          </Rows>
        </View>
      ) : null}
      <View style={{ marginTop: rest.length + waiting.length + toSign.length > 0 ? space.md : 0 }}>
        <Type tone="heading">Latest</Type>
        {visiting ? null : (
          <Link href="/new/post" asChild>
            <LinkRow title="Write a post" icon="plus" />
          </Link>
        )}
        <PagedRows
          pages={{ ...feed, items: feed.items?.filter(unseen) ?? null }}
          thing="what's new"
          empty="Nothing yet. New topics, posts and events show up here."
          row={(item) => <FeedRow key={`${item.kind}-${item.at}`} item={item} />}
        />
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
  next: { flexDirection: 'row', alignItems: 'center', gap: space.md, borderRadius: radius.card },
  nextWide: { flexDirection: 'column', gap: space.xl },
  nextPressed: { transform: [{ scale: 0.98 }] },
});
