import type { EventSummary } from '@/api';

const PARTS = /^(\d{4})-(\d\d)-(\d\d)T(\d\d):(\d\d)(?::\d\d(?:\.\d+)?)?(Z|[+-]\d\d:?\d\d)$/;

/** The clock time written in an ISO string, kept as if it were UTC. */
function wallClock(iso: string): { date: Date; offsetMinutes: number } | null {
  const match = PARTS.exec(iso);
  if (!match) return null;
  const [, year, month, day, hour, minute, zone] = match;
  const date = new Date(Date.UTC(+year, +month - 1, +day, +hour, +minute));
  const offsetMinutes =
    zone === 'Z' ? 0 : (zone[0] === '-' ? -1 : 1) * (+zone.slice(1, 3) * 60 + +zone.slice(-2));
  return { date, offsetMinutes };
}

function zoneLabel(iso: string, offsetMinutes: number): string {
  if (-new Date(iso).getTimezoneOffset() === offsetMinutes) return '';
  const size = Math.abs(offsetMinutes);
  const minutes = size % 60 ? `:${String(size % 60).padStart(2, '0')}` : '';
  return ` (UTC${offsetMinutes < 0 ? '-' : '+'}${Math.floor(size / 60)}${minutes})`;
}

/**
 * An event's day and hours (null when it lasts all day), in the event's own time zone.
 *
 * People meet in one place, so a phone set to another zone must not shift the
 * hour. When the phone's zone differs, the event's zone is named.
 */
export function formatWhen(
  { startsAt, endsAt, allDay }: Pick<EventSummary, 'startsAt' | 'endsAt' | 'allDay'>,
  locale?: string,
): { day: string; hours: string | null } {
  const start = wallClock(startsAt);
  if (!start) return { day: '', hours: null };
  const end = endsAt ? wallClock(endsAt) : null;
  const day = new Intl.DateTimeFormat(locale, {
    weekday: 'short',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    timeZone: 'UTC',
  });
  const sameDay = !end || start.date.toISOString().slice(0, 10) === end.date.toISOString().slice(0, 10);
  if (allDay) {
    const first = day.format(start.date);
    return { day: sameDay ? first : `${first} to ${day.format(end.date)}`, hours: null };
  }

  const time = new Intl.DateTimeFormat(locale, { hour: 'numeric', minute: '2-digit', timeZone: 'UTC' });
  const from = time.format(start.date);
  const zone = zoneLabel(startsAt, start.offsetMinutes);
  // The clocks can change during an event; then each end names its own zone.
  const endZone = endsAt && end ? zoneLabel(endsAt, end.offsetMinutes) : zone;
  const fromZone = endZone === zone ? '' : zone;
  if (!end) return { day: day.format(start.date), hours: from + zone };

  const until = sameDay ? time.format(end.date) : `${day.format(end.date)}, ${time.format(end.date)}`;
  return { day: day.format(start.date), hours: `${from}${fromZone} to ${until}${endZone}` };
}

/** The day number and short month an event starts on, in its own time zone, for the middle of a ring. */
export function startDay({ startsAt }: Pick<EventSummary, 'startsAt'>, locale?: string): { day: string; month: string } {
  const start = wallClock(startsAt);
  if (!start) return { day: '', month: '' };
  return {
    day: String(start.date.getUTCDate()),
    month: new Intl.DateTimeFormat(locale, { month: 'short', timeZone: 'UTC' }).format(start.date),
  };
}

const TEN_MONTHS = 300 * 86_400_000;

/** When an event starts, short enough for a list. Names the year only when it is far off. */
export function formatStart(
  { startsAt, allDay }: Pick<EventSummary, 'startsAt' | 'allDay'>,
  locale?: string,
  now = Date.now(),
): string {
  const start = wallClock(startsAt);
  if (!start) return '';
  const day = new Intl.DateTimeFormat(locale, {
    weekday: 'short',
    day: 'numeric',
    month: 'short',
    year: Math.abs(Date.parse(startsAt) - now) > TEN_MONTHS ? 'numeric' : undefined,
    timeZone: 'UTC',
  }).format(start.date);
  if (allDay) return day;
  const time = new Intl.DateTimeFormat(locale, { hour: 'numeric', minute: '2-digit', timeZone: 'UTC' }).format(start.date);
  return `${day}, ${time}${zoneLabel(startsAt, start.offsetMinutes)}`;
}
