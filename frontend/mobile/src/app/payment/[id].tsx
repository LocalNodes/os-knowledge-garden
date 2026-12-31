import { Stack, useLocalSearchParams } from 'expo-router';
import { useCallback, useEffect } from 'react';
import { AppState, StyleSheet, View } from 'react-native';

import { type Approver } from '@/api';
import { approvals, byline, loadProblem, paymentSeats, paymentStanding, paymentTitle, paymentVerb } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { Fact, Loading, Notice, Problem, StageScreen, Type, Waiting, Where, useWide } from '@/ui/components';
import { Icon } from '@/ui/icon';
import { Rows } from '@/ui/lists';
import { PaymentFacts } from '@/ui/payment-facts';
import { color, space, stage } from '@/ui/theme';
import { Destination, useSeen } from '@/ui/travel';
import { useLoad } from '@/use-load';
import { formatMoment } from '@/when';

const WHAT = { payment: 'Payment', change: 'Change', other: 'Request' } as const;

export default function PaymentScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const { site } = useSession();
  const wide = useWide();
  const { data: loaded, error, refreshing, refresh } = useLoad(useCallback(() => api.payment(id), [api, id]));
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
  const { state, kind } = payment;
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={refresh}
      stage={
        <View style={styles.stage}>
          <Destination id={id} onStage size={wide ? 300 : 184} seats={paymentSeats(payment)} />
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
      footer={
        loaded?.yourStep ? (
          <Notice>
            This waits for you. You can&apos;t {loaded.yourStep} it in the app yet, so do it on {site}.
          </Notice>
        ) : null
      }>
      <Stack.Screen options={{ title: paymentTitle(payment), headerTitle: '' }} />
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      {state === 'needs-approvals' ? null : (
        <Notice tone={state === 'sent' ? 'success' : state === 'failed' ? 'danger' : 'info'}>
          {paymentStanding(payment)}.
        </Notice>
      )}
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
          {loaded.approvers ? <Approvers approvers={loaded.approvers} /> : null}
        </>
      ) : (
        <Waiting label="Loading this payment" />
      )}
    </StageScreen>
  );
}

function Approvers({ approvers }: { approvers: Approver[] }) {
  return (
    <View style={{ marginTop: space.md }}>
      <Type tone="heading">Who can approve</Type>
      <Rows>
        {approvers.map(({ name, you, approved, approvedAt }, index) => (
          <View key={index} style={styles.approver}>
            <View style={{ flex: 1 }}>
              <Type tone="label">{you ? `${name} (you)` : name}</Type>
              <Type tone="small">
                {approved ? (approvedAt ? `Approved ${formatMoment(approvedAt)}` : 'Approved') : "Hasn't approved"}
              </Type>
            </View>
            {approved ? <Icon name="check" color={color.primary} /> : null}
          </View>
        ))}
      </Rows>
    </View>
  );
}

const styles = StyleSheet.create({
  stage: { alignItems: 'center', gap: space.xs },
  centred: { textAlign: 'center' },
  approver: { flexDirection: 'row', alignItems: 'center', gap: space.sm, paddingVertical: 12 },
});
