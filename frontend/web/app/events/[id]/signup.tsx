'use client'

import { useActionState } from 'react'
import { signupAction, type Event } from '@shared'
import { changeSignup } from './actions'

export function Signup({ event }: { event: Pick<Event, 'id' | 'signup' | 'group' | 'page'> }) {
  const [problem, act, busy] = useActionState(changeSignup, null)
  const action = signupAction(event)

  return (
    <form action={act} className="signup">
      <input type="hidden" name="event" value={event.id} />
      <div role="status">
        {problem && <p className="notice notice-danger">{problem}</p>}
        <State event={event} />
      </div>
      {action && (
        <button
          name="change"
          value={action}
          className={action === 'cancel' ? 'button button-quiet' : 'button'}
          aria-disabled={busy}
          onClick={(click) => busy && click.preventDefault()}
        >
          {action === 'cancel' ? (busy ? 'Cancelling…' : 'Cancel my sign-up') : busy ? 'Signing up…' : 'Sign up'}
        </button>
      )}
    </form>
  )
}

function State({ event: { signup, group, page } }: Parameters<typeof Signup>[0]) {
  switch (signup.state) {
    case 'open':
      return null
    case 'going':
      return <p className="notice notice-success">{signup.canCancel ? "You're going." : 'You signed up for this event.'}</p>
    case 'full':
      return <p className="notice">This event is full.</p>
    case 'members-only':
      return <p className="notice">Only members of {group ? group.title : 'its group'} can sign up.</p>
    case 'request-only':
      return (
        <p className="notice">
          The organizer confirms each place. <a href={page}>Ask for yours on the event&apos;s full page</a>.
        </p>
      )
    case 'sign-in':
      return <p className="notice">Sign in to sign up for this event.</p>
    case 'closed':
      return <p className="notice">Sign-up is closed.</p>
  }
}
