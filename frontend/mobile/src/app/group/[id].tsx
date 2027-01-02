import { Link, router, Stack, useLocalSearchParams } from 'expo-router';
import { useCallback, useState } from 'react';
import { StyleSheet, View } from 'react-native';

import { ApiError, memberSeats, type Group } from '@/api';
import { loadProblem, members, membershipProblem, visibilityLabel } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import {
  Button,
  LinkRow,
  Loading,
  Notice,
  Problem,
  SignInButton,
  StageScreen,
  Type,
  Waiting,
  useWide,
} from '@/ui/components';
import { EventLink, PagedRows, PaymentLink, PostLink, Rows, TopicLink, VoteLink } from '@/ui/lists';
import { space, stage } from '@/ui/theme';
import { Destination, useSeen } from '@/ui/travel';
import { toApiError, useLoad } from '@/use-load';
import { usePages } from '@/use-pages';

export { Broken as ErrorBoundary } from '@/ui/broken';

export default function GroupScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const wide = useWide();
  const load = useCallback(async () => {
    const [group, events, options] = await Promise.all([
      api.group(id),
      api.groupEvents(id),
      // Only decides which ways on to show, so the page does without when it fails.
      api.createOptions().catch(() => null),
    ]);
    // An empty answer would leave the page waiting for ever.
    if (!group) throw new ApiError('unknown');
    return { group, events, place: options?.places.find((place) => place.group?.id === id) ?? null };
  }, [api, id]);
  const { data, error, refreshing, refresh } = useLoad(load);
  const topics = usePages(useCallback((after?: string) => api.groupTopics(id, after), [api, id]));
  const posts = usePages(useCallback((after?: string) => api.groupPosts(id, after), [api, id]));
  const votes = usePages(
    useCallback((after?: string) => api.groupVotes(id, after), [api, id]),
    true,
  );
  const payments = usePages(
    useCallback((after?: string) => api.groupPayments(id, after), [api, id]),
    true,
  );
  const { site, visiting, signOut } = useSession();
  const [busy, setBusy] = useState(false);
  const [leaving, setLeaving] = useState(false);
  const [problem, setProblem] = useState<string | null>(null);

  const change = async (action: () => Promise<Group>) => {
    setBusy(true);
    setProblem(null);
    try {
      await action();
    } catch (thrown) {
      const failure = toApiError(thrown);
      if (failure.kind === 'signed-out') return await signOut();
      // Someone who leaves a members-only group can't see it any more.
      if (failure.kind === 'not-found') return router.dismissTo('/');
      setProblem(membershipProblem(failure));
    } finally {
      setBusy(false);
      setLeaving(false);
    }
    // What a member may see and add differs, so all of it is loaded again.
    refresh();
    topics.refresh();
    posts.refresh();
    votes.refresh();
    payments.refresh();
  };

  // What the list knew fills the page until the rest is here.
  const seen = useSeen('group', id);
  const group = data?.group ?? (error ? null : seen);
  if (!group) {
    if (!error) return <Loading label="Loading this group" />;
    const problem = loadProblem(error, 'this group');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={() => {
        refresh();
        topics.refresh();
        posts.refresh();
        votes.refresh();
        payments.refresh();
      }}
      footer={
        data?.group.membership === 'none' ? (
          <>
            {problem ? <Notice tone="danger">{problem}</Notice> : null}
            {visiting && data.group.join === 'open' ? (
              <SignInButton label="Sign in to join" />
            ) : (
              <Join group={data.group} site={site} busy={busy} onJoin={() => change(() => api.joinGroup(id))} />
            )}
          </>
        ) : null
      }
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
            {data.events.length === 0 ? <Type tone="muted">Nothing planned yet.</Type> : null}
            <Rows>
              {data.events.map((event) => (
                <EventLink key={event.id} event={event} />
              ))}
              {data.place?.events.length ? (
                <Link href={{ pathname: '/new/event', params: { group: id } }} asChild>
                  <LinkRow title="Plan an event" icon="plus" />
                </Link>
              ) : null}
            </Rows>
          </View>
          {/* A group that doesn't vote says so as not found, and then has no such part. */}
          {votes.items || (votes.error && votes.error.kind !== 'not-found') ? (
            <View style={{ marginTop: space.md }}>
              <Type tone="heading">Votes</Type>
              <PagedRows
                pages={votes}
                thing="votes"
                empty="Nothing to vote on yet."
                row={(vote) => <VoteLink key={vote.id} vote={vote} />}
              />
            </View>
          ) : null}
          {/* The same for one without a fund, or that keeps it to its members. */}
          {payments.items || (payments.error && payments.error.kind !== 'not-found') ? (
            <View style={{ marginTop: space.md }}>
              <Type tone="heading">Payments</Type>
              <PagedRows
                pages={payments}
                thing="payments"
                empty="Nothing has been paid yet."
                row={(payment) => <PaymentLink key={payment.id} payment={payment} />}
              />
            </View>
          ) : null}
          <View style={{ marginTop: space.md }}>
            <Type tone="heading">Topics</Type>
            <PagedRows
              pages={topics}
              thing="topics"
              empty="Nothing written yet."
              row={(topic) => <TopicLink key={topic.id} topic={topic} inGroup />}
            />
            {data.place?.topics.length ? (
              <Link href={{ pathname: '/new/topic', params: { group: id } }} asChild>
                <LinkRow title="Start a topic" icon="plus" />
              </Link>
            ) : null}
          </View>
          <View style={{ marginTop: space.md }}>
            <Type tone="heading">Posts</Type>
            <PagedRows
              pages={posts}
              thing="posts"
              empty="Nothing written yet."
              row={(post) => <PostLink key={post.id} post={post} inGroup />}
            />
            {data.place?.posts?.length ? (
              <Link href={{ pathname: '/new/post', params: { group: id } }} asChild>
                <LinkRow title="Write a post" icon="plus" />
              </Link>
            ) : null}
          </View>
          {!visiting && data.group.membership === 'member' && data.group.canLeave ? (
            <View style={{ marginTop: space.md, gap: space.sm }}>
              {problem ? <Notice tone="danger">{problem}</Notice> : null}
              {leaving ? (
                <>
                  <Notice>
                    {data.group.join === 'open'
                      ? 'You can join again later.'
                      : "You can't come back by yourself. An organizer has to let you in."}
                  </Notice>
                  <Button label="Leave" busy={busy} onPress={() => change(() => api.leaveGroup(id))} />
                  <Button label="Stay" kind="quiet" onPress={() => setLeaving(false)} />
                </>
              ) : (
                <Button label="Leave this group" kind="quiet" onPress={() => setLeaving(true)} />
              )}
            </View>
          ) : null}
        </>
      ) : (
        <Waiting label="Loading this group" />
      )}
    </StageScreen>
  );
}

function Join({ group, site, busy, onJoin }: { group: Group; site: string | null; busy: boolean; onJoin: () => void }) {
  switch (group.join) {
    case 'open':
      return <Button label="Join this group" busy={busy} onPress={onJoin} />;
    case 'request-only':
      return <Notice>An organizer lets people in. Ask to join on {site}.</Notice>;
    case 'closed':
      return <Notice>People join this group by invitation.</Notice>;
    // A site that doesn't say yet.
    default:
      return null;
  }
}

const styles = StyleSheet.create({
  stage: { alignItems: 'center', gap: space.xs },
  centred: { textAlign: 'center' },
});
