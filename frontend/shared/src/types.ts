/** Ids are UUIDs. Times are ISO 8601 with an offset, or null where the site has none. */

export interface Me {
  id: string
  name: string
}

/** Who may see a group: anyone, signed-in members of the site, or only the group's own members. */
export type Visibility = 'public' | 'community' | 'members'

export interface GroupSummary {
  id: string
  title: string
  /** One or two plain-text lines for a list. */
  summary: string
  memberCount: number
  visibility: Visibility
}

/**
 * How the signed-in person gets into a group they are not in.
 *
 * - open: joins at once
 * - request-only: an organizer approves people, which these apps do not do yet
 * - closed: only by invitation, or not at all
 */
export type JoinMethod = 'open' | 'request-only' | 'closed'

export interface Group extends GroupSummary {
  /** Plain text; paragraphs are separated by a blank line. */
  about: string
  membership: 'member' | 'none'
  join: JoinMethod
  /** False for someone who has to stay, such as the group's only organizer. */
  canLeave: boolean
  /** Its page on the community site, as a path: '/group/12'. */
  page: string
}

export interface EventSummary {
  id: string
  title: string
  startsAt: string
  endsAt: string | null
  /** Show the date without a time. */
  allDay: boolean
  location: string | null
  /** Null when it is in no group, or in one this person may not see. */
  group: { id: string; title: string } | null
  /** Null when the organizer hides who is going. */
  attendeeCount: number | null
  /** Null when the event has no limit. */
  spotsLeft: number | null
  signup: Signup
}

/**
 * What the signed-in person can do about an event.
 *
 * - open: may sign up
 * - going: has signed up
 * - full: no places left
 * - members-only: may see the event, but has to join its group to sign up
 * - closed: sign-up is off, or the event is over
 * - request-only: the organizer approves people, which these apps do not do yet
 */
export type SignupState = 'open' | 'going' | 'full' | 'members-only' | 'closed' | 'request-only'

export interface Signup {
  state: SignupState
  /** False when a person who is going can no longer cancel, such as after the event. */
  canCancel: boolean
}

export interface Event extends EventSummary {
  commentCount: number
  canComment: boolean
  /** Plain text; paragraphs are separated by a blank line. */
  description: string
  /** Its page on the community site, as a path: '/node/12'. */
  page: string
}

/** Who wrote something. Null when this person may not see them. */
export type Author = { id: string; name: string } | null

/** The group something belongs to. Null when it is in none, or in one this person may not see. */
export type InGroup = { id: string; title: string } | null

export interface TopicSummary {
  id: string
  title: string
  /** One or two plain-text lines for a list. */
  summary: string
  /** Such as 'Discussion' or 'News'. The site names its own. */
  type: string | null
  author: Author
  postedAt: string
  group: InGroup
  commentCount: number
}

export interface Topic extends TopicSummary {
  canComment: boolean
  /** Plain text; paragraphs are separated by a blank line. */
  body: string
  /** Its page on the community site, as a path: '/node/12'. */
  page: string
}

/** A short message in the stream. These apps show all of it in the list. */
export interface Post {
  id: string
  /** Plain text, like a comment's. */
  text: string
  author: Author
  postedAt: string
  group: InGroup
  /** Its page on the community site, as a path: '/post/12'. */
  page: string
  commentCount: number
  canComment: boolean
}

/** What people can comment on, as its endpoint is called. */
export type Commentable = 'topics' | 'events' | 'posts'

export interface Comment {
  id: string
  text: string
  author: Author
  postedAt: string
  /** The comment this one answers. Replies go one level deep, and comments on a post have none. */
  replyTo: string | null
}

/** Something new in the community. `at` is when it was added. */
export type FeedItem =
  | { kind: 'topic'; at: string; topic: TopicSummary }
  | { kind: 'event'; at: string; event: EventSummary }
  | { kind: 'post'; at: string; post: Post }

/** A part of a long list, 20 items on a real site. */
export interface Page<T> {
  items: T[]
  /** Give it back to get the part after this one. Null at the end. */
  next: string | null
}

/** A place where this person may add something, with who could be allowed to see it. An empty list means not here. */
export interface Place {
  /** Null for outside any group. */
  group: InGroup
  events: Visibility[]
  topics: Visibility[]
  posts: Visibility[]
}

/** What the signed-in person may add to this community. */
export interface CreateOptions {
  /** Null when they may not start groups. */
  group: { visibilities: Visibility[]; joins: JoinMethod[] } | null
  places: Place[]
  topicTypes: { id: string; name: string }[]
}

/**
 * Something to add. The app picks the id, a new UUID, and keeps it for a second
 * try: the site then answers with what the first one made instead of making two.
 */
export interface NewGroup {
  id: string
  title: string
  /** Plain text, like every text below. */
  about: string
  visibility: Visibility
  join: JoinMethod
}

export interface NewEvent {
  id: string
  title: string
  description: string
  /** With an offset, or without one for a time in the zone of the person's account. */
  startsAt: string
  endsAt: string
  allDay: boolean
  location: string | null
  groupId: string | null
  visibility: Visibility
}

export interface NewTopic {
  id: string
  title: string
  body: string
  typeId: string
  groupId: string | null
  visibility: Visibility
}

export interface NewPost {
  id: string
  text: string
  groupId: string | null
  visibility: Visibility
}

export interface NewComment {
  id: string
  text: string
  replyTo: string | null
}
