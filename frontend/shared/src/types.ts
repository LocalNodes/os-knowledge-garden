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
 * - sign-in: for a visitor, who finds out once signed in
 * - request-only: the organizer approves people, which these apps do not do yet
 */
export type SignupState = 'open' | 'going' | 'full' | 'members-only' | 'closed' | 'request-only' | 'sign-in'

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

export type Choice = 'for' | 'against' | 'abstain'

/**
 * Where a vote stands. Counting: voting is over and the count isn't final.
 * It passes with at least `needed` votes, abstentions included, and more for than against.
 */
export type VoteState = 'upcoming' | 'open' | 'counting' | 'passed' | 'not-passed'

export interface VoteResults {
  for: number
  against: number
  abstain: number
  /** How many votes it takes to count at all. */
  needed: number
  /** When the site last read these. */
  asOf: string
}

/** What a passed vote pays from the group's fund. */
export interface VotePayment {
  /** With its currency, such as '0.05 ETH'. Null when the site can't read it. */
  amount: string | null
  /** Who gets it. Null with an account: nobody in the group. Null without one: only the group's members see who. */
  to: string | null
  /** The whole address. */
  account: string | null
  /** True for test money, which is worth nothing. */
  practice: boolean
  /** Null until the vote has passed. */
  progress: 'waiting' | 'sending' | 'paid' | 'stopped' | null
}

export interface VoteSummary {
  id: string
  title: string
  /** A payment carries itself out when it passes. A decision is only words. */
  kind: 'payment' | 'decision'
  group: { id: string; title: string }
  state: VoteState
  startsAt: string
  endsAt: string
  /** Null while they are being counted, or when the site couldn't read them. */
  results: VoteResults | null
  yourVote: Choice | null
  /** When that vote was signed, in seconds, as its message says. Tells an app whether this answer covers a vote it just sent. */
  yourVoteAt?: number | null
  /** True when it is open and this person can vote, but hasn't. */
  needsVote: boolean
  payment: VotePayment | null
}

/**
 * Whether the signed-in person can vote on it.
 *
 * - can: may vote, or change their vote
 * - no-wallet: has to link a wallet to their account first
 * - not-approved: an organizer has to let them vote first
 * - too-recent: was let in after this vote started, so can vote on the next one
 * - members-only: isn't in the group
 * - closed: voting isn't open
 * - unknown: the site couldn't check
 */
export type VoteStanding = 'can' | 'no-wallet' | 'not-approved' | 'too-recent' | 'members-only' | 'closed' | 'unknown'

export interface Vote extends VoteSummary {
  /** Null for people outside the group too. */
  author: Author
  /** A sentence from the site on what happens next, such as when a payment goes out. */
  note: string | null
  /** Plain text; paragraphs are separated by a blank line. */
  description: string
  standing: VoteStanding
  /** What a vote on this names, for apps that have it signed themselves. Without it, people vote on the site's page. */
  signing?: { space: string; proposal: string } | null
  /** Its page on the community site, as a path: '/group/12/votes/3'. People vote there. */
  page: string
}

/** What a vote, an approval or a payment puts on a record that can't be erased, in the site's own words. */
export interface PublicNotice {
  /** True until this person has agreed to this version, for this group. */
  needed: boolean
  /** The texts are empty when the site has no notice. */
  text: string
  details: string
  /** What the person ticks. */
  label: string
  version: string
}

/** A message in the form wallets sign (EIP-712). */
export interface TypedData {
  domain: Record<string, unknown>
  types: Record<string, { name: string; type: string }[]>
  primaryType: string
  message: Record<string, unknown>
}

/** One choice, ready to sign. An app that checks it against the vote's `signing` knows it is for the right one. */
export interface Ballot {
  group: { id: string; title: string }
  title: string
  choice: Choice
  /** The wallet linked to this person's account. Only its signature counts. */
  address: string
  /** For wallets that want it in the domain, which `typedData` leaves out. */
  chainId: number
  typedData: TypedData
}

/** The site takes these keys in this order, and no others. */
export interface SignedVote {
  address: string
  sig: string
  data: {
    /** As it was signed. */
    domain: Record<string, unknown>
    types: { Vote: { name: string; type: string }[] }
    message: Record<string, unknown>
  }
}

/**
 * How far a payment from a group's fund is. They go out in order, one at a time.
 *
 * - needs-approvals: too few approvers have approved it
 * - waiting: approved, but an earlier one goes first
 * - ready: approved, and next to be sent
 * - sending: on its way
 * - unconfirmed: it was sent, but the site couldn't confirm what came of it. Never say it failed or arrived
 */
export type PaymentState =
  | 'needs-approvals'
  | 'waiting'
  | 'ready'
  | 'sending'
  | 'sent'
  | 'failed'
  | 'unconfirmed'
  | 'cancelled'

export interface PaymentSummary {
  id: string
  /** A change is about who approves, and moves no money. Other is something the site can't describe. */
  kind: 'payment' | 'change' | 'other'
  group: { id: string; title: string }
  /** Null when only the group's members see the details. */
  title: string | null
  /** With its currency, such as '0.05 ETH'. Null when there is none, or the site can't read or show it. */
  amount: string | null
  /** Who gets it, by name. Null with an account: nobody in the group. Null without one: nobody, or only members see who. */
  to: string | null
  /** The whole address. */
  account: string | null
  state: PaymentState
  approvals: number
  /** Null when the site couldn't read it. */
  needed: number | null
  youApproved: boolean
  /** What this person can do for it now. Null: nothing. */
  yourStep: 'approve' | 'send' | null
  /** True for test money, which is worth nothing. */
  practice: boolean
  createdAt: string
}

export interface Approver {
  /** A member's name, or a short account when it is nobody in the group. */
  name: string
  you: boolean
  approved: boolean
  approvedAt: string | null
}

export interface Payment extends PaymentSummary {
  /** Null when only the group's members see the details. */
  author: Author
  /** Plain text; paragraphs are separated by a blank line. Empty when there is none or it may not be shown. */
  description: string
  /** Everyone who may approve it. Null when only the group's members see who. */
  approvers: Approver[] | null
  /** A sentence from the site, such as why it can't be approved here. */
  note: string | null
  /**
   * The exact amount, in the smallest unit of the network's own coin. `amount` is only for reading: it is cut short. Both
   * are null when the account is hidden or it isn't a payment in that coin. Then people approve on the site's page.
   */
  value?: string | null
  coin?: { name: string; decimals: number } | null
  /**
   * Which transaction this payment is: the fund's own account, its network, and the payment's number in the fund. Null
   * whenever `value` is. An approval is only signed when it is for exactly this one.
   */
  transaction?: { fund: string; chainId: number; nonce: string } | null
  /** Its page on the community site, as a path. People approve and send there. */
  page: string
}

/** One approval, ready to sign (a Safe transaction). An app checks it against the payment it shows. */
export interface Approval {
  group: { id: string; title: string }
  title: string
  /** The wallet linked to this person's account. Only its signature counts. */
  address: string
  chainId: number
  domain: { chainId: number; verifyingContract: string }
  /** `operation` is a number; all other numbers are strings. */
  message: Record<string, unknown>
  approvals: number
  needed: number
  /** True when nothing more is needed after this one. */
  last: boolean
}
