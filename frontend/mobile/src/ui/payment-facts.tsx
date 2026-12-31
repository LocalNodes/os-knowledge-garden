import { StyleSheet } from 'react-native';

import type { VotePayment } from '@/api';
import { payee, price } from '@/messages';

import { Fact, Type } from './components';
import { space } from './theme';

/** All of what is paid, and to which account, so that nobody agrees to something they can't check. */
export function PaymentFacts({
  verb,
  payment,
}: {
  /** Such as 'Pays'. */
  verb: string;
  payment: Pick<VotePayment, 'amount' | 'to' | 'account' | 'practice'>;
}) {
  return (
    <>
      <Fact icon="payment">
        {verb} {price(payment)} to {payee(payment)}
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

const styles = StyleSheet.create({
  // Lines up with the words beside a fact's drawing.
  under: { marginLeft: 34, marginTop: -space.sm },
});
