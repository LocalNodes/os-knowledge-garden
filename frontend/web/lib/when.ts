import type { EventSummary } from '@shared'

type Times = Pick<EventSummary, 'startsAt' | 'endsAt' | 'allDay'>

/**
 * The clock time written in an ISO string, as if it were UTC.
 *
 * The site sends times in the person's own time zone, so this server's zone
 * must not shift them.
 */
const clock = (iso: string) => new Date(`${iso.slice(0, 16)}Z`)

const date = new Intl.DateTimeFormat('en', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' })
const time = new Intl.DateTimeFormat('en', { hour: 'numeric', minute: '2-digit', timeZone: 'UTC' })

/** An event's day and hours in words: `hours` is empty for an all-day event. */
export function when({ startsAt, endsAt, allDay }: Times): { day: string; hours: string } {
  const start = clock(startsAt)
  const end = endsAt ? clock(endsAt) : null
  const sameDay = !end || startsAt.slice(0, 10) === endsAt?.slice(0, 10)
  if (allDay) return { day: sameDay ? date.format(start) : `${date.format(start)} to ${date.format(end)}`, hours: '' }
  if (!end) return { day: date.format(start), hours: time.format(start) }
  return {
    day: date.format(start),
    hours: `${time.format(start)} to ${sameDay ? time.format(end) : `${time.format(end)} on ${date.format(end)}`}`,
  }
}
