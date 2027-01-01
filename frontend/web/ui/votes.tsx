import Link from 'next/link'
import { voteLabel, voteSeats, type VoteSummary } from '@shared'
import { price, voteStanding } from '@/lib/words'
import { Ring } from './ring'

export function VoteRows({ votes, inGroup = false }: { votes: VoteSummary[]; /** On the group's own page, which needn't name it. */ inGroup?: boolean }) {
  return (
    <ul className="rows">
      {votes.map((vote) => (
        <li key={vote.id}>
          <Link href={`/votes/${vote.id}`}>
            <Ring seats={voteSeats(vote)} label={voteLabel(vote)} />
            <span className="row-words">
              <strong>{vote.title}</strong>
              {!inGroup && <span>{vote.group.title}</span>}
              {vote.payment && <span>Pays {price(vote.payment)}</span>}
              <span className={vote.needsVote ? 'standing standing-going' : undefined}>{voteStanding(vote)}</span>
            </span>
          </Link>
        </li>
      ))}
    </ul>
  )
}
