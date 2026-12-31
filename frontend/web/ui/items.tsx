import Link from 'next/link'
import type { FeedItem, InGroup } from '@shared'
import { startsShort } from '@/lib/when'
import { byline, talk } from '@/lib/words'

/** Topics, posts and new events as plain rows. The whole row opens the item; the group's name opens the group. */
export function ItemRows({ items, inGroup = false }: { items: FeedItem[]; /** On the group's own page, which needn't name it. */ inGroup?: boolean }) {
  return (
    <ul className="items">
      {items.map((item) => {
        const { href, title, detail, about, group, said } = describe(item)
        return (
          <li key={`${item.kind}-${href}`}>
            <Link href={href}>{title}</Link>
            {detail && <p>{detail}</p>}
            <p className="muted">
              {/* In a group's list of posts, "Post" says nothing. */}
              {!(inGroup && item.kind === 'post') && (
                <>
                  {about}
                  {!inGroup && group && (
                    <>
                      {' in '}
                      <Link href={`/groups/${group.id}`}>{group.title}</Link>
                    </>
                  )}
                  {'. '}
                </>
              )}
              {said}
            </p>
          </li>
        )
      })}
    </ul>
  )
}

interface Described {
  href: string
  title: React.ReactNode
  detail?: string
  about: string
  group: InGroup
  said: string
}

function describe(item: FeedItem): Described {
  switch (item.kind) {
    case 'topic': {
      const { id, title, summary, type, author, postedAt, group, commentCount } = item.topic
      return { href: `/topics/${id}`, title: <strong>{title}</strong>, detail: summary, about: type ?? 'Topic', group, said: said(byline(author, postedAt), talk(commentCount)) }
    }
    case 'post': {
      const { id, text, author, postedAt, group, commentCount } = item.post
      return { href: `/posts/${id}`, title: <span className="post">{text}</span>, about: 'Post', group, said: said(byline(author, postedAt), talk(commentCount)) }
    }
    case 'event':
      return { href: `/events/${item.event.id}`, title: <strong>{item.event.title}</strong>, detail: startsShort(item.event), about: 'New event', group: item.event.group, said: `Added ${byline(null, item.at)}.` }
  }
}

const said = (...parts: string[]) => parts.filter(Boolean).map((part) => `${part}.`).join(' ')
