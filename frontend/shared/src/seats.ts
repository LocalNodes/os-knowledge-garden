import type { Choice, EventSummary, PaymentSummary, VoteSummary } from './types'

/** A place in a ring: someone else's, the person's own, or one still open. */
export type Seat = 'taken' | 'you' | 'open'

/** A place in a vote's ring: a vote and what it was, the person's own, or one still needed. */
export type VoteSeat = Choice | `your-${Choice}` | 'open'

/** More circles than this run into each other. */
export const MOST_SEATS = 16
export const MOST_MEMBERS = 30

/**
 * The places around an event, one circle for each.
 *
 * A bigger event gets a full ring filled in proportion; the exact numbers are
 * always in the text beside it. A hidden attendee count shows only yourself.
 */
export function eventSeats({ attendeeCount, spotsLeft, signup }: Pick<EventSummary, 'attendeeCount' | 'spotsLeft' | 'signup'>): Seat[] {
  const going = signup.state === 'going'
  if (attendeeCount === null) return going ? ['you'] : []
  const people = Math.max(attendeeCount, going ? 1 : 0)
  return fill(people, people + Math.max(spotsLeft ?? 0, 0), going)
}

/** The approvals a payment has, with an open place for each one still needed. */
export function approvalSeats({ approvals, needed, youApproved }: Pick<PaymentSummary, 'approvals' | 'needed' | 'youApproved'>): Seat[] {
  const given = Math.max(approvals, youApproved ? 1 : 0)
  return fill(given, Math.max(needed ?? 0, given), youApproved)
}

const CHOICES = ['for', 'against', 'abstain'] as const

/**
 * The votes cast, side by side by choice, with an open place for each one still needed.
 *
 * A bigger vote is drawn in proportion. Unread results show only the person's own vote.
 */
export function voteSeats({ results, yourVote }: Pick<VoteSummary, 'results' | 'yourVote'>): VoteSeat[] {
  if (results === null) return yourVote ? [`your-${yourVote}`] : []
  // The person's own vote may not be in the count yet.
  const votes = CHOICES.map((choice) => Math.max(results[choice], choice === yourVote ? 1 : 0)) as [number, number, number]
  const cast = votes[0] + votes[1] + votes[2]
  const shown = inProportion([...votes, Math.max(results.needed - cast, 0)])
  return [
    ...CHOICES.flatMap((choice, i) =>
      Array.from({ length: shown[i]! }, (_, n) => (choice === yourVote && n === shown[i]! - 1 ? (`your-${choice}` as const) : choice)),
    ),
    ...Array.from({ length: shown[3]! }, () => 'open' as const),
  ]
}

/** For, against, abstain and open places, brought down to what a ring holds. */
function inProportion(real: number[]): number[] {
  const all = real.reduce((sum, n) => sum + n, 0)
  if (all <= MOST_SEATS) return real
  const exact = real.map((n) => (n / all) * MOST_SEATS)
  // Whatever is there at all is seen.
  const shown = exact.map((n) => (n > 0 ? Math.max(Math.floor(n), 1) : 0))
  /** The one that is furthest from its share, too low (1) or too high (-1). */
  const furthest = (way: 1 | -1, among: number[]) =>
    among.reduce((best, i) => ((exact[i]! - shown[i]!) * way > (exact[best]! - shown[best]!) * way ? i : best))
  const sum = () => shown.reduce((total, n) => total + n, 0)
  const some = () => [0, 1, 2, 3].filter((i) => shown[i]! > 1)
  while (sum() < MOST_SEATS) shown[furthest(1, [0, 1, 2, 3].filter((i) => real[i]! > 0))]!++
  while (sum() > MOST_SEATS) shown[furthest(-1, some())]!--
  // A close vote is not a tie.
  if (real[0] !== real[1] && shown[0] === shown[1]) {
    const [ahead, behind] = real[0]! > real[1]! ? [0, 1] : [1, 0]
    shown[ahead]!++
    shown[shown[behind]! > 1 ? behind : furthest(-1, some().filter((i) => i !== ahead))]!--
  }
  // And a tie is one. An odd place left over goes to the rest, which is there, or both would have eight.
  if (real[0] === real[1] && shown[0] !== shown[1]) {
    shown[shown[0]! > shown[1]! ? 0 : 1]!--
    shown[furthest(1, [2, 3].filter((i) => real[i]! > 0))]!++
  }
  return shown
}

/** What stands in the middle of a ring: a number, and under it on a big ring, what it counts. */
export interface RingLabel {
  day: string
  month: string
}

/** How long an open vote still runs, for the middle of its ring. */
export function voteLabel({ state, endsAt }: Pick<VoteSummary, 'state' | 'endsAt'>, now = Date.now()): RingLabel | undefined {
  const minutes = Math.ceil((Date.parse(endsAt) - now) / 60_000)
  if (state !== 'open' || !(minutes > 0)) return undefined
  const left = (n: number, unit: string) => ({ day: String(n), month: `${unit}${n === 1 ? '' : 's'} left` })
  if (minutes < 60) return left(minutes, 'minute')
  if (minutes < 48 * 60) return left(Math.floor(minutes / 60), 'hour')
  return left(Math.floor(minutes / (24 * 60)), 'day')
}

/** How many of the approvals a payment needs are there. */
export function approvalLabel({ state, approvals, needed }: Pick<PaymentSummary, 'state' | 'approvals' | 'needed'>): RingLabel | undefined {
  return state === 'needs-approvals' && needed ? { day: `${approvals}/${needed}`, month: 'approved' } : undefined
}

function fill(people: number, places: number, own: boolean): Seat[] {
  const shown = Math.min(places, MOST_SEATS)
  let filled = people
  if (places > MOST_SEATS) {
    filled = Math.round((people / places) * MOST_SEATS)
    // Never look empty with someone in it, or full with a place left.
    filled = Math.min(Math.max(filled, people > 0 ? 1 : 0), people < places ? MOST_SEATS - 1 : MOST_SEATS)
  }
  return Array.from({ length: shown }, (_, i) => (i >= filled ? 'open' : own && i === filled - 1 ? 'you' : 'taken'))
}

export function memberSeats(memberCount: number): Seat[] {
  return Array.from({ length: Math.min(memberCount, MOST_MEMBERS) }, () => 'taken' as const)
}

/** The centre of a seat, measured from the ring's top left corner. The first is at twelve o'clock. */
export function seatAt(index: number, count: number, size: number): { x: number; y: number } {
  const angle = (index / count) * 2 * Math.PI - Math.PI / 2
  const reach = size * 0.39
  return { x: size / 2 + reach * Math.cos(angle), y: size / 2 + reach * Math.sin(angle) }
}
