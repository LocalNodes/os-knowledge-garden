import type { Metadata } from 'next'
import Link from 'next/link'
import { voteSeats, votesCast, type Vote, type VotePayment, type VoteResults } from '@shared'
import { load } from '@/lib/community'
import { byline, choiceLabel, payee, price, turnout, voteStanding, votingTime } from '@/lib/words'
import { Icon } from '@/ui/icon'
import { FullPage, InGroupLine, SignIn } from '@/ui/parts'
import { Prose } from '@/ui/prose'
import { Ring } from '@/ui/ring'
import { Screen } from '@/ui/screen'

export const metadata: Metadata = { title: 'Vote' }

export default async function VotePage({ params }: PageProps<'/votes/[id]'>) {
  const { id } = await params
  const vote = await load((api) => api.vote(id))
  if (!vote) return <SignIn returnTo={`/votes/${id}`} />

  const over = vote.state !== 'open' && vote.state !== 'upcoming'
  const went = vote.state === 'passed' && vote.payment?.progress !== 'stopped'
  return (
    <Screen
      stage={
        <>
          <title>{vote.title}</title>
          <Ring big seats={voteSeats(vote)} />
          <h1>{vote.title}</h1>
          <InGroupLine what={vote.kind === 'payment' ? 'Payment' : 'Decision'} group={vote.group} />
          {vote.author && <p>{byline(vote.author, vote.startsAt)}</p>}
        </>
      }
    >
      {over && <p className={went ? 'notice notice-success' : 'notice'}>{voteStanding(vote)}.</p>}
      <ul className="facts">
        <li>
          <Icon name="clock" />
          <span>{votingTime(vote)}</span>
        </li>
        <li>
          <Icon name="people" />
          <span>{turnout(vote)}</span>
        </li>
        {vote.payment && <Payment payment={vote.payment} />}
      </ul>
      {vote.note && <p>{vote.note}</p>}
      <Prose text={vote.description} />
      <Ballot vote={vote} />
      {vote.results && <Tally results={vote.results} yours={vote.yourVote} over={over} />}
      {vote.page && <FullPage href={vote.page}>The public record of this vote is on its full page</FullPage>}
    </Screen>
  )
}

/** All of what a yes pays, and to which account, so that nobody votes on something they can't check. */
function Payment({ payment }: { payment: VotePayment }) {
  return (
    <li>
      <Icon name="payment" />
      <span>
        <span>
          {payment.progress === 'paid' ? 'Paid' : 'Pays'} {price(payment)} to {payee(payment)}
        </span>
        {payment.account && <span className="account-number">{payment.account}</span>}
        {payment.practice && <span className="muted">This is practice money. It has no real value.</span>}
      </span>
    </li>
  )
}

/** Voting itself needs the person's wallet, which only the site's own page asks for. */
function Ballot({ vote }: { vote: Vote }) {
  const { standing, yourVote, group, page } = vote
  const onSite = (words: string) =>
    page && (
      <a className={yourVote ? 'button button-quiet' : 'button'} href={page}>
        {words}
      </a>
    )
  switch (standing) {
    case 'can':
      return (
        <div className="signup">
          {yourVote && <p className="notice notice-success">You voted {choiceLabel[yourVote]}. You can change it until voting ends.</p>}
          {onSite(yourVote ? 'Change my vote' : 'Vote')}
        </div>
      )
    case 'no-wallet':
      return (
        <div className="signup">
          <p className="notice">Voting needs a wallet linked to your account. It&apos;s free, and you do it once.</p>
          {onSite('Link a wallet')}
        </div>
      )
    case 'not-approved':
      return <p className="notice">You can vote once an organizer approves you.</p>
    case 'too-recent':
      return <p className="notice">You were approved after this vote started, so you can vote on the next one.</p>
    case 'members-only':
      return (
        <p className="notice">
          Only members of <Link href={`/groups/${group.id}`}>{group.title}</Link> can vote.
        </p>
      )
    case 'unknown':
      return <p className="notice">We couldn&apos;t check whether you can vote. Reload this page to try again.</p>
    case 'closed':
      return null
  }
}

function Tally({ results, yours, over }: { results: VoteResults; yours: Vote['yourVote']; over: boolean }) {
  const cast = votesCast(results)
  return (
    <section>
      <h2>{over ? 'The count' : 'Votes so far'}</h2>
      <ul className="tally">
        {(['for', 'against', 'abstain'] as const).map((choice) => (
          <li key={choice} className={`tally-${choice}`}>
            <span>
              {choiceLabel[choice]}
              {yours === choice && ' (your vote)'}
            </span>
            <span>{results[choice]}</span>
            <span className="track" aria-hidden="true">
              <span style={{ width: `${cast ? (results[choice] / cast) * 100 : 0}%` }} />
            </span>
          </li>
        ))}
      </ul>
      <p className="muted">It passes with at least {results.needed} votes and more for than against. Abstaining counts as a vote.</p>
    </section>
  )
}
