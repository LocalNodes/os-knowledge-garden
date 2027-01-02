import { votesCast } from '@shared'
import type { ApiError, ApiErrorKind, Author, Choice, EventSummary, GroupSummary, JoinMethod, PaymentSummary, Visibility, VotePayment, VoteSummary } from '@shared'
import { ago, ahead, moment } from './when'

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
    case 'sign-in':
    case 'open':
      return attendance({ attendeeCount: spotsLeft === null ? attendeeCount : null, spotsLeft }).replace(/\.$/, '') || (signup.state === 'open' ? 'Open for sign-up' : 'Sign in to sign up')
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

export const choiceLabel: Record<Choice, string> = { for: 'For', against: 'Against', abstain: 'Abstain' }

/** Where a vote stands for this person, for lists. */
export function voteStanding(vote: Pick<VoteSummary, 'state' | 'startsAt' | 'endsAt' | 'yourVote' | 'needsVote' | 'payment'>): string {
  switch (vote.state) {
    case 'upcoming':
      return `Voting starts ${ahead(vote.startsAt)}`
    case 'open': {
      const ends = `Ends ${ahead(vote.endsAt)}`
      if (vote.yourVote) return `You voted ${choiceLabel[vote.yourVote]}. ${ends}`
      return vote.needsVote ? `You haven't voted yet. ${ends}` : ends
    }
    case 'counting':
      return 'Votes are being counted'
    case 'passed':
      return outcome(vote.payment)
    case 'not-passed':
      return "Didn't pass"
  }
}

/** What came of a vote that passed. Passing alone doesn't mean the money went out. */
function outcome(payment: VotePayment | null): string {
  switch (payment?.progress) {
    case 'waiting':
      return "Passed. The payment hasn't gone out yet"
    case 'sending':
      return 'Passed. The payment is on its way'
    case 'paid':
      return 'Passed and paid'
    case 'stopped':
      return "Passed, but the payment didn't go out"
    default:
      return 'Passed'
  }
}

export function votingTime({ state, startsAt, endsAt }: Pick<VoteSummary, 'state' | 'startsAt' | 'endsAt'>): string {
  if (state === 'upcoming') return `Voting starts ${moment(startsAt)} and ends ${moment(endsAt)}`
  return state === 'open' ? `Voting ends ${moment(endsAt)} (${ahead(endsAt)})` : `Voting ended ${moment(endsAt)}`
}

/** How many voted and how many it takes, or that the site doesn't know. */
export function turnout({ results, state }: Pick<VoteSummary, 'results' | 'state'>): string {
  if (state === 'counting') return 'The votes are being counted'
  if (state === 'upcoming') return 'Nobody can vote yet'
  if (!results) return "We can't show the votes right now"
  const cast = votesCast(results)
  const votes = cast === 1 ? '1 vote' : `${cast} votes`
  return state === 'open' ? `${votes} so far. It needs at least ${results.needed}` : `${votes}. It needed at least ${results.needed}`
}

/** What a vote pays. */
export const price = ({ amount }: Pick<VotePayment, 'amount'>) => amount ?? "an amount we can't show right now"

/** Who a payment goes to. */
export const payee = ({ to, account }: Pick<VotePayment, 'to' | 'account'>) =>
  to ?? (account ? 'an account outside the group' : "someone only the group's members can see")

export const paymentKind: Record<PaymentSummary['kind'], string> = {
  payment: 'Payment',
  change: 'Change to who approves',
  other: 'Contract call',
}

/** What a payment is for, or only that it is one when the details are for the group's members. */
export const paymentTitle = ({ title, kind }: Pick<PaymentSummary, 'title' | 'kind'>) => title ?? paymentKind[kind]

/** Where a payment is, for lists. Nobody may read that it failed or arrived when the site doesn't know. */
export function paymentStanding({ state, yourStep }: Pick<PaymentSummary, 'state' | 'yourStep'>): string {
  switch (state) {
    case 'needs-approvals':
      return yourStep ? 'Needs your approval' : 'Waiting for approvals'
    case 'waiting':
      return 'Approved. An earlier payment goes first'
    case 'ready':
      return yourStep ? 'Approved. You can send it' : 'Approved. An organizer can send it'
    case 'sending':
      return 'Waiting for confirmation'
    case 'sent':
      return 'Sent'
    case 'failed':
      return "Didn't go through, so no money moved"
    case 'unconfirmed':
      return "Couldn't confirm whether this went out"
    case 'cancelled':
      return 'Cancelled'
  }
}

/** How many approved and how many it takes. */
export function approvals({ approvals: given, needed }: Pick<PaymentSummary, 'approvals' | 'needed'>): string {
  const people = given === 0 ? 'Nobody has approved it yet' : given === 1 ? '1 person approved it' : `${given} people approved it`
  return needed === null ? people : `${people}. It needs ${needed}`
}
