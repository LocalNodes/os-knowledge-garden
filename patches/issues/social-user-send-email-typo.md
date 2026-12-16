Status: draft, not posted. Nothing is posted upstream without approval; this one goes upstream with our other drafts.

# social_user: "The email(s) will be send in the background" should read "sent"

- Project: Open Social (goalgorilla/open_social), module social_user
- Version seen: Open Social 13.1.0
- Component: `modules/social_features/social_user/src/Plugin/Action/SocialSendEmail.php`, `executeMultiple()` (line 234)
- Category: bug, user interface text
- Our workaround: none. No patch file and nothing in composer.json; the line shows on our people list's Send email as Open Social wrote it.

## Problem

After an organizer sends an email from the people list (`/admin/people`, action Send email), the status message reads:

> The email(s) will be send in the background. You will be notified upon completion.

"will be send" should be "will be sent". The same mistake is in two strings listed in the profile's `translations.php` (lines 156 and 157: "Your email will be send to 1 selected enrollee" / "... member"); no code in 13.1.0 uses those two, as far as a search of the profile shows.

## Steps to reproduce

1. Install Open Social 13.1.
2. Sign in as a site manager and open `/admin/people`.
3. Tick one or more rows, choose Send email under Action, then Apply to selected items.
4. Write a subject and a message and choose Send email.
5. Read the status message on the people list.

## Proposed resolution

```php
$this->messenger()->addMessage($this->t('The email(s) will be sent in the background. You will be notified upon completion.'));
```

and the same "send" → "sent" in the two `translations.php` strings. The source string changes, so existing translations of it need translating again.
