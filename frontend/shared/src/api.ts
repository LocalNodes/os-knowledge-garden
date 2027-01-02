import type {
  Approval,
  Ballot,
  Choice,
  Comment,
  Commentable,
  CreateOptions,
  Event,
  EventSummary,
  FeedItem,
  Group,
  GroupSummary,
  Me,
  NewComment,
  NewEvent,
  NewGroup,
  NewPost,
  NewTopic,
  Page,
  PublicNotice,
  SignedVote,
  Post,
  Payment,
  PaymentSummary,
  Topic,
  TopicSummary,
  Vote,
  VoteSummary,
} from './types'

/** What to look for, in titles. Without words, everything this person may see. */
export interface Search {
  words?: string
  /** The `next` of the part before. */
  after?: string
}

/** What both apps need from a community site. Every method throws ApiError. */
export interface CommunityApi {
  me(): Promise<Me>
  myGroups(): Promise<GroupSummary[]>
  /** The next 20 events of the person's groups and any others they signed up for, soonest first. */
  myEvents(): Promise<EventSummary[]>
  /** What was added to the community lately, newest first. */
  feed(after?: string): Promise<Page<FeedItem>>
  /** By name, from A to Z. */
  findGroups(search: Search): Promise<Page<GroupSummary>>
  /** Upcoming events, soonest first. */
  findEvents(search: Search): Promise<Page<EventSummary>>
  /** Newest first. */
  findTopics(search: Search): Promise<Page<TopicSummary>>
  group(id: string): Promise<Group>
  /** Upcoming events, soonest first. */
  groupEvents(id: string): Promise<EventSummary[]>
  /** Newest first. */
  groupTopics(id: string, after?: string): Promise<Page<TopicSummary>>
  /** Newest first. */
  groupPosts(id: string, after?: string): Promise<Page<Post>>
  /** Both return the group as it stands afterwards. */
  joinGroup(id: string): Promise<Group>
  leaveGroup(id: string): Promise<Group>
  event(id: string): Promise<Event>
  /** Both return the event as it stands afterwards. */
  signUp(eventId: string): Promise<Event>
  cancelSignUp(eventId: string): Promise<Event>
  topic(id: string): Promise<Topic>
  post(id: string): Promise<Post>
  /** Oldest first, each reply somewhere after the comment it answers. */
  comments(on: Commentable, id: string, after?: string): Promise<Page<Comment>>
  addComment(on: Commentable, id: string, comment: NewComment): Promise<Comment>
  /** The open votes of the person's groups, 20 at most, those ending soonest first. */
  openVotes(): Promise<VoteSummary[]>
  /** Open ones first, then those being counted, then the newest. Not found when the group doesn't vote. */
  groupVotes(id: string, after?: string): Promise<Page<VoteSummary>>
  vote(id: string): Promise<Vote>
  /** Not found when this site can't take votes signed in an app. */
  publicNotice(groupId: string): Promise<PublicNotice>
  /** For the version the person read. A conflict when the text has changed since. */
  agreeToNotice(groupId: string, version: string): Promise<PublicNotice>
  /** What the wallet signs for this choice. It is timed now, so ask for it right before signing. */
  ballot(voteId: string, choice: Choice): Promise<Ballot>
  /** A newer vote replaces an older one. After an unclear error the vote may still have counted: load it again. */
  castVote(voteId: string, signed: SignedVote): Promise<{ choice: Choice; vote: Vote }>
  /** What this person can approve or send now, in all their groups, 20 at most, oldest first. */
  waitingPayments(): Promise<PaymentSummary[]>
  /** Unsent ones first, in the order they go out, then the newest. Not found when there is no fund, or this person may not see it. */
  groupPayments(id: string, after?: string): Promise<Page<PaymentSummary>>
  payment(id: string): Promise<Payment>
  /** What this person signs to approve a payment. Refused with a `reason` when they can't, or not in an app. */
  approval(paymentId: string): Promise<Approval>
  /** The signature is checked against their linked account. Approving twice counts once. */
  approve(
    paymentId: string,
    signature: string,
    /**
     * Asked right before it is really sent. No is refused with the reason `left`. When signing in had to be renewed first,
     * it is refused with `renewed`, and then the payment has to be looked at again.
     */
    wanted?: () => boolean,
  ): Promise<{ approvals: number; needed: number; payment: Payment }>
  createOptions(): Promise<CreateOptions>
  createGroup(group: NewGroup): Promise<Group>
  createEvent(event: NewEvent): Promise<Event>
  createTopic(topic: NewTopic): Promise<Topic>
  createPost(post: NewPost): Promise<Post>
}
