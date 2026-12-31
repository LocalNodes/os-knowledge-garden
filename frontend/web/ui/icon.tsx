const drawn = {
  plus: <path d="M12 5v14M5 12h14" />,
  search: (
    <>
      <circle cx="10.5" cy="10.5" r="6.5" />
      <path d="m15.5 15.5 5 5" />
    </>
  ),
  check: <path d="M5 12.5 9.5 17 19 7.5" />,
  clock: (
    <>
      <circle cx="12" cy="12" r="8.5" />
      <path d="M12 7.5V12l3 2" />
    </>
  ),
  place: (
    <>
      <path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.8 12 21 12 21z" />
      <circle cx="12" cy="9.5" r="2.3" />
    </>
  ),
  payment: (
    <>
      <path d="M3 7h18v11H3z" />
      <circle cx="12" cy="12.5" r="2.3" />
    </>
  ),
  people: (
    <>
      <circle cx="9" cy="8" r="3.5" />
      <path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.5c2.2.9 3.5 2.9 3.5 5.5" />
    </>
  ),
}

/** Always beside words that say the same, so screen readers skip it. */
export function Icon({ name }: { name: keyof typeof drawn }) {
  return (
    <svg className="icon" viewBox="0 0 24 24" aria-hidden="true">
      {drawn[name]}
    </svg>
  )
}
