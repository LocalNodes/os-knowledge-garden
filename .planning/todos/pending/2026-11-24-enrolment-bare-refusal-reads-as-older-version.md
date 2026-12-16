---
created: 2026-11-24
area: gas_sponsor client, localnodes_web3 site enrolment
source: phase 45 slice part 3 fix round (residual of Gemini LOW 1)
---
# A bare refusal with no body reads as "older fee service" during enrolment

**What happens.** gas_sponsor's `SelfHostedRelayer::failure()` turns a 400, 403, 404 or 413 into one `SponsorRefusedException`. The exception carries only the reason, or the error code, or an empty string, and its code is always 0. So when a refusal has no body, the site's `SiteEnrolment::ask()` cannot tell a bare 404 (an older fee service with no /site route) from a bare 400, 403 or 413. All of them read as "older version", and cron stops retrying.

**Impact.** The real fee service always answers in JSON, so this case comes only from something in between, such as a proxy. The site would then stop retrying enrolment until the operator acts.

**Fix.** Make gas_sponsor carry the HTTP status, either as a status on the exception or as a separate not-found exception. Then the site treats only a bare 404 as "older version". This needs a gas_sponsor change, which is out of scope for the slice fix round.
