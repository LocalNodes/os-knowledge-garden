import Svg, { Circle, Path } from 'react-native-svg';

const drawn = {
  check: <Path d="M5 12.5 9.5 17 19 7.5" />,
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
  people: (
    <>
      <Circle cx="9" cy="8" r="3.5" />
      <Path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.800a3.5 3.5 0 0 1 0 6.400M18 14.500c2.2.9 3.5 2.9 3.5 5.5" />
    </>
  ),
};

/** Always beside words that say the same, so screen readers skip it. */
export function Icon({ name, color, size = 22 }: { name: keyof typeof drawn; color: string; size?: number }) {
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
