import { Link, Stack, useLocalSearchParams } from 'expo-router';
import { useCallback, useEffect, useState } from 'react';
import { AppState, Linking, StyleSheet, View } from 'react-native';

import { voteSeats, votesCast, type Choice, type Vote, type VotePayment, type VoteResults } from '@/api';
import { byline, choiceLabel, loadProblem, payee, price, turnout, voteStanding, votingTime } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import {
  Button,
  Fact,
  LinkRow,
  Loading,
  Notice,
  Problem,
  StageScreen,
  Type,
  Waiting,
  Where,
  useWide,
} from '@/ui/components';
import { voteColor } from '@/ui/ring';
import { color, radius, space, stage } from '@/ui/theme';
import { Destination, useSeen } from '@/ui/travel';
import { useLoad } from '@/use-load';

export default function VoteScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const wide = useWide();
  const { data: loaded, error, refreshing, refresh } = useLoad(useCallback(() => api.vote(id), [api, id]));
  // What the list knew fills the page until the rest is here.
  const seen = useSeen('vote', id);
  const vote = loaded ?? (error ? null : seen);

  // People vote on the site for now, so look again when they come back from there.
  useEffect(() => {
    const watch = AppState.addEventListener('change', (state) => {
      if (state === 'active') refresh();
    });
    return () => watch.remove();
  }, [refresh]);

  if (!vote) {
    if (!error) return <Loading label="Loading this vote" />;
    const problem = loadProblem(error, 'this vote');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  const over = vote.state !== 'open' && vote.state !== 'upcoming';
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={refresh}
      stage={
        <View style={styles.stage}>
          <Destination id={id} onStage size={wide ? 300 : 184} seats={voteSeats(vote)} />
          <Where what={vote.kind === 'payment' ? 'Payment' : 'Decision'} group={vote.group} onStage />
          <Type tone="display" style={[styles.centred, { color: stage.text }]}>
            {vote.title}
          </Type>
          {loaded?.author ? (
            <Type tone="small" style={{ color: stage['text-muted'] }}>
              {byline(loaded.author, loaded.startsAt)}
            </Type>
          ) : null}
        </View>
      }
      footer={loaded && loaded.standing !== 'closed' ? <Ballot vote={loaded} /> : null}>
      <Stack.Screen options={{ title: vote.title, headerTitle: '' }} />
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      {over ? (
        <Notice tone={vote.state === 'passed' && vote.payment?.progress !== 'stopped' ? 'success' : 'info'}>
          {voteStanding(vote)}.
        </Notice>
      ) : null}
      <View style={{ gap: 12 }}>
        <Fact icon="clock">{votingTime(vote)}</Fact>
        <Fact icon="people">{turnout(vote)}</Fact>
        {vote.payment ? <Payment payment={vote.payment} /> : null}
        {loaded?.note ? <Type>{loaded.note}</Type> : null}
      </View>
      {loaded ? <Type>{loaded.description}</Type> : <Waiting label="Loading this vote" />}
      {vote.results ? <Tally results={vote.results} yours={vote.yourVote} over={over} /> : null}
    </StageScreen>
  );
}

/** All of what a yes pays, and to which account, so that nobody votes on something they can't check. */
function Payment({ payment }: { payment: VotePayment }) {
  return (
    <>
      <Fact icon="payment">
        {payment.progress === 'paid' ? 'Paid' : 'Pays'} {price(payment)} to {payee(payment)}
      </Fact>
      {payment.account ? (
        <Type tone="small" selectable style={styles.under}>
          {payment.account}
        </Type>
      ) : null}
      {payment.practice ? (
        <Type tone="small" style={styles.under}>
          This is practice money. It has no real value.
        </Type>
      ) : null}
    </>
  );
}

function Tally({ results, yours, over }: { results: VoteResults; over: boolean; yours: Choice | null }) {
  const cast = votesCast(results);
  return (
    <View style={{ marginTop: space.md, gap: space.md }}>
      <Type tone="heading">{over ? 'The count' : 'Votes so far'}</Type>
      {(['for', 'against', 'abstain'] as const).map((choice) => (
        <View key={choice} style={{ gap: space.xs }}>
          <View style={styles.count}>
            <View aria-hidden style={[styles.swatch, { backgroundColor: voteColor[choice] }]} />
            <Type tone="label" style={{ flex: 1 }}>
              {choiceLabel[choice]}
              {yours === choice ? ' (your vote)' : ''}
            </Type>
            <Type tone="label">{results[choice]}</Type>
          </View>
          <View aria-hidden style={styles.track}>
            <View
              style={[
                styles.bar,
                { width: `${cast ? (results[choice] / cast) * 100 : 0}%`, backgroundColor: voteColor[choice] },
              ]}
            />
          </View>
        </View>
      ))}
      <Type tone="small">
        It passes with at least {results.needed} votes and more for than against. Abstaining counts as a vote.
      </Type>
    </View>
  );
}

function Ballot({ vote }: { vote: Vote }) {
  const { site } = useSession();
  const [failed, setFailed] = useState(false);
  // Only ever a page of this community, whatever the answer holds.
  const page = site && /^\/(?![/\\])/.test(vote.page) ? `https://${site}${vote.page}` : null;
  const onSite = (label: string) =>
    page ? (
      <>
        {failed ? <Notice tone="danger">We couldn&apos;t open your browser. Go to {page}</Notice> : null}
        <Button
          label={label}
          description={`${label}. Opens ${site} in your browser`}
          onPress={() => {
            setFailed(false);
            Linking.openURL(page).catch(() => setFailed(true));
          }}
        />
      </>
    ) : null;

  switch (vote.standing) {
    case 'can':
      return (
        <>
          <Notice tone={vote.yourVote ? 'success' : 'info'}>
            {vote.yourVote
              ? `You voted ${choiceLabel[vote.yourVote]}. You can change it until voting ends.`
              : page
                ? "Voting in the app isn't ready yet, so you vote on your community's site."
                : 'You can vote on this. Voting in the app is on its way.'}
          </Notice>
          {onSite(vote.yourVote ? `Change it on ${site}` : `Vote on ${site}`)}
        </>
      );
    case 'no-wallet':
      return (
        <>
          <Notice>Voting needs a wallet linked to your account. It&apos;s free, and you do it once.</Notice>
          {onSite(`Link one on ${site}`)}
        </>
      );
    case 'not-approved':
      return <Notice>You can vote once an organizer approves you.</Notice>;
    case 'too-recent':
      return <Notice>You were approved after this vote started, so you can vote on the next one.</Notice>;
    case 'members-only':
      return (
        <>
          <Notice>Only members of {vote.group.title} can vote.</Notice>
          <Link href={{ pathname: '/group/[id]', params: { id: vote.group.id } }} asChild>
            <LinkRow title="See the group" />
          </Link>
        </>
      );
    case 'unknown':
      return <Notice>We couldn&apos;t check whether you can vote. Pull down to try again.</Notice>;
    default:
      return null;
  }
}

const styles = StyleSheet.create({
  stage: { alignItems: 'center', gap: space.xs },
  centred: { textAlign: 'center' },
  // Lines up with the words beside a fact's drawing.
  under: { marginLeft: 34, marginTop: -space.sm },
  count: { flexDirection: 'row', alignItems: 'center', gap: space.sm },
  swatch: { width: 12, height: 12, borderRadius: 6 },
  track: { height: 8, borderRadius: radius.pill, backgroundColor: color['tint-line'], overflow: 'hidden' },
  bar: { height: 8, borderRadius: radius.pill },
});
