import Link from 'next/link'
import { memberSeats, type GroupSummary } from '@shared'
import { members } from '@/lib/words'
import { Ring } from './ring'

export function GroupRows({ groups }: { groups: GroupSummary[] }) {
  return (
    <ul className="rows">
      {groups.map((group) => (
        <li key={group.id}>
          <Link href={`/groups/${group.id}`}>
            <Ring seats={memberSeats(group.memberCount)} />
            <span className="row-words">
              <strong>{group.title}</strong>
              {group.summary && <span>{group.summary}</span>}
              <span>{members(group)}</span>
            </span>
          </Link>
        </li>
      ))}
    </ul>
  )
}
