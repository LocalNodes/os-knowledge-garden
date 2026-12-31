import type { ReactNode } from 'react'
import { communityName } from '@/lib/community'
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
          <p>See your groups and what they have planned, and say when you&apos;re coming.</p>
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

/** Plain text from the site, a blank line between paragraphs. */
export function Prose({ text }: { text: string }) {
  if (!text) return null
  return (
    <div className="prose">
      {text.split('\n\n').map((paragraph, index) => (
        <p key={index}>{paragraph}</p>
      ))}
    </div>
  )
}

export function FullPage({ href, children }: { href: string; children: ReactNode }) {
  return (
    <p className="full-page">
      <a href={href}>{children}</a>
    </p>
  )
}
