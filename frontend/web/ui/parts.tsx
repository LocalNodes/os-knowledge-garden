import Link from 'next/link'
import type { ReactNode } from 'react'
import type { InGroup } from '@shared'
import { communityName } from '@/lib/community'
import { Icon } from './icon'
import { Ring } from './ring'
import { Screen } from './screen'

/** Signing in happens on the community site, which brings the person back here. */
export function SignIn({ returnTo }: { returnTo: string }) {
  const name = communityName()
  return (
    <Screen
      stage={
        <>
          <title>Sign in</title>
          <Ring big seats={['taken', 'taken', 'taken']} />
          <h1>Sign in to {name}</h1>
          <p>See what&apos;s new in your groups, join in, and say when you&apos;re coming.</p>
        </>
      }
    >
      <p className="content-middle">
        <a className="button" href={`/user/login?destination=${encodeURIComponent(`/app${returnTo === '/' ? '' : returnTo}`)}`}>
          Sign in
        </a>
      </p>
    </Screen>
  )
}

export function FullPage({ href, children }: { href: string; children: ReactNode }) {
  return (
    <p className="full-page">
      <a href={href}>{children}</a>
    </p>
  )
}

/** A section's heading, with a way to add to it. */
export function Heading({ add, children }: { add: { href: string; words: string } | null; children: ReactNode }) {
  return (
    <div className="heading">
      <h2>{children}</h2>
      {add && (
        <Link className="add" href={add.href}>
          <Icon name="plus" />
          {add.words}
        </Link>
      )}
    </div>
  )
}

/** On the stage, under the name of something: what it is, and the group it is in. */
export function InGroupLine({ what, group }: { what: string; group: InGroup }) {
  return (
    <p>
      {what} {group ? 'in ' : 'for the whole community'}
      {group && <Link href={`/groups/${group.id}`}>{group.title}</Link>}
    </p>
  )
}
