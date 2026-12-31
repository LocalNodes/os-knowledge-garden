import { ago, formatStart, formatWhen, startDay, withOffset } from '@/when';

// Some ICU versions put a narrow no-break space before AM and PM.
const plain = (value: { day: string; hours: string | null }) => ({
  day: value.day,
  hours: value.hours?.replace(/\u202f/g, ' '),
});

const timed = (startsAt: string, endsAt: string | null) =>
  formatWhen({ startsAt, endsAt, allDay: false }, 'en-US');

test('shows only the days of an all-day event', () => {
  const allDay = (startsAt: string, endsAt: string | null) => formatWhen({ startsAt, endsAt, allDay: true }, 'en-US');
  expect(allDay('2027-03-20T00:00:00-07:15', '2027-03-20T23:59:00-07:15')).toEqual({
    day: 'Sat, March 20, 2027',
    hours: null,
  });
  expect(allDay('2027-03-20T00:00:00-07:15', '2027-03-21T00:00:00-07:15').day).toBe(
    'Sat, March 20, 2027 to Sun, March 21, 2027',
  );
});

test("keeps the event's own clock time, whatever zone the phone is in", () => {
  const when = plain(timed('2027-03-20T10:00:00-07:15', '2027-03-20T13:00:00-07:15'));
  expect(when.day).toContain('March 20, 2027');
  // No place uses -07:15, so the zone is always named here.
  expect(when.hours).toBe('10:00 AM to 1:00 PM (UTC-7:15)');
});

test("leaves the zone out when the phone is in the event's zone", () => {
  const at = new Date(2027, 2, 20, 10, 0);
  const minutes = -at.getTimezoneOffset();
  const two = (n: number) => String(n).padStart(2, '0');
  const offset = `${minutes < 0 ? '-' : '+'}${two(Math.floor(Math.abs(minutes) / 60))}:${two(Math.abs(minutes) % 60)}`;
  expect(plain(timed(`2027-03-20T10:00:00${offset}`, null)).hours).toBe('10:00 AM');
});

test('names both zones when the clocks change during an event', () => {
  expect(plain(timed('2027-03-14T00:30:00-07:15', '2027-03-14T04:00:00-06:15')).hours).toBe(
    '12:30 AM (UTC-7:15) to 4:00 AM (UTC-6:15)',
  );
});

test('names the day an event ends when it runs past midnight', () => {
  expect(plain(timed('2027-03-20T22:00:00+07:15', '2027-03-21T01:00:00+07:15')).hours).toContain('March 21');
});

test('shows nothing for a date it cannot read', () => {
  expect(timed('soon', null)).toEqual({ day: '', hours: null });
});

test('a list line names the year only when the event is far off', () => {
  const line = (startsAt: string, allDay = false) =>
    formatStart({ startsAt, allDay }, 'en-US', Date.parse('2026-12-31T12:00:00Z')).replace(/\u202f/g, ' ');
  expect(line('2027-01-03T10:00:00+00:00')).toMatch(/^Sun, Jan 3, 10:00 AM/);
  expect(line('2027-01-03T00:00:00+00:00', true)).toBe('Sun, Jan 3');
  expect(line('2027-12-05T00:00:00+00:00', true)).toBe('Sun, Dec 5, 2027');
  expect(line('soon')).toBe('');
});

test("the ring shows the day in the event's own zone", () => {
  expect(startDay({ startsAt: '2027-01-03T23:30:00-11:00' }, 'en-US')).toEqual({ day: '3', month: 'Jan' });
});

test('says how long ago, and the day once it is over a week', () => {
  const now = Date.parse('2027-03-20T12:00:00Z');
  const before = (minutes: number) => ago(new Date(now - minutes * 60_000).toISOString(), now, 'en-US');
  expect([0, 1, 59, 60, 23 * 60, 24 * 60, 6 * 24 * 60].map(before)).toEqual([
    'just now',
    '1 minute ago',
    '59 minutes ago',
    '1 hour ago',
    '23 hours ago',
    '1 day ago',
    '6 days ago',
  ]);
  expect(before(10 * 24 * 60)).toBe('Mar 10');
  expect(before(100 * 24 * 60)).toBe('Dec 10, 2026');
  expect(ago('', now)).toBe('');
});

test("writes a picked moment with the phone's own offset", () => {
  const picked = new Date(2027, 2, 1, 18, 5);
  expect(withOffset(picked)).toMatch(/^2027-03-01T18:05:00[+-]\d\d:\d\d$/);
  expect(Date.parse(withOffset(picked))).toBe(picked.getTime());
  const west = { getTimezoneOffset: () => 435, getTime: () => Date.parse('2027-03-02T01:15:00Z') } as Date;
  expect(withOffset(west)).toBe('2027-03-01T18:00:00-07:15');
});
