import type { ReactNode } from 'react'
import type { Comment, Commentable, CommunityApi, EventSummary, FeedItem, GroupSummary, Page, PaymentSummary, Post, TopicSummary, VoteSummary } from '@shared'
import { CommentRows } from './comments'
import { EventRows } from './events'
import { GroupRows } from './groups'
import { ItemRows } from './items'
import { More } from './more'
import { PaymentRows } from './payments'
import { VoteRows } from './votes'

/** Which long list this is, as the browser sends it back to get the next part. */
export type Listing =
  | { of: 'feed' }
  | { of: 'groups' | 'events' | 'topics'; words: string }
  | { of: 'group-topics' | 'group-posts' | 'group-votes' | 'group-payments'; id: string }
  | { of: 'comments'; on: Commentable; id: string; canComment: boolean }

type Listed = FeedItem | GroupSummary | EventSummary | TopicSummary | Post | VoteSummary | PaymentSummary | Comment

export function askFor(api: CommunityApi, listing: Listing, after?: string): Promise<Page<Listed>> {
  switch (listing.of) {
    case 'feed':
      return api.feed(after)
    case 'groups':
      return api.findGroups({ words: listing.words, after })
    case 'events':
      return api.findEvents({ words: listing.words, after })
    case 'topics':
      return api.findTopics({ words: listing.words, after })
    case 'group-topics':
      return api.groupTopics(listing.id, after)
    case 'group-posts':
      return api.groupPosts(listing.id, after)
    case 'group-votes':
      return api.groupVotes(listing.id, after)
    case 'group-payments':
      return api.groupPayments(listing.id, after)
    case 'comments':
      return api.comments(listing.on, listing.id, after)
  }
}

export function rowsOf(listing: Listing, items: Listed[], later: boolean): ReactNode {
  switch (listing.of) {
    case 'feed':
      return <ItemRows items={items as FeedItem[]} />
    case 'groups':
      return <GroupRows groups={items as GroupSummary[]} />
    case 'events':
      return <EventRows events={items as EventSummary[]} />
    case 'topics':
    case 'group-topics':
      return <ItemRows items={(items as TopicSummary[]).map((topic) => ({ kind: 'topic', at: topic.postedAt, topic }))} inGroup={listing.of === 'group-topics'} />
    case 'group-posts':
      return <ItemRows items={(items as Post[]).map((post) => ({ kind: 'post', at: post.postedAt, post }))} inGroup />
    case 'group-votes':
      return <VoteRows votes={items as VoteSummary[]} inGroup />
    case 'group-payments':
      return <PaymentRows payments={items as PaymentSummary[]} inGroup />
    case 'comments':
      return <CommentRows comments={items as Comment[]} about={listing} later={later} />
  }
}

/** The part of the address that says where in a list to start, for people without scripts. */
export function startOf(query: Record<string, string | string[] | undefined>, of: Listing['of']): string | undefined {
  return query.of === of && typeof query.after === 'string' ? query.after : undefined
}

/** One part of a long list, with a way to the next. */
export function Listed({
  listing,
  page: { items, next },
  after,
  empty,
  keep = {},
}: {
  listing: Listing
  page: Page<Listed>
  after?: string
  empty: string
  /** What else the page's address holds. */
  keep?: Record<string, string>
}) {
  const address = (more: Record<string, string>) => `?${new URLSearchParams({ ...keep, ...more })}`
  return (
    <div>
      {after && (
        <p>
          <a href={address({})}>Start from the top</a>
        </p>
      )}
      {items.length === 0 ? <p className="muted">{empty}</p> : rowsOf(listing, items, false)}
      {next && <More key={next} listing={listing} next={next} href={address({ of: listing.of, after: next })} />}
    </div>
  )
}
