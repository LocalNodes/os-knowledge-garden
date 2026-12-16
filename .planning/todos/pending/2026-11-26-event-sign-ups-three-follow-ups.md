# Event sign-ups: three follow-ups from the confirming reads (2 MEDIUM, 1 LOW)


Detail (routes, how) only in ~/Code/localnodes/lead-handoff/private-reports/events-enrollment-1126.md, section "After the fix round". 

## MEDIUM: an invitation is answered only while it is an invitation
Who may answer is already the person it is for (51-01). The answer must also require that the enrollment is in the invited state; a request waiting for the organizer is not answered there. Seam: our own check in localnodes_events (AttendeeListAccess, kind 'invitee'); no Open Social patch. Red test first: a pending request answered by its own person is refused. Source: Codex confirm A (.chief-reviews/51-01-confirm-a.md), from reading and a read-only probe, no run.

## MEDIUM: the permitted site manager gets the organizer's links on the requests and invites lists
The site manager outside members-only groups may already approve, decline and cancel (routes admit them, 51-01); the lists do not offer them the links. Seam: our own hook_entity_operation_alter for event_enrollment in localnodes_events; no patch. Test: a site manager with no enrollment follows the links and the enrollment changes. Source: both confirms (.chief-reviews/51-01-confirm-a.md, -b.md).

## LOW: a co-host sees the event page's enrollments while "Hide enrollments" is on
The co-host may see the names (tab works); the event page's block refuses them by Open Social's own check. Seam: an Open Social patch (with a draft issue), or dropping Open Social's block hook for that one block in our module. Source: both confirms.
