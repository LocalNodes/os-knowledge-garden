import { votesCast } from './rules'
import type { EventSummary, VoteSummary } from './types'

/** A place in a ring: someone else's, the person's own, or one still open. */
export type Seat = 'taken' | 'you' | 'open'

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

/** The votes cast, with an open place for each one still needed. Unread results show only the person's own. */
export function voteSeats({ results, yourVote }: Pick<VoteSummary, 'results' | 'yourVote'>): Seat[] {
  const voted = yourVote !== null
  if (results === null) return voted ? ['you'] : []
  const cast = Math.max(votesCast(results), voted ? 1 : 0)
  return fill(cast, Math.max(cast, results.needed), voted)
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
