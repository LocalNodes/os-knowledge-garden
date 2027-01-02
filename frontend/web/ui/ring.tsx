import type { CSSProperties } from 'react'
import { seatAt, type RingLabel, type Seat, type VoteSeat } from '@shared'

interface Props {
  seats: (Seat | VoteSeat)[]
  /** What the people gather around, such as a day and month. */
  label?: RingLabel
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
      <circle className="ring-line" cx="100" cy="100" r="78" pathLength="1" transform="rotate(-90 100 100)" />
      {seats.map((kind, index) => {
        const { x, y } = seatAt(index, seats.length, BOX)
        const r = kind.startsWith('you') ? seat * (big ? 1.4 : 1.25) : seat
        // For the page's motion: where the middle is from here, and how long this one waits for those before it.
        const from = { '--x': `${(BOX / 2 - x).toFixed(2)}px`, '--y': `${(BOX / 2 - y).toFixed(2)}px`, '--wait': `${Math.min(index * 22, 260)}ms` } as CSSProperties
        return (
          <g key={index} transform={`translate(${x.toFixed(2)} ${y.toFixed(2)})`}>
            {/* A new element for a new kind, so taking a place plays its own motion. */}
            <g key={kind} className={`seat seat-${kind.replace('your-', 'yours seat-')}`} style={from}>
              {kind.endsWith('against') ? <rect x={-r} y={-r} width={2 * r} height={2 * r} rx={r / 3} /> : <circle r={r} />}
              {big && !plain && (kind === 'you' || kind === 'your-for') && <path d="M-7 .5-2.5 5 7-4.5" />}
              {big && kind.endsWith('against') && <path d={`M${-r * 0.4} ${-r * 0.4}l${r * 0.8} ${r * 0.8}m0 ${-r * 0.8}l${-r * 0.8} ${r * 0.8}`} />}
              {big && kind.endsWith('abstain') && <path d="M0 0h.01" />}
            </g>
          </g>
        )
      })}
      <circle className="ring-middle" cx="100" cy="100" r={middle} />
      {label && (
        <text className="ring-label" x="100" textAnchor="middle">
          <tspan x="100" y={big ? 107 : 119} fontSize={(big ? 40 : 54) * (label.day.length > 2 ? 0.72 : 1)}>
            {label.day}
          </tspan>
          {big && (
            <tspan x="100" y="125" fontSize={label.month.length > 9 ? 11 : 13}>
              {label.month}
            </tspan>
          )}
        </text>
      )}
    </svg>
  )
}
