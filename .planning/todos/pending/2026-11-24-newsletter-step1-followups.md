---
created: 2026-11-24
source: 22.2-27 build and Codex code read round 1 (c764d7af), `22.2-27-SUMMARY.md` "Todos"
area: newsletter (localnodes_platform), Open Social upstream
severity: MEDIUM/LOW (none HIGH)
gate: item 1 PILOT (an organizer must not be told a newsletter was sent when nothing left; not a merge blocker, every deployed site has https), others none
---

# Newsletter step 1: follow-ups after the build

1. **No https site address, no newsletter, organizer not warned.** `NewsletterMailer::siteUrl()` takes the address from `SERVICE_URL_OPENSOCIAL` / `SERVICE_FQDN_OPENSOCIAL` (`html/sites/default/site-url.php`) and refuses anything not https; the queue worker then sends nothing and logs an error, while the send form has already reported the send. Coolify sets an https address on every deployed site, so a pilot site is not expected to hit this, but the send form (or the action's access/`buildConfigurationForm`) should refuse up front with a plain message when `siteUrl()` is NULL. Lead/chief decides severity.
2. **Anonymous pages set a session cookie.** Every anonymous page writes the private tempstore through the AI assistant block (`ai_deepchat_block` → `AiAssistantApiRunner::setAssistant()` → `setCurrentThreadsKey()`, because `group_assistant`'s `session_one_thread` uses `private_tempstore` memory), which starts a session. The stop route is shielded by `NewsletterStopSessionSubscriber`; the site-wide effect (cookie for every visitor, page cache bypass) is not fixed. Traced by reading code, not by a run.
3. **Open Social upstream:** the Send email guard rail blocks the send and deletes the queued email on an empty VBO batch page whenever the opt-out decorator dropped someone (our action returns early on an empty page). Draft `patches/issues/` issue if wanted.
4. Post `patches/issues/social-user-people-bulk-form-key.md` upstream (owner).
5. Newsletter step 2 (monthly roundup, "community" items left out) and step 3 are deferred (newsletter D1, D3).
6. Owner wording review: send-form line, help page (step labels match the screen), stop page, and the organizer's left-out line, which now also counts reserved demo addresses (M1). Round 1124 changed that line to "@count members were left out: they turned newsletters off, their account is blocked, or their address cannot receive mail." and the send form's message hint to 'Each email already starts with "Hi" and the member's name, so you do not need to add a greeting.'; both are for the owner's review too.

See also [[2026-11-24-newsletter-plan-read-lows]].

## From the Codex confirm read of the fix round (676b7948), both MEDIUM
7. **Replace only the advertised token.** `NewsletterMailer.php:201` runs full token replacement, so an organizer's `[current-user:mail]` resolves to the account running cron (an administrator, via Ultimate Cron's queue path) before Symfony Mailer switches to the recipient, and that address would go to every member. Replace only `[social_user:recipient]` and assert unrelated tokens stay literal. Organizer-authored only; chief to say whether this gates pilot.
8. **Subject loses angle-bracket text.** Escaped token values are decoded before `SocialEmailBroadcastEmailBuilder` runs `strip_tags()` again, so a display name "Ada <Garden>" becomes "Ada ". Use a newsletter builder that takes the plain-text subject without stripping it again; cover `<` and `&`.

## From the Codex confirm of the token change (ac84428c) and the Gemini read of 3005ecc9, none HIGH
9. Item 7 is fixed (ac84428c). Make the one-time sign-in link case bite: a token-service spy that fails on any replace() during send (Codex).
10. Item 8 stands: assert the exact delivered subject for a name with `<` and `&` (Codex).
11. Stop-link tests: add GET `?List-Unsubscribe=One-Click`, POST with that only in the query, POST with a wrong value (question page, setting unchanged); run the bad-link 404 and check-before-load tests for GET too; compare the done page's raw body across two members (Gemini B1).
12. NewsletterSendTest: the advanced-queue check should query `type = 'user_email_queue'` (queue_id is `default`); the D10 real-page check should assert the exact allowed option set (Gemini B2).
13. MemberStatusActionsFormTest: add a disallowed action at index 0 (Gemini B2). NewsletterSendEmail::access(): allow `administer users` OR `view users`, as /admin/people does (Gemini A).
14. Gemini A's MEDIUM is item 1 (no https site address): its fix suggestion is to refuse in validateConfigurationForm() and throw SuspendQueueException in the worker instead of marking the send finished.

## From the Gemini read of the fix round (c764d7af..ac84428c): 0 HIGH, 0 MEDIUM, 2 LOW
15. The subject still goes through PlainTextOutput::renderFromHtml(), so entities the organizer typed in the subject are decoded (`&amp;` arrives as `&`). Decide whether the subject is plain text from the form and drop that step (with item 8).
16. testTheRecipientNameIsFilledIn checks only that the token is gone from the subject; assert the recipient's name is there (review: .../chief/reviews/p222-newsletter-fixround-ac84428c-gemini.md).

## Owner's look (round 1124)
From the screenshot notes of 2026-11-24 (`lead-handoff/newsletter-screens-1124/CAPTIONS.md`). Left as they are for the owner to decide; no code in this round.
17. **The settings line is hidden by default.** "Newsletters from the site organizers" sits inside the collapsed panel "Community updates and announcements" on the member's email settings, and shows only after the member opens that panel. Its options read "Always" / "Never". The stop page's done text says "choose Newsletters from the site organizers in your email settings" but names neither the panel nor "Always".
18. **The send form counts everyone selected.** Its title says "Send an email to 8 members" (Open Social's), and the organizer learns only after sending how many of them were left out.
19. **An empty right-hand column at desktop width** on the stop pages and the help page: it holds only a thin rule.
20. **Open Social upstream, wording:** after a send, Open Social's status message reads "The email(s) will be send in the background. You will be notified upon completion." ("send" for "sent"). Draft: `patches/issues/social-user-send-email-typo.md` (Status: draft, not posted; no patch). Send upstream with our other drafts.

## From the Codex confirm of the greeting fix (8c603842..23014efa): 0 HIGH, 0 MEDIUM, 1 LOW
21. (unverified) An Open Social update that calls social_swiftmail's setDefaultDisabledGreetingKeys() again would put password_reset, register_admin_created, register_no_approval_required and status_activated back on the list, and those mails would lose their only greeting. This matters only once live sites exist; check it on every Open Social upgrade, or decorate social_swiftmail.helper (review: .chief-reviews/newsletter-round1124-23014efa-codex-confirm.md in the p222-p25-backlog worktree).
