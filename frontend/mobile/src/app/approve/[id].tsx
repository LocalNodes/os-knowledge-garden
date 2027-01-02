import { Redirect, router, Stack, useIsFocused, useLocalSearchParams, useNavigation, useRoute } from 'expo-router';
import { useNavigationState } from 'expo-router/react-navigation';
import { useCallback, useEffect, useRef, useState, type ReactNode } from 'react';
import { View } from 'react-native';

import { ApiError, type Payment, type PublicNotice } from '@/api';
import {
  approvals,
  approveProblem,
  loadProblem,
  paymentTitle,
  unreadNotice,
  walletProblem,
  whichPayment,
} from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { isOurs } from '@/site-address';
import { Button, Fact, Loading, Notice, Problem, StageScreen, Type, Where } from '@/ui/components';
import { PaymentFacts } from '@/ui/payment-facts';
import { Public } from '@/ui/public-notice';
import { space, stage } from '@/ui/theme';
import { noteApproval, usePaymentTrip, type Trip } from '@/ui/trip';
import { inTime, theOne, toApiError, useLoad, type Answer } from '@/use-load';
import { exactAmount, signApproval, signsHere, termsOf } from '@/wallet/sign-approval';
import { OtherWallet } from '@/wallet/sign-vote';
import { useWallet, WalletClosed } from '@/wallet/wallet';

export { Broken as ErrorBoundary } from '@/ui/broken';

interface Paper {
  payment: Payment;
  notice: PublicNotice;
}

/**
 * Approving a payment without leaving the app. The payment's own page says what it is for and who approved, so that page
 * always comes first, also for someone who follows a link to this one.
 */
export default function ApproveScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { key } = useRoute();
  /** Whether that page is the one behind this. Not known until this screen has its place. */
  const read = useNavigationState(({ routes }) => {
    const at = routes.findIndex((route) => route.key === key);
    if (at < 0) return null;
    const before = routes[at - 1] as { name: string; params?: { id?: string } } | undefined;
    return before?.name === 'payment/[id]' && before.params?.id === id;
  });
  if (read === null) return null;
  if (!read) return <Redirect href={{ pathname: '/payment/[id]', params: { id } }} />;
  return <Approve id={id} />;
}

const NO_NOTICE: PublicNotice = { needed: false, text: '', details: '', label: '', version: '' };

interface Outcome {
  /** The payment as it was on the screen, and as it was signed. */
  signed: Payment;
  taken: boolean;
}

/** Back to the payment, which asks the site how it stands. */
const leave = (id: string) => router.dismissTo({ pathname: '/payment/[id]', params: { id } });

function Approve({ id }: { id: string }) {
  const api = useCommunityApi();
  const { site } = useSession();
  const { data, error, answer, refresh, replace } = useLoad(
    useCallback(async (): Promise<Paper> => {
      const payment = theOne(id, await api.payment(id));
      const notice = await api.publicNotice(payment.group.id).catch((error: unknown) => {
        // Without such a call there is nothing to read here. The site still has the last word on an approval.
        if (toApiError(error).kind === 'not-found') return NO_NOTICE;
        throw error;
      });
      return { payment, notice };
    }, [api, id]),
  );
  const trip = usePaymentTrip(id, data?.payment ?? null, answer, refresh);
  const [outcome, setOutcome] = useState<Outcome | null>(null);
  /** The form was for what the payment was before, so this is said here. */
  const [changed, setChanged] = useState(false);
  // Only what was signed, whatever the site says by now.
  if (outcome) return <Receipt {...outcome} />;
  if (!data) {
    if (!error) return <Loading label="Loading this payment" />;
    const problem = loadProblem(error, 'this payment');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  const { payment } = data;
  return (
    <About payment={payment}>
      <Fact icon="people">{approvals(payment)}</Fact>
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      {changed ? (
        <Notice tone="danger">
          This payment changed while you were in your wallet, so your approval was not sent. Look at it again.
        </Notice>
      ) : null}
      {signsHere(payment) && isOurs(site) ? (
        // Anything else to agree to is another form, and ends what was going on in this one.
        <Form
          key={termsOf(payment)}
          paper={data}
          trip={trip}
          answer={answer}
          replace={replace}
          refresh={refresh}
          onSent={setOutcome}
          onChanged={setChanged}
        />
      ) : (
        <>
          <Notice>There is nothing for you to approve here. The payment&apos;s own page says how it stands.</Notice>
          <Button label="See the payment" onPress={() => leave(id)} />
        </>
      )}
    </About>
  );
}

function About({ payment, children }: { payment: Payment; children: ReactNode }) {
  // The app's own words for the unit and the network are only true of what it signs.
  const ours = signsHere(payment);
  return (
    <StageScreen
      stage={
        <View style={{ gap: space.xs }}>
          <Where what="Payment" group={payment.group} onStage />
          <Type tone="display" style={{ color: stage.text }}>
            {paymentTitle(payment)}
          </Type>
        </View>
      }>
      <Stack.Screen options={{ title: 'Your approval', headerTitle: '' }} />
      <PaymentFacts verb="Pays" payment={{ ...payment, amount: ours ? exactAmount(payment) : payment.amount }} />
      {ours && payment.transaction ? (
        // What tells two payments apart that are otherwise the same.
        <Type tone="small" selectable>
          {whichPayment(payment.transaction)}
        </Type>
      ) : null}
      {children}
    </StageScreen>
  );
}

function Receipt({ signed, taken }: Outcome) {
  return (
    <About payment={signed}>
      {taken ? (
        <Notice tone="success">You approved this payment.</Notice>
      ) : (
        <Notice>
          We don&apos;t know whether your approval was taken. The payment&apos;s page shows it. If it isn&apos;t there
          in a minute, approving again does no harm: it counts once.
        </Notice>
      )}
      <Button label="Back to the payment" onPress={() => leave(signed.id)} />
    </About>
  );
}

/** What the phone says when a page starts to come or go, which the general type leaves out. */
interface Slides {
  addListener(event: 'transitionStart', heard: (event: { data: { closing: boolean } }) => void): () => void;
}

function Form({
  paper: { payment, notice },
  trip,
  answer,
  replace,
  refresh,
  onSent,
  onChanged,
}: {
  paper: Paper;
  trip: Trip;
  /** Only a fresh one says that this stands so. */
  answer: Answer;
  replace: (paper: Paper) => void;
  refresh: () => void;
  onSent: (outcome: Outcome) => void;
  onChanged: (changed: boolean) => void;
}) {
  const api = useCommunityApi();
  const { site, account: linked, signOut } = useSession();
  const navigation = useNavigation();
  const withWallet = useWallet();
  /** The version of the notice that was ticked. A newer text has to be ticked again. */
  const [ticked, setTicked] = useState<string | null>(null);
  const [problem, setProblem] = useState<string | null>(null);
  /** The site says that something public is still to be read. This group's own notice shows here, another's can't. */
  const [unread, setUnread] = useState(false);
  /** The site takes this one only on its own page. */
  const [onPage, setOnPage] = useState(false);
  const [busy, setBusy] = useState(false);
  const running = useRef(false);
  /** The wallet they signed in with isn't the one the site has for them any more. */
  const other = useRef(false);
  /** What one press of the button started. Leaving ends it for good, so coming back doesn't bring it to life again. */
  const attempt = useRef<{ left: boolean } | null>(null);
  useEffect(() => {
    const leaves = () => {
      if (attempt.current) attempt.current.left = true;
    };
    const stop = navigation.addListener('blur', leaves);
    // Swiping back is leaving from its first moment on, while the page only loses its place once it is gone.
    const slides = navigation as unknown as Slides;
    const stopSliding = slides.addListener('transitionStart', ({ data }) => {
      if (data.closing) leaves();
    });
    return () => {
      stop();
      stopSliding();
      leaves();
    };
  }, [navigation]);
  // To the last digit, as it is signed.
  const amount = exactAmount(payment);
  const last = payment.needed !== null && payment.approvals + 1 >= payment.needed;

  const approve = async () => {
    if (!site || running.current) return;
    if (notice.needed && ticked !== notice.version)
      return setProblem('Read what becomes public, then turn on the switch under it.');
    running.current = true;
    const mine = { left: false };
    attempt.current = mine;
    const here = () => !mine.left && navigation.isFocused();
    // An earlier one may still arrive, so a failure of this one doesn't say that nothing is approved.
    const so =
      trip.check === null ? "you haven't approved it" : "this try didn't count, though an earlier one may have";
    setBusy(true);
    setProblem(null);
    setUnread(false);
    onChanged(false);
    try {
      await withWallet(site, here, async ({ ask, signIn, signOut: leaveWallet }) => {
        if (notice.needed) {
          const agreed = await inTime(api.agreeToNotice(payment.group.id, notice.version));
          // A form that something newer replaced doesn't bring back what it knew.
          if (!here()) throw new WalletClosed();
          replace({ payment, notice: agreed });
        }
        const words = `${amount} to ${payment.account}. "${paymentTitle(payment)}", ${payment.group.title}. ${whichPayment(payment.transaction!)}`;
        const account = await signIn(
          `To approve "${paymentTitle(payment)}"`,
          other.current ? null : (linked ?? undefined),
        );
        const approval = await inTime(api.approval(payment.id)).catch((error: unknown) => {
          // The site has just shown the payment, so what it lacks is this way to approve it.
          if (toApiError(error).kind === 'not-found') throw new ApiError('conflict', undefined, null, 'not-in-app');
          throw error;
        });
        const signed = await signApproval(ask, account, approval, payment, words).catch((error: unknown) => {
          // So that they can sign in to the right one.
          if (error instanceof OtherWallet) {
            other.current = true;
            leaveWallet();
          }
          throw error;
        });
        const sendOnce = async () => {
          // Others may have changed or sent it while this person was reading in the wallet. The site checks that again.
          const now = theOne(payment.id, await inTime(api.payment(payment.id)));
          if (!here()) throw new WalletClosed();
          if (termsOf(now) !== termsOf(payment) || !signsHere(now))
            throw new ApiError('conflict', 'changed', null, 'changed');
          await send(signed, here);
        };
        // The site took nothing while signing in was renewed, so this is once more, after the same look at the payment.
        await sendOnce().catch((error: unknown) => {
          if (toApiError(error).reason !== 'renewed') throw error;
          return sendOnce();
        });
      });
    } catch (error) {
      if (mine.left) return setProblem(`You left this page, so ${so}.`);
      const said = walletProblem(error, so);
      if (said) return setProblem(said);
      const refused = toApiError(error);
      if (refused.kind === 'signed-out') return await signOut();
      // Whatever changed shows at once.
      if (refused.kind === 'conflict' || refused.kind === 'not-found') refresh();
      if (refused.reason === 'changed') return onChanged(true);
      setOnPage(['public-notice', 'on-page', 'refused', 'not-in-app'].includes(refused.reason ?? ''));
      if (refused.reason === 'public-notice') setUnread(true);
      else setProblem(approveProblem(refused, so));
    } finally {
      running.current = false;
      setBusy(false);
    }
  };

  const send = async (signed: string, wanted: () => boolean) => {
    // Whoever leaves before the answer finds on the payment's page that an approval may be on its way.
    const settle = noteApproval(api, payment);
    try {
      const { payment: now } = await inTime(api.approve(payment.id, signed, wanted));
      const taken = termsOf(now) === termsOf(payment) && now.youApproved === true;
      settle(taken ? 'taken' : 'unknown');
      onSent({ signed: payment, taken });
    } catch (thrown) {
      const { kind, reason } = toApiError(thrown);
      // Without a clear no, it may have been taken.
      if (reason !== 'busy' && (kind === 'offline' || kind === 'unknown')) {
        settle('unknown');
        return onSent({ signed: payment, taken: false });
      }
      settle('refused');
      throw thrown;
    }
  };

  // The way back may lead past another screen, so this waits until the form is in view again.
  const focused = useIsFocused();
  const [went, setWent] = useState(false);
  useEffect(() => {
    if (went && focused) leave(payment.id);
  }, [went, focused, payment.id]);

  /** Not while a notice waits here to be read, since that may be all it takes. */
  const elsewhere = onPage && !notice.needed;

  return (
    <>
      <Type>
        {last
          ? 'Yours may be the last approval it needs. After that, it can be sent without asking you again.'
          : 'Once enough people have approved, it can be sent without asking you again.'}
      </Type>
      <Public
        notice={notice}
        ticked={ticked === notice.version}
        onTick={(on) => {
          if (!busy) setTicked(on ? notice.version : null);
        }}
      />
      {problem ? <Notice tone="danger">{problem}</Notice> : null}
      {unread && answer === 'fresh' ? <Notice tone="danger">{unreadNotice(notice.needed)}</Notice> : null}
      {trip.failed ? <Notice tone="danger">We couldn&apos;t open the page of {site}. Try again.</Notice> : null}
      {elsewhere && trip.page ? (
        <Button
          label="Approve on the website"
          description={`Approve on the website. Opens ${site}, where you confirm with your wallet`}
          busy={busy || trip.open}
          onPress={() => void trip.go().then(setWent)}
        />
      ) : null}
      {answer === 'failed' && !busy ? (
        <Button label="Check again" kind="quiet" onPress={refresh} />
      ) : (
        <Button
          kind={elsewhere ? 'quiet' : 'primary'}
          label={`Approve ${amount}`}
          description={`Approve ${amount}. You confirm it with your wallet`}
          busy={busy || trip.open || answer !== 'fresh'}
          onPress={() => void approve()}
        />
      )}
    </>
  );
}
