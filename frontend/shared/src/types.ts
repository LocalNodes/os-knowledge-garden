/** Ids are UUIDs. Times are ISO 8601 with an offset, or null where the site has none. */

export interface Me {
  id: string
  name: string
}

/** Who may see a group: anyone, signed-in members of the site, or only the group's own members. */
export type Visibility = 'public' | 'community' | 'members'

export interface GroupSummary {
  id: string
  title: string
  /** One or two plain-text lines for a list. */
  summary: string
  memberCount: number
  visibility: Visibility
}

export interface Group extends GroupSummary {
  /** Plain text; paragraphs are separated by a blank line. */
  about: string
  membership: 'member' | 'none'
}

export interface EventSummary {
  id: string
  title: string
  startsAt: string
  endsAt: string | null
  location: string | null
}

/**
 * What the signed-in person can do about an event.
 *
 * - open: may sign up
 * - going: has signed up
 * - full: no places left
 * - closed: sign-up is off, or the event is over
 * - request-only: the organizer approves people, which these apps do not do yet
 */
export type SignupState = 'open' | 'going' | 'full' | 'closed' | 'request-only'

export interface Signup {
  state: SignupState
  /** False when a person who is going can no longer cancel, such as after the event. */
  canCancel: boolean
}

export interface Event extends EventSummary {
  /** Plain text; paragraphs are separated by a blank line. */
  description: string
  group: { id: string; title: string } | null
  attendeeCount: number
  /** Null when the event has no limit. */
  spotsLeft: number | null
  signup: Signup
}
