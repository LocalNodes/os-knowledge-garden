import type { Event, VoteResults } from './types'

export function spotsLeft(capacity: number | null, attendees: number): number | null {
  return capacity === null ? null : Math.max(0, capacity - attendees)
}

/** The one action to offer on an event, or null when there is none. */
export function signupAction(event: Pick<Event, 'signup'>): 'sign-up' | 'cancel' | null {
  if (event.signup.state === 'open') return 'sign-up'
  if (event.signup.state === 'going' && event.signup.canCancel) return 'cancel'
  return null
}

/** Everyone who voted. Abstaining counts toward the votes needed. */
export function votesCast(results: Pick<VoteResults, 'for' | 'against' | 'abstain'>): number {
  return results.for + results.against + results.abstain
}
