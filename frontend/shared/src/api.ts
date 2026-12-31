import type { Event, EventSummary, Group, GroupSummary, Me } from './types'

/** What both apps need from a community site. Every method throws ApiError. */
export interface CommunityApi {
  me(): Promise<Me>
  myGroups(): Promise<GroupSummary[]>
  /** The next 20 events of the person's groups and any others they signed up for, soonest first. */
  myEvents(): Promise<EventSummary[]>
  group(id: string): Promise<Group>
  /** Upcoming events, soonest first. */
  groupEvents(id: string): Promise<EventSummary[]>
  event(id: string): Promise<Event>
  /** Both return the event as it stands afterwards. */
  signUp(eventId: string): Promise<Event>
  cancelSignUp(eventId: string): Promise<Event>
}
