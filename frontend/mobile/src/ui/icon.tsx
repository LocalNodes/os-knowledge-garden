import type { ColorValue } from 'react-native';
import Svg, { Circle, Path } from 'react-native-svg';

const drawn = {
  check: <Path d="M5 12.5 9.5 17 19 7.5" />,
  cross: <Path d="m7 7 10 10M17 7 7 17" />,
  home: <Path d="M4 11.5 12 4.500l8 7V20h-5.500v-5.500h-5V20H4z" />,
  search: (
    <>
      <Circle cx="10.5" cy="10.5" r="6.5" />
      <Path d="m15.500 15.500 5 5" />
    </>
  ),
  plus: <Path d="M12 5v14M5 12h14" />,
  person: (
    <>
      <Circle cx="12" cy="8" r="4" />
      <Path d="M4.500 20.500c0-4 3.300-6.500 7.500-6.500s7.500 2.500 7.500 6.500" />
    </>
  ),
  next: <Path d="m9 5 7 7-7 7" />,
  clock: (
    <>
      <Circle cx="12" cy="12" r="8.5" />
      <Path d="M12 7.500V12l3 2" />
    </>
  ),
  place: (
    <>
      <Path d="M12 21s7-6.2 7-11.500a7 7 0 0 0-14 0C5 14.8 12 21 12 21z" />
      <Circle cx="12" cy="9.5" r="2.3" />
    </>
  ),
  payment: (
    <>
      <Path d="M3 7h18v11H3z" />
      <Circle cx="12" cy="12.5" r="2.3" />
    </>
  ),
  people: (
    <>
      <Circle cx="9" cy="8" r="3.5" />
      <Path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.800a3.5 3.5 0 0 1 0 6.400M18 14.500c2.2.9 3.5 2.9 3.5 5.5" />
    </>
  ),
};

/** Always beside words that say the same, so screen readers skip it. */
export function Icon({ name, color, size = 22 }: { name: keyof typeof drawn; color: ColorValue; size?: number }) {
  return (
    <Svg
      aria-hidden
      width={size}
      height={size}
      viewBox="0 0 24 24"
      fill="none"
      stroke={color}
      strokeWidth={2.2}
      strokeLinecap="round"
      strokeLinejoin="round">
      {drawn[name]}
    </Svg>
  );
}
