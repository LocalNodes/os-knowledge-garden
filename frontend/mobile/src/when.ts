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
 * An event's day and hours in the event's own time zone.
 *
 * People meet in one place, so a phone set to another zone must not shift the
 * hour. When the phone's zone differs, the event's zone is named.
 */
export function formatWhen(
  startsAt: string,
  endsAt: string | null,
  locale?: string,
): { day: string; hours: string } {
  const start = wallClock(startsAt);
  if (!start) return { day: '', hours: '' };
  const end = endsAt ? wallClock(endsAt) : null;
  const day = new Intl.DateTimeFormat(locale, {
    weekday: 'short',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    timeZone: 'UTC',
  });
  const time = new Intl.DateTimeFormat(locale, { hour: 'numeric', minute: '2-digit', timeZone: 'UTC' });
  const from = time.format(start.date);
  const zone = zoneLabel(startsAt, start.offsetMinutes);
  if (!end) return { day: day.format(start.date), hours: from + zone };

  const sameDay = start.date.toISOString().slice(0, 10) === end.date.toISOString().slice(0, 10);
  const until = sameDay ? time.format(end.date) : `${day.format(end.date)}, ${time.format(end.date)}`;
  return { day: day.format(start.date), hours: `${from} to ${until}${zone}` };
}
