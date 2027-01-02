import Link from 'next/link'
import { approvalLabel, approvalSeats, type PaymentSummary } from '@shared'
import { paymentStanding, paymentTitle } from '@/lib/words'
import { Ring } from './ring'

export function PaymentRows({ payments, inGroup = false }: { payments: PaymentSummary[]; /** On the group's own page, which needn't name it. */ inGroup?: boolean }) {
  return (
    <ul className="rows">
      {payments.map((payment) => (
        <li key={payment.id}>
          <Link href={`/payments/${payment.id}`}>
            <Ring seats={approvalSeats(payment)} label={approvalLabel(payment)} />
            <span className="row-words">
              <strong>{paymentTitle(payment)}</strong>
              {!inGroup && <span>{payment.group.title}</span>}
              {payment.amount && <span>{payment.amount}</span>}
              <span className={payment.yourStep ? 'standing standing-going' : undefined}>{paymentStanding(payment)}</span>
            </span>
          </Link>
        </li>
      ))}
    </ul>
  )
}
