# 51-01 summary: the module, and who may open an event's attendee list

## Run (red first, on commit 0f245ee89: the module as an empty shell)

- `AttendeeListAccessKernelTest`: Tests: 7, Assertions: 292, Failures: 5. Literal: "member on view.event_manage_enrollments.page_manage_enrollments (open group) Failed asserting that true is identical to false."; "mo_member on view.event_manage_enrollments.page_manage_enrollments (members-only group) Failed asserting that true is identical to false."; "cohost on the names tab with the box on Failed asserting that false is identical to true."; the scoped permission absent; the wiring absent.
- `AttendeeListAccessTest` (Functional): Tests: 3, Assertions: 53, Failures: 2. Literal: "member on /node/12/all-enrollments Failed asserting that 200 is identical to 403."; "member on /node/12/all-enrollments/configure-action Failed asserting that 500 is identical to 403." `testHiddenEnrollmentsRefuseBothListsToMembers` green (guard, as planned).
- This turns the 11-26 reading into a run on our tests: an ordinary member who may view an event reaches its management list (open group and members-only group they belong to), and the bulk routes pass access and then fail with a server error.
- Already refused on today's code (kept as guards): a co-host who left the members-only group (by the house check); one enrollment's own pages for a member, another event's maker and a group organizer.

## Found while building (from Open Social's code, then pinned by the tests)

- The management list's route carries THREE Open Social checks: the organizer check (`EventManagersController::access`, which also lets in any verified viewer), and `_social_event_enrollments_access` (`EventEnrollmentsAccessCheck`: the event's owner, or "Hide enrollments" off). The second one means that, with the box ticked, a co-host is refused the management list and the names tab on today's code (kernel red line above). Our rule replaces both on the management routes, so the co-host and a permitted site manager reach the list with the box on, as the plan requires.
- The two bulk actions (remove, email) admit only "manage everything enrollments" or the event's organizer. For the site manager outside members-only groups to have the organizer's controls (must_haves), the module swaps in two subclasses (`hook_action_info_alter`) whose access also accepts the attendee-list rule. Nothing else of the actions changes.

## Routes and what guards each (from the installed route collection; `testEveryEnrollmentRouteCarriesTheRule` fails if a route with `{event_enrollment}` appears that is not listed)

| Route | Requirement added (`_localnodes_attendee_list`) | Open Social's check |
|---|---|---|
| view.event_manage_enrollments.page_manage_enrollments | manage | replaced (`_custom_access`, `_social_event_enrollments_access`) |
| social_event_managers.add_enrollees | manage | replaced (`_enrollee_permission`) |
| view.event_manage_enrollment_requests.page_manage_enrollment_requests | manage | none on the route; its own redirect for non-organizers stays (narrower) |
| view.event_manage_enrollment_invites.page_manage_enrollment_invites | manage | replaced (`_social_event_enrollments_access`) |
| social_event_managers.vbo.execute_configurable, .vbo.confirm | manage | kept (`_views_bulk_operation_access`), AND |
| social_event.update_enrollment_request, social_event.enrollment_request_decline_form, social_event_invite.cancel_enrollment_invite | manage | kept (organizer `_custom_access`), AND |
| entity.event_enrollment.canonical, .edit_form, .delete_form | enrollment (the rule or the enrollee) | kept (entity access), AND |
| view.event_enrollments.view_enrollments (the names tab) | names (the rule, or anyone who may view the event while "Hide enrollments" is off and enrollment is on) | `_social_event_enrollments_access` replaced; the view's own permission kept |
| social_event_invite.update_enrollment_invite (the invitee answers their own invitation) | none | kept (the invitee only) |

The house membership check (`_localnodes_house_enrollment`) stays on every one of these (AND).

## Where MembersOnlyScope lives

`html/modules/custom/localnodes_platform/src/Access/MembersOnlyScope.php`: a plain class (no service), phase 49's method names `isMembersOnly()`, `groupIsMembersOnly()`, plus `groupsOf()`. It grants and refuses nothing by itself; `MembersOnlyScopeTest` proves its answer equals `_localnodes_platform_private_house_access()`'s refusal for an outsider and that asking it changes no access result. Phase 49 makes the house function call it. `AttendeeListAccess` treats a missing class as members-only (refuses the site manager): fails closed.

## What a redeployed site gets

The start script's required-modules step turns `localnodes_events` on (required by `localnodes_platform`); its install grants the site manager the scoped permission, and the platform's prune keeps it (named in the allowed list). The rule is code. So a redeployed site gets all of 51-01. Proven later on the walk's existing-site leg (51-11): the module list read back and the list opened signed in.

## Not in the Functional test

User 1: the platform's install blocks its sign-in (`_localnodes_platform_block_host_account`), so its row is in the kernel test only.
