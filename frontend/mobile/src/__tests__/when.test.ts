import { formatWhen } from '@/when';

// Some ICU versions put a narrow no-break space before AM and PM.
const plain = (value: { day: string; hours: string }) => ({
  day: value.day,
  hours: value.hours.replace(/\u202f/g, ' '),
});

test("keeps the event's own clock time, whatever zone the phone is in", () => {
  const when = plain(formatWhen('2027-03-20T10:00:00-07:15', '2027-03-20T13:00:00-07:15', 'en-US'));
  expect(when.day).toContain('March 20, 2027');
  // No place uses -07:15, so the zone is always named here.
  expect(when.hours).toBe('10:00 AM to 1:00 PM (UTC-7:15)');
});

test("leaves the zone out when the phone is in the event's zone", () => {
  const at = new Date(2027, 2, 20, 10, 0);
  const minutes = -at.getTimezoneOffset();
  const two = (n: number) => String(n).padStart(2, '0');
  const offset = `${minutes < 0 ? '-' : '+'}${two(Math.floor(Math.abs(minutes) / 60))}:${two(Math.abs(minutes) % 60)}`;
  expect(plain(formatWhen(`2027-03-20T10:00:00${offset}`, null, 'en-US')).hours).toBe('10:00 AM');
});

test('names the day an event ends when it runs past midnight', () => {
  expect(plain(formatWhen('2027-03-20T22:00:00+07:15', '2027-03-21T01:00:00+07:15', 'en-US')).hours).toContain('March 21');
});

test('shows nothing for a date it cannot read', () => {
  expect(formatWhen('soon', null)).toEqual({ day: '', hours: '' });
});
