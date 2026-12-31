'use client'

import { Fragment, useState, useTransition, type ReactNode } from 'react'
import { more } from '@/app/actions'
import type { Listing } from './lists'

/** Adds the next part under the list. Without the page's script the link opens that part by itself. */
export function More({ listing, next, href }: { listing: Listing; next: string; href: string }) {
  const [parts, setParts] = useState<ReactNode[]>([])
  const [at, setAt] = useState<string | null>(next)
  const [failed, setFailed] = useState(false)
  const [busy, start] = useTransition()

  const show = () =>
    start(async () => {
      const part = await more(listing, at ?? '').catch(() => null)
      setFailed(!part)
      if (!part) return
      setParts((shown) => [...shown, part.rows])
      setAt(part.next)
    })

  return (
    <>
      {parts.map((part, index) => (
        <Fragment key={index}>{part}</Fragment>
      ))}
      <p role="status" className={failed ? 'notice notice-danger' : 'unseen'}>
        {failed ? "We couldn't load more. Try again." : parts.length > 0 && !busy ? (at ? 'More was added below.' : "That's everything.") : ''}
      </p>
      {at && (
        <a
          className="button button-quiet more"
          href={href}
          aria-disabled={busy}
          onClick={(click) => {
            click.preventDefault()
            if (!busy) show()
          }}
        >
          {busy ? 'Loading…' : 'Show more'}
        </a>
      )}
    </>
  )
}
