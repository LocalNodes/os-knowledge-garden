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

const month = new Intl.DateTimeFormat('en', { month: 'short', timeZone: 'UTC' })
const shortDate = { weekday: 'short', day: 'numeric', month: 'short', timeZone: 'UTC' } as const

/** The day an event starts on, for the middle of a ring. */
export function startDay({ startsAt }: Pick<EventSummary, 'startsAt'>): { day: string; month: string } {
  const start = clock(startsAt)
  return { day: String(start.getUTCDate()), month: month.format(start) }
}

/** How long ago something was added, or the day when that is more than a week. */
export function ago(iso: string, now = Date.now()): string {
  const minutes = Math.floor((now - Date.parse(iso)) / 60_000)
  const count = (n: number, unit: string) => `${n} ${unit}${n === 1 ? '' : 's'} ago`
  if (minutes < 1) return 'just now'
  if (minutes < 60) return count(minutes, 'minute')
  if (minutes < 24 * 60) return count(Math.floor(minutes / 60), 'hour')
  if (minutes < 7 * 24 * 60) return count(Math.floor(minutes / (24 * 60)), 'day')
  const thisYear = iso.slice(0, 4) === new Date(now).toISOString().slice(0, 4)
  return new Intl.DateTimeFormat('en', { day: 'numeric', month: 'short', timeZone: 'UTC', ...(!thisYear && { year: 'numeric' }) }).format(clock(iso))
}

/** How far off a moment is, such as 'in 3 days', or the past as `ago` says it. */
export function ahead(iso: string, now = Date.now()): string {
  const minutes = Math.ceil((Date.parse(iso) - now) / 60_000)
  if (minutes <= 0) return ago(iso, now)
  const count = (n: number, unit: string) => `in ${n} ${unit}${n === 1 ? '' : 's'}`
  if (minutes < 60) return count(minutes, 'minute')
  if (minutes < 48 * 60) return count(Math.floor(minutes / 60), 'hour')
  return count(Math.floor(minutes / (24 * 60)), 'day')
}

/** A moment by the person's own clock, such as 'Sun, Jan 3, 6:00 PM'. */
export const moment = (iso: string) => startsShort({ startsAt: iso, allDay: false })

const TEN_MONTHS = 300 * 86_400_000

/** When an event starts, short enough for a list. Names the year only when it is far off. */
export function startsShort({ startsAt, allDay }: Pick<EventSummary, 'startsAt' | 'allDay'>, now = Date.now()): string {
  const start = clock(startsAt)
  const far = Math.abs(start.getTime() - now) > TEN_MONTHS
  const day = new Intl.DateTimeFormat('en', { ...shortDate, ...(far && { year: 'numeric' }) }).format(start)
  return allDay ? day : `${day}, ${time.format(start)}`
}
