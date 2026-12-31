import type { SignupState } from '@/api';
import { eventSeats, memberSeats, seatAt } from '@/ui/seats';

function drawn(attendeeCount: number | null, spotsLeft: number | null, state: SignupState = 'open') {
  const seats = eventSeats({ attendeeCount, spotsLeft, signup: { state, canCancel: false } });
  return seats.map((seat) => ({ taken: '#', you: '@', open: '.' })[seat]).join('');
}

test('draws one circle for each person and each open place', () => {
  expect(drawn(4, 8)).toBe('####........');
  expect(drawn(5, 7, 'going')).toBe('####@.......');
  expect(drawn(3, null)).toBe('###');
  expect(drawn(0, null)).toBe('');
  expect(drawn(8, 0, 'full')).toBe('########');
});

test('a hidden attendee count shows only yourself', () => {
  expect(drawn(null, 8)).toBe('');
  expect(drawn(null, 8, 'going')).toBe('@');
});

test('a big event is filled in proportion', () => {
  expect(drawn(30, 30)).toBe('########........');
  expect(drawn(60, null, 'going')).toBe('###############@');
});

test('a big event never looks empty with someone in it, or full with a place left', () => {
  expect(drawn(1, 199)).toBe('#...............');
  expect(drawn(199, 1)).toBe('###############.');
  expect(drawn(0, 200)).toBe('................');
});

test('a big group shows as many circles as fit', () => {
  expect(memberSeats(7)).toHaveLength(7);
  expect(memberSeats(400)).toHaveLength(30);
});

test('the first seat is at the top and the ring stays inside its box', () => {
  expect(seatAt(0, 4, 100).x).toBeCloseTo(50);
  expect(seatAt(0, 4, 100).y).toBeCloseTo(11);
  expect(seatAt(2, 4, 100).y).toBeCloseTo(89);
});
