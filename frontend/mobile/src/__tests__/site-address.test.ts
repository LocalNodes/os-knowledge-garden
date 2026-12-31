import { parseSiteAddress } from '@/site-address';

test.each([
  ['maple-street.example', 'maple-street.example'],
  ['  Maple-Street.Example ', 'maple-street.example'],
  ['https://maple-street.example/user/login?x=1', 'maple-street.example'],
  ['maple-street.example.', 'maple-street.example'],
])('reads %p as a community', (typed, host) => {
  expect(parseSiteAddress(typed)).toBe(host);
});

test.each([
  '',
  'maple street',
  'localhost',
  '127.0.0.1',
  'maple-street.example:8080',
  'https://maple-street.example@evil.example',
  'ftp://maple-street.example',
  '-maple.example',
  'javascript:alert(1)',
])('refuses %p', (typed) => {
  expect(parseSiteAddress(typed)).toBeNull();
});
