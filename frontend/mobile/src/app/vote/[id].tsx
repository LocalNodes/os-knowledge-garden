import { Stack, useLocalSearchParams } from 'expo-router';
import { useCallback, useEffect } from 'react';
import { AppState, StyleSheet, View } from 'react-native';

import { voteSeats, votesCast, type Choice, type VotePayment, type VoteResults } from '@/api';
import { byline, choiceLabel, loadProblem, payee, price, turnout, voteStanding, votingTime } from '@/messages';
import { useCommunityApi } from '@/session';
import { Ballot } from '@/ui/ballot';
import { Fact, Loading, Notice, Problem, StageScreen, Type, Waiting, Where, useWide } from '@/ui/components';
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

  // Counts move on while the phone is away.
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
      footer={
        loaded && loaded.standing !== 'closed' ? (
          <Ballot vote={loaded} unchecked={error !== null} looking={refreshing} look={refresh} />
        ) : null
      }>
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
