import type { CSSProperties } from 'react'
import { seatAt, type Seat, type VoteSeat } from '@shared'

interface Props {
  seats: (Seat | VoteSeat)[]
  /** What the people gather around, such as a day and month. */
  label?: { day: string; month: string }
  /** The one big ring on a page: it stands on the stage and opens when the page arrives. */
  big?: boolean
  /** Without the mark in the person's own place. */
  plain?: boolean
}

const BOX = 200

/**
 * People gathered around one thing, drawn from real numbers.
 *
 * The words beside a ring always say the same, so screen readers skip it.
 */
export function Ring({ seats, label, big = false, plain = false }: Props) {
  const seat = BOX * (seats.length > 16 ? 0.035 : 0.065)
  const middle = BOX * (label ? (big ? 0.23 : 0.27) : 0.12)
  return (
    <svg className={big ? 'ring ring-big' : 'ring'} viewBox={`0 0 ${BOX} ${BOX}`} aria-hidden="true">
      <circle className="ring-line" cx="100" cy="100" r="78" />
      {seats.map((kind, index) => {
        const { x, y } = seatAt(index, seats.length, BOX)
        // The page's motion starts each seat near the middle.
        const from = { '--x': `${(BOX / 2 - x) * 0.7}px`, '--y': `${(BOX / 2 - y) * 0.7}px` } as CSSProperties
        return (
          <g key={index} transform={`translate(${x.toFixed(2)} ${y.toFixed(2)})`}>
            {/* A new element for a new kind, so taking a place plays its own motion. */}
            <g key={kind} className={`seat seat-${kind.replace('your-', 'yours seat-')}`} style={from}>
              <circle r={kind.startsWith('you') ? seat * (big ? 1.4 : 1.25) : seat} />
              {big && !plain && (kind === 'you' || kind === 'your-for') && <path d="M-7 .5-2.5 5 7-4.5" />}
              {big && kind.endsWith('against') && <path d={`M${-seat * 0.45} 0H${seat * 0.45}`} />}
              {big && kind.endsWith('abstain') && <path d="M0 0h.01" />}
            </g>
          </g>
        )
      })}
      <circle className="ring-middle" cx="100" cy="100" r={middle} />
      {label && (
        <text className="ring-label" x="100" textAnchor="middle">
          <tspan x="100" y={big ? 107 : 119} fontSize={big ? 40 : 54}>
            {label.day}
          </tspan>
          {big && (
            <tspan x="100" y="125" fontSize="15">
              {label.month}
            </tspan>
          )}
        </text>
      )}
    </svg>
  )
}
