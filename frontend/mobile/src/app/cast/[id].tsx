import { Redirect, router, Stack, useIsFocused, useLocalSearchParams, useNavigation, useRoute } from 'expo-router';
import { useNavigationState } from 'expo-router/react-navigation';
import { useCallback, useEffect, useRef, useState } from 'react';
import { View } from 'react-native';

import { type Choice as Side, type PublicNotice, type SignedVote, type Vote } from '@/api';
import { castProblem, choiceLabel, loadProblem, signedAt, votingTime } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { laterThan, voteMark } from '@/ui/ballot';
import { Button, Fact, Loading, Notice, Problem, StageScreen, Type, Where } from '@/ui/components';
import { Choice, Toggle } from '@/ui/fields';
import { PaymentFacts } from '@/ui/payment-facts';
import { space, stage } from '@/ui/theme';
import { lastSent, noteSent, useLastSent } from '@/ui/sent';
import { forgetTrip, useTrip, type Trip } from '@/ui/trip';
import { isOurs } from '@/site-address';
import { inTime, toApiError, useLoad } from '@/use-load';
import { NUMBER, OtherWallet, signVote } from '@/wallet/sign-vote';
import { refusedText, useWallet, WalletBusy, WalletClosed, WalletRefused, WalletUnreachable } from '@/wallet/wallet';

const SIDES: Side[] = ['for', 'against', 'abstain'];

interface Paper {
  vote: Vote;
  notice: PublicNotice;
}

/** What came of a vote that was signed here. */
interface Sent {
  choice: Side;
  /** When it was signed, in seconds. */
  at: number;
  /** False when the site gave no clear answer. */
  taken: boolean;
}

/**
 * Choosing and signing a vote without leaving the app. The vote's own page says what it is about, so that page always
 * comes first, also for someone who follows a link to this one.
 */
export default function CastScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { key } = useRoute();
  /** Whether that page is the one behind this. Not known until this screen has its place. */
  const read = useNavigationState(({ routes }) => {
    const at = routes.findIndex((route) => route.key === key);
    if (at < 0) return null;
    const before = routes[at - 1] as { name: string; params?: { id?: string } } | undefined;
    return before?.name === 'vote/[id]' && before.params?.id === id;
  });
  if (read === null) return null;
  if (!read) return <Redirect href={{ pathname: '/vote/[id]', params: { id } }} />;
  return <Cast id={id} />;
}

function Cast({ id }: { id: string }) {
  const api = useCommunityApi();
  const { site } = useSession();
  const { data, error, answer, refresh, replace } = useLoad(
    useCallback(async (): Promise<Paper> => {
      const vote = await api.vote(id);
      return { vote, notice: await api.publicNotice(vote.group.id) };
    }, [api, id]),
  );
  const [outcome, setOutcome] = useState<Sent | null>(null);
  const last = useLastSent(id);
  const trip = useTrip(data?.vote ?? null, answer, refresh, voteMark, laterThan(last));
  if (!data) {
    if (!error) return <Loading label="Loading this vote" />;
    const problem = loadProblem(error, 'this vote');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  const { vote } = data;
  const here = vote.standing === 'can' && vote.signing && isOurs(site);
  // What came of one vote says nothing once there is a later one.
  const receipt = outcome && outcome.at === last && (vote.yourVoteAt ?? 0) <= outcome.at ? outcome : null;
  return (
    <StageScreen
      stage={
        <View style={{ gap: space.xs }}>
          <Where what={vote.kind === 'payment' ? 'Payment' : 'Decision'} group={vote.group} onStage />
          <Type tone="display" style={{ color: stage.text }}>
            {vote.title}
          </Type>
        </View>
      }>
      <Stack.Screen options={{ title: 'Your vote', headerTitle: '' }} />
      <Fact icon="clock">{votingTime(vote)}</Fact>
      {vote.payment ? <PaymentFacts verb="Pays" payment={vote.payment} /> : null}
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      {receipt ? (
        <Outcome {...receipt} onBack={() => leave(id)} />
      ) : here ? (
        <Form paper={data} trip={trip} replace={replace} refresh={refresh} onSent={setOutcome} />
      ) : (
        <>
          <Notice>You can&apos;t vote on this here. The vote&apos;s own page says what you can do.</Notice>
          <Button label="See the vote" onPress={() => router.replace({ pathname: '/vote/[id]', params: { id } })} />
        </>
      )}
    </StageScreen>
  );
}

/** Back to the vote, which asks the site what came of it. */
const leave = (id: string) => router.dismissTo({ pathname: '/vote/[id]', params: { id } });

function Form({
  paper: { vote, notice },
  trip,
  replace,
  refresh,
  onSent,
}: {
  paper: Paper;
  trip: Trip;
  replace: (paper: Paper) => void;
  refresh: () => void;
  onSent: (sent: Sent) => void;
}) {
  const api = useCommunityApi();
  const { site, account: mine, signOut } = useSession();
  const navigation = useNavigation();
  const withWallet = useWallet();
  const [side, setSide] = useState<Side | null>(null);
  /** The version of the notice that was ticked. A newer text has to be ticked again. */
  const [ticked, setTicked] = useState<string | null>(null);
  const [problem, setProblem] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);
  const running = useRef(false);
  /** The wallet they signed in with isn't the one the site has for them any more. */
  const other = useRef(false);
  const gone = useRef(false);
  useEffect(() => {
    gone.current = false;
    return () => void (gone.current = true);
  }, []);

  const here = () => !gone.current && navigation.isFocused();

  const once = async (steps: () => Promise<void>) => {
    if (running.current) return;
    running.current = true;
    setBusy(true);
    setProblem(null);
    try {
      await steps();
    } catch (error) {
      if (error instanceof WalletClosed) setProblem("You closed the wallet, so your vote wasn't submitted.");
      else if (error instanceof WalletRefused) setProblem(refusedText(error, "your vote wasn't submitted"));
      else if (error instanceof WalletBusy) setProblem('Your wallet is still busy. Wait a moment and try again.');
      else if (error instanceof WalletUnreachable)
        setProblem("Your wallet didn't load, so your vote wasn't submitted. Check your connection and try again.");
      else if (error instanceof OtherWallet)
        setProblem(
          "That isn't the wallet linked to your account, so your vote wasn't submitted. Try again with the right email.",
        );
      else {
        const refused = toApiError(error);
        if (refused.kind === 'signed-out') return await signOut();
        if (refused.reason === 'public-notice' || refused.reason === 'notice-changed') refresh();
        setProblem(castProblem(refused));
      }
    } finally {
      running.current = false;
      setBusy(false);
    }
  };

  const cast = () => {
    if (!site) return;
    if (!side) return setProblem('Choose For, Against or Abstain first.');
    if (notice.needed && ticked !== notice.version)
      return setProblem('Read what becomes public, then turn on the switch under it.');
    void once(() =>
      withWallet(site, here, async ({ ask, signIn, signOut: leaveWallet }) => {
        if (notice.needed) replace({ vote, notice: await inTime(api.agreeToNotice(vote.group.id, notice.version)) });
        const account = await signIn(`To vote on "${vote.title}"`, other.current ? null : (mine ?? undefined));
        // Asked for only now, because the voting service takes no vote that was timed long ago.
        const ballot = await inTime(api.ballot(vote.id, side));
        const about = `${choiceLabel[side]}, which your wallet calls Choice ${NUMBER[side]}. "${vote.title}", ${vote.group.title}`;
        const signed = await signVote(ask, account, ballot, vote, side, about).catch((error: unknown) => {
          // So that they can sign in to the right one.
          if (error instanceof OtherWallet) {
            other.current = true;
            leaveWallet();
          }
          throw error;
        });
        await send(signed, side);
      }),
    );
  };

  const send = async (signed: SignedVote, choice: Side) => {
    const at = signed.data.message.timestamp as number;
    const before = lastSent(api, vote.id);
    // Noted first, so that no screen calls an older vote theirs in the meantime.
    noteSent(api, vote.id, at);
    let taken = false;
    try {
      const said = await inTime(api.castVote(vote.id, signed));
      taken = said.choice === choice;
      if (said.vote.id === vote.id) replace({ vote: said.vote, notice: { ...notice, needed: false } });
    } catch (thrown) {
      const { kind, reason } = toApiError(thrown);
      // Without a clear no, it may have counted.
      if (kind !== 'offline' && (kind !== 'unknown' || reason === 'busy')) {
        noteSent(api, vote.id, before);
        throw thrown;
      }
    }
    // This vote comes after anything that was done on the site's page before.
    forgetTrip(api, vote.id);
    onSent({ choice, at, taken });
  };

  // The way back may lead past another screen, so this waits until the form is in view again.
  const focused = useIsFocused();
  const [went, setWent] = useState(false);
  useEffect(() => {
    if (went && focused) leave(vote.id);
  }, [went, focused, vote.id]);
  const goToSite = () => void trip.go().then(setWent);

  return (
    <>
      <Choice<Side | null>
        label="Your vote"
        options={SIDES.map((value) => ({ value, label: choiceLabel[value] }))}
        value={side}
        onChange={(next) => {
          if (!busy) setSide(next);
        }}
      />
      {notice.text || notice.needed ? (
        <Public
          notice={notice}
          ticked={ticked === notice.version}
          onTick={(on) => {
            if (!busy) setTicked(on ? notice.version : null);
          }}
        />
      ) : null}
      {problem ? <Notice tone="danger">{problem}</Notice> : null}
      <Button
        label={side ? `Vote ${choiceLabel[side]}` : 'Vote'}
        description={`${side ? `Vote ${choiceLabel[side]}` : 'Vote'}. You confirm it with your wallet`}
        busy={busy || trip.open}
        onPress={cast}
      />
      {trip.failed ? <Notice tone="danger">We couldn&apos;t open the page of {site}. Try again.</Notice> : null}
      {trip.page ? (
        <Button
          label="Use another wallet"
          description={`Use another wallet. Opens ${site}, where you choose and confirm`}
          kind="quiet"
          busy={busy || trip.open}
          onPress={goToSite}
        />
      ) : null}
    </>
  );
}

/** What the vote puts on public record. Open until the person has agreed to it once. */
function Public({ notice, ticked, onTick }: { notice: PublicNotice; ticked: boolean; onTick: (on: boolean) => void }) {
  const [open, setOpen] = useState(false);
  if (!notice.needed && !open) return <Button label="What becomes public" kind="quiet" onPress={() => setOpen(true)} />;
  return (
    <View style={{ gap: space.sm }}>
      <Type tone="heading">What becomes public</Type>
      <Type>{notice.text}</Type>
      {notice.details ? <Type tone="small">{notice.details}</Type> : null}
      {notice.needed ? <Toggle label={notice.label} value={ticked} onChange={onTick} /> : null}
    </View>
  );
}

function Outcome({ choice, at, taken, onBack }: Sent & { onBack: () => void }) {
  return (
    <>
      {taken ? (
        <>
          <Notice tone="success">
            Your vote is in: {choiceLabel[choice]}, {signedAt(at)}.
          </Notice>
          <Type>
            The count catches up in about a minute. Until voting ends you can change it. Your last vote counts.
          </Type>
        </>
      ) : (
        <>
          <Notice>
            We don&apos;t know whether your vote {choiceLabel[choice]}, {signedAt(at)}, was taken.
          </Notice>
          <Type>
            The vote&apos;s page shows your vote with the time you signed it. Look there in a minute. While voting is
            open, voting again does no harm, because only your last vote counts.
          </Type>
        </>
      )}
      <Button label="Back to the vote" onPress={onBack} />
    </>
  );
}
