import type { Metadata } from 'next'
import Form from 'next/form'
import Link from 'next/link'
import { load } from '@/lib/community'
import { Icon } from '@/ui/icon'
import { askFor, Listed, startOf } from '@/ui/lists'
import { SignIn } from '@/ui/parts'
import { Screen } from '@/ui/screen'

export const metadata: Metadata = { title: 'Find' }

const KINDS = { groups: 'Groups', events: 'Events', topics: 'Topics' } as const

export default async function Find({ searchParams }: PageProps<'/find'>) {
  const query = await searchParams
  const kind = (Object.keys(KINDS) as (keyof typeof KINDS)[]).find((one) => one === query.kind) ?? 'groups'
  const words = typeof query.q === 'string' ? query.q.trim() : ''
  const keep = { kind, ...(words && { q: words }) }
  const after = startOf(query, kind)
  const listing = { of: kind, words }
  const page = await load((api) => askFor(api, listing, after))
  if (!page) return <SignIn returnTo={`/find?${new URLSearchParams(keep)}`} />

  const things = kind === 'events' ? 'upcoming events' : kind
  return (
    <Screen
      stage={
        <>
          <h1 className="unseen">Find groups, events and topics</h1>
          <Form action="/find" className="search" role="search" key={`${kind} ${words}`}>
            <input type="hidden" name="kind" value={kind} />
            <input type="search" name="q" defaultValue={words} aria-label={`Search ${kind} by name`} placeholder={`Search ${kind} by name`} />
            <button className="search-button" aria-label="Search">
              <Icon name="search" />
            </button>
          </Form>
          <nav className="kinds" aria-label="What to find">
            {Object.entries(KINDS).map(([one, name]) => (
              <Link key={one} href={`/find?${new URLSearchParams({ ...keep, kind: one })}`} aria-current={one === kind ? 'page' : undefined}>
                {name}
              </Link>
            ))}
          </nav>
        </>
      }
    >
      <h2 className="unseen">{KINDS[kind]}</h2>
      <Listed
        key={`${kind} ${words}`}
        listing={listing}
        page={page}
        after={after}
        keep={keep}
        empty={words ? `No ${things} match “${words}”.` : `There are no ${things} you can see yet.`}
      />
    </Screen>
  )
}
