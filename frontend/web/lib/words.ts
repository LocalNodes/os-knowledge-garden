import type { ApiError, ApiErrorKind, Author, EventSummary, GroupSummary, JoinMethod, Visibility } from '@shared'
import { ago } from './when'

export const visibility: Record<Visibility, string> = {
  public: 'Anyone can see this group',
  community: 'Community members can see this group',
  members: 'Only its members can see this group',
}

export const members = ({ memberCount }: Pick<GroupSummary, 'memberCount'>) =>
  memberCount === 1 ? '1 member' : `${memberCount} members`

/** Who may see one topic, event or post. */
export const audience: Record<Visibility, string> = {
  public: 'Anyone',
  community: 'Community members',
  members: 'Only members of the group',
}

export const joining: Record<JoinMethod, string> = {
  open: 'Anyone who can see it joins at once',
  'request-only': 'People ask, and an organizer lets them in',
  closed: 'Only people you invite',
}

/** What the person chose if it is allowed here. Otherwise the community, before anything wider. */
export function firstVisibility(allowed: Visibility[], wanted?: string): Visibility | undefined {
  return allowed.find((one) => one === wanted) ?? (['community', 'members', 'public'] as const).find((one) => allowed.includes(one))
}

/** Who wrote something and when, such as 'Bo Lindqvist, 2 hours ago'. */
export const byline = (author: Author, at: string) => [author?.name, ago(at)].filter(Boolean).join(', ')

/** How much was said about something, or nothing when nobody did. */
export const talk = (count: number) => (count === 0 ? '' : count === 1 ? '1 comment' : `${count} comments`)

/** How many are going and how many places are left, as far as the organizer shows it. */
export function attendance({ attendeeCount, spotsLeft }: Pick<EventSummary, 'attendeeCount' | 'spotsLeft'>): string {
  const going = attendeeCount === null ? null : attendeeCount === 0 ? 'nobody has signed up yet' : attendeeCount === 1 ? '1 person is going' : `${attendeeCount} people are going`
  const left = spotsLeft === null ? null : spotsLeft === 0 ? 'no places left' : spotsLeft === 1 ? '1 place left' : `${spotsLeft} places left`
  const all = [going, left].filter(Boolean).join(', ')
  return all && `${all[0]?.toUpperCase()}${all.slice(1)}.`
}

/** One short line on where an event stands for this person, for lists. */
export function standing({ signup, attendeeCount, spotsLeft }: Pick<EventSummary, 'signup' | 'attendeeCount' | 'spotsLeft'>): string {
  switch (signup.state) {
    case 'going':
      return "You're going"
    case 'full':
      return 'Full'
    case 'closed':
      return 'Sign-up is closed'
    case 'request-only':
      return 'The organizer confirms each place'
    case 'members-only':
      return 'For group members'
    case 'open':
      return attendance({ attendeeCount: spotsLeft === null ? attendeeCount : null, spotsLeft }).replace(/\.$/, '') || 'Open for sign-up'
  }
}

export function signupProblem(kind: ApiErrorKind): string {
  switch (kind) {
    case 'conflict':
      return 'This event changed while you were looking. This page now shows how it is.'
    case 'not-found':
      return 'This event is no longer here.'
    case 'not-allowed':
      return "The site didn't accept that. Reload this page and try again."
    default:
      return "We couldn't tell whether that worked. Reload this page to see if you're signed up before you try again."
  }
}

export function membershipProblem(kind: ApiErrorKind): string {
  switch (kind) {
    case 'conflict':
      return 'This group changed while you were looking. This page now shows how it is.'
    case 'not-allowed':
      return "The site didn't accept that. Reload this page and try again."
    default:
      return "We couldn't tell whether that worked. Reload this page before you try again."
  }
}

/** Why something new wasn't added. What the person wrote is still in the form. */
export function addProblem(error: ApiError): string {
  switch (error.kind) {
    case 'invalid':
      // The site may send its own sentence. Without one the message is only the kind.
      return error.message === error.kind ? "The site didn't accept this. Check it and try again." : error.message
    case 'signed-out':
      return "You're signed out. Sign in again in another tab, then come back and press the button again."
    case 'not-found':
    case 'conflict':
      return "You can't add this here."
    default:
      return "That didn't work. Try again. It won't be added twice."
  }
}
