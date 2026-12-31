'use client'

import { useActionState } from 'react'
import type { Group } from '@shared'
import { changeMembership } from '@/app/actions'

export function Membership({ group: { id, membership, join, canLeave, page } }: { group: Pick<Group, 'id' | 'membership' | 'join' | 'canLeave' | 'page'> }) {
  const [problem, act, busy] = useActionState(changeMembership, null)
  const form = (change: 'join' | 'leave', words: string, sending: string) => (
    <form action={act}>
      <input type="hidden" name="group" value={id} />
      <button name="change" value={change} className={change === 'leave' ? 'button button-quiet' : 'button'} aria-disabled={busy} onClick={(click) => busy && click.preventDefault()}>
        {busy ? sending : words}
      </button>
    </form>
  )
  return (
    <div className="membership">
      <div role="status">{problem && <p className="notice notice-danger">{problem}</p>}</div>
      {membership === 'none' && join === 'open' && form('join', 'Join this group', 'Joining…')}
      {membership === 'none' && join === 'request-only' && (
        <p className="notice">
          An organizer lets people in. <a href={page}>Ask to join on the group&apos;s full page</a>.
        </p>
      )}
      {membership === 'none' && join === 'closed' && <p className="notice">People join this group by invitation.</p>}
      {membership === 'member' && canLeave && (
        <details>
          <summary>Leave this group</summary>
          <p>{join === 'open' ? 'You can join again later.' : "You can't come back by yourself. An organizer has to let you in."}</p>
          {form('leave', 'Leave', 'Leaving…')}
        </details>
      )}
    </div>
  )
}
