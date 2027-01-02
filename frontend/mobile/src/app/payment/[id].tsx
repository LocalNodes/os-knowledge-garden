import { Stack, useLocalSearchParams } from 'expo-router';
import { useCallback, useEffect } from 'react';
import { AppState, StyleSheet, View } from 'react-native';

import { approvalLabel, type ApiError, type Approver, type Payment, type PaymentSummary } from '@/api';
import { approvals, byline, loadProblem, paymentSeats, paymentStanding, paymentTitle, paymentVerb } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { Button, Fact, Loading, Notice, Problem, StageScreen, Type, Waiting, Where, useWide } from '@/ui/components';
import { Icon } from '@/ui/icon';
import { Rows } from '@/ui/lists';
import { PaymentFacts } from '@/ui/payment-facts';
import { color, space, stage } from '@/ui/theme';
import { Destination, useSeen } from '@/ui/travel';
import { useTrip, type Trip } from '@/ui/trip';
import { useLoad, type Answer } from '@/use-load';
import { formatMoment } from '@/when';

/** On one trip someone can approve and then send, so it is settled only once nothing is theirs to do. */
const nothingLeft = ({ yourStep }: Payment) => yourStep === null;
/** What a trip to the site's page can change about a payment. */
const paymentMark = ({ state, youApproved, yourStep }: Payment) => `${state} ${youApproved} ${yourStep}`;

const WHAT = { payment: 'Payment', change: 'Change', other: 'Request' } as const;

export { Broken as ErrorBoundary } from '@/ui/broken';

export default function PaymentScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const wide = useWide();
  const { data: loaded, error, answer, refreshing, refresh } = useLoad(useCallback(() => api.payment(id), [api, id]));
  const trip = useTrip(loaded, answer, refresh, paymentMark, nothingLeft);
  // What the list knew fills the page until the rest is here.
  const seen = useSeen('payment', id);
  const payment = loaded ?? (error ? null : seen);

  // Others approve and send while the phone is away.
  useEffect(() => {
    const watch = AppState.addEventListener('change', (state) => {
      if (state === 'active') refresh();
    });
    return () => watch.remove();
  }, [refresh]);

  if (!payment) {
    if (!error) return <Loading label="Loading this payment" />;
    const problem = loadProblem(error, 'this payment');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  const { kind } = payment;
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={refresh}
      stage={
        <View style={styles.stage}>
          <Destination
            id={id}
            onStage
            size={wide ? 300 : 184}
            seats={paymentSeats(payment)}
            label={approvalLabel(payment)}
          />
          <Where what={WHAT[kind]} group={payment.group} onStage />
          <Type tone="display" style={[styles.centred, { color: stage.text }]}>
            {paymentTitle(payment)}
          </Type>
          {loaded?.author ? (
            <Type tone="small" style={{ color: stage['text-muted'] }}>
              {byline(loaded.author, loaded.createdAt)}
            </Type>
          ) : null}
        </View>
      }
      footer={loaded?.yourStep ? <Step payment={loaded} answer={answer} trip={trip} again={refresh} /> : null}>
      <Stack.Screen options={{ title: paymentTitle(payment), headerTitle: '' }} />
      {/* After a trip, the next step may be done already, so it isn't called this person's to do. */}
      <Standing payment={trip.check ? { ...payment, yourStep: null } : payment} answer={answer} error={error} />
      <View style={{ gap: 12 }}>
        <Fact icon="people">{approvals(payment)}</Fact>
        {kind === 'payment' ? (
          <PaymentFacts verb={paymentVerb(payment)} payment={payment} />
        ) : (
          <Fact icon="payment">
            {kind === 'change'
              ? "This changes who approves the group's payments. It moves no money."
              : "This app can't show what this does. Look at it on your community's site."}
          </Fact>
        )}
        {loaded?.note ? <Type>{loaded.note}</Type> : null}
      </View>
      {loaded ? (
        <>
          {loaded.description ? <Type>{loaded.description}</Type> : null}
          {loaded.approvers ? <Approvers approvers={loaded.approvers} answer={answer} /> : null}
        </>
      ) : (
        <Waiting label="Loading this payment" />
      )}
    </StageScreen>
  );
}

/** Where it stands: only while the site has just said so, unless that can't change any more. */
function Standing({ payment, answer, error }: { payment: PaymentSummary; answer: Answer; error: ApiError | null }) {
  const { state } = payment;
  const final = state === 'sent' || state === 'failed' || state === 'cancelled';
  if (answer === 'failed' && error)
    return (
      <Notice tone="danger">
        {final ? `${paymentStanding(payment)}. ` : "We couldn't check where this stands now. "}
        {loadProblem(error, 'the latest').detail}
      </Notice>
    );
  // The approvals say it already.
  if (state === 'needs-approvals') return null;
  if (!final && answer === 'awaited') return <Notice>Checking where this stands…</Notice>;
  return (
    <Notice tone={state === 'sent' ? 'success' : state === 'failed' ? 'danger' : 'info'}>
      {paymentStanding(payment)}.
    </Notice>
  );
}

function Approvers({ approvers, answer }: { approvers: Approver[]; answer: Answer }) {
  const missing =
    answer === 'fresh' ? "Hasn't approved" : answer === 'awaited' ? 'Checking…' : "Hadn't approved when we last looked";
  return (
    <View style={{ marginTop: space.md }}>
      <Type tone="heading">Who can approve</Type>
      <Rows>
        {approvers.map(({ name, you, approved, approvedAt }, index) => (
          <View key={index} style={styles.approver}>
            <View style={{ flex: 1 }}>
              <Type tone="label">{you ? `${name} (you)` : name}</Type>
              <Type tone="small">
                {approved ? (approvedAt ? `Approved ${formatMoment(approvedAt)}` : 'Approved') : missing}
              </Type>
            </View>
            {approved ? <Icon name="check" color={color.primary} /> : null}
          </View>
        ))}
      </Rows>
    </View>
  );
}

/**
 * Approving and sending happen on the site's page, where the wallet is asked. The app never signs.
 *
 * It only offers them while the site has just said they are this person's to do. Coming back from the sheet, from
 * another screen or to the app asks the site again. The site may still be recording what was just signed, so after a trip
 * it only offers to look again, or to open the page, where the site itself knows, until nothing is left to do.
 */
function Step({
  payment: { yourStep },
  answer,
  trip: { page, open, failed, check, go },
  again,
}: {
  payment: Payment;
  answer: Answer;
  trip: Trip;
  again: () => void;
}) {
  const { site } = useSession();
  const problem = failed ? <Notice tone="danger">We couldn&apos;t open the page of {site}. Try again.</Notice> : null;
  if (answer === 'failed')
    return (
      <>
        {problem}
        <Button label="Check again" kind="quiet" onPress={again} />
      </>
    );
  const label = yourStep === 'send' ? 'Send' : 'Approve';
  if (!page) return <Notice>You can only {label.toLowerCase()} this in a real community.</Notice>;
  if (check === 'unchanged' || check === 'changed')
    return (
      <>
        {problem}
        <Notice>
          {check === 'changed' && yourStep === 'send'
            ? "It has enough approvals. If you haven't sent it yet, you can on its page."
            : yourStep === 'send'
              ? "The site doesn't show this as sent. If you just sent it, give it a moment."
              : "The site doesn't show your approval. If you just approved it, give it a moment."}
        </Notice>
        <Button label="Check again" busy={open} onPress={again} />
        <Button
          label="Open its page"
          description={`Open its page on ${site}`}
          kind="quiet"
          busy={open}
          onPress={() => void go()}
        />
      </>
    );
  return (
    <>
      {problem}
      {answer === 'fresh' ? (
        <Button
          label={label}
          description={`${label}. Opens ${site}, where you confirm with your wallet`}
          busy={open}
          onPress={() => void go()}
        />
      ) : (
        <Button label="Checking" busy onPress={again} />
      )}
    </>
  );
}

const styles = StyleSheet.create({
  stage: { alignItems: 'center', gap: space.xs },
  centred: { textAlign: 'center' },
  approver: { flexDirection: 'row', alignItems: 'center', gap: space.sm, paddingVertical: 12 },
});
