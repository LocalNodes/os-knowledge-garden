import { approvalLabel, approvalSeats, type Approver, type Payment } from '@shared'
import { load } from '@/lib/community'
import { ago } from '@/lib/when'
import { approvals, byline, payee, paymentKind, paymentStanding, paymentTitle, price } from '@/lib/words'
import { Icon } from '@/ui/icon'
import { FullPage, InGroupLine, SignIn } from '@/ui/parts'
import { Prose } from '@/ui/prose'
import { Ring } from '@/ui/ring'
import { Screen } from '@/ui/screen'

export default async function PaymentPage({ params }: PageProps<'/payments/[id]'>) {
  const { id } = await params
  const payment = await load((api) => api.payment(id))
  if (!payment) return <SignIn returnTo={`/payments/${id}`} />

  const { state, yourStep, kind, account, practice, note, page, approvers } = payment
  return (
    <Screen
      stage={
        <>
          <title>{paymentTitle(payment)}</title>
          {/* On a payment that may not have gone out, a check mark would read as done. */}
          <Ring big seats={approvalSeats(payment)} label={approvalLabel(payment)} plain={state === 'unconfirmed' || state === 'failed' || state === 'cancelled'} />
          <h1>{paymentTitle(payment)}</h1>
          <InGroupLine what={paymentKind[kind]} group={payment.group} />
          {payment.author && <p>{byline(payment.author, payment.createdAt)}</p>}
        </>
      }
    >
      {!yourStep && <p className={state === 'sent' ? 'notice notice-success' : state === 'failed' ? 'notice notice-danger' : 'notice'}>{paymentStanding(payment)}.</p>}
      <ul className="facts">
        {kind === 'payment' && (
          <li>
            <Icon name="payment" />
            <span>
              <span>
                {state === 'sent' ? 'Paid' : 'Pays'} {price(payment)} to {payee(payment)}
              </span>
              {account && <span className="account-number">{account}</span>}
              {practice && <span className="muted">This is practice money. It has no real value.</span>}
            </span>
          </li>
        )}
        <li>
          <Icon name="people" />
          <span>{approvals(payment)}</span>
        </li>
      </ul>
      {kind === 'other' && <p className="notice">We can&apos;t describe what this does. Look at it on its full page before you approve it.</p>}
      {note && <p>{note}</p>}
      <Prose text={payment.description} />
      <NextStep payment={payment} />
      {approvers && approvers.length > 0 && <Approvals approvers={approvers} />}
      {page && <FullPage href={page}>See this payment and its public record on its full page</FullPage>}
    </Screen>
  )
}

/** Approving and sending need the person's own proof, which only the site's page asks for. */
function NextStep({ payment: { yourStep, page, kind } }: { payment: Payment }) {
  if (!yourStep) return null
  const what = kind === 'payment' ? 'payment' : 'change'
  return (
    <div className="signup">
      <p className="notice">{yourStep === 'approve' ? `This ${what} needs your approval.` : `This ${what} has enough approvals. You can send it.`}</p>
      {page && (
        <a className="button" href={page}>
          {yourStep === 'approve' ? `Approve this ${what}` : `Send this ${what}`}
        </a>
      )}
    </div>
  )
}

function Approvals({ approvers }: { approvers: Approver[] }) {
  return (
    <section>
      <h2>Who approves</h2>
      <ul className="approvals">
        {approvers.map(({ name, you, approved, approvedAt }, index) => (
          <li key={index}>
            <span>
              {name}
              {you && ' (you)'}
            </span>
            <span className="muted">{approved ? ['Approved', approvedAt && ago(approvedAt)].filter(Boolean).join(' ') : 'Not yet'}</span>
          </li>
        ))}
      </ul>
    </section>
  )
}
