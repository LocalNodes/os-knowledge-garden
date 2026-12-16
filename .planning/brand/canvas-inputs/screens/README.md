# Live-site screenshots for the 22.1 approval canvas

Taken 2026-11-05 on the shared fresh3 DDEV site (`https://fresh3.ddev.site`), palette C (the Phase 22 provisional teal, live today). Planning inputs only: nothing on the site was changed to take them (D-01, D-12).

Command (one Chrome at a time, headless, installed Chrome):

```bash
npx playwright screenshot --channel chrome --ignore-https-errors --full-page \
  --load-storage tests/a11y/.auth/steward.json <url> <file>   # steward screens
npx playwright screenshot --channel chrome --ignore-https-errors --full-page <url> <file>   # signed out
```

The steward session is the Phase 22 a11y harness's saved state for the fictional seed account `a11y-steward` (group manager of "A11y Garden", group 2). It was still valid, so the a11y spec wasn't re-run. Viewport: Playwright's default 1280 wide, full page.

| File | URL | Signed in as | Captured (UTC) | Shows |
|------|-----|--------------|----------------|-------|
| `s1-import-landing.png` | https://fresh3.ddev.site/group/2/import | steward | 2026-11-05T09:35:31Z | S1 Import landing: h1, intro, "Upload files" card, group tab bar, main navbar, site footer |
| `s2-upload-files.png` | https://fresh3.ddev.site/group/2/import/files | steward | 2026-11-05T09:35:54Z | S2 Upload files: the whole form |
| `s4-run-report.png` | https://fresh3.ddev.site/group/2/import/runs/15 | steward | 2026-11-05T09:36:00Z | S4 Run report: "Import finished", count summary, results table, "Already here" badge, primary button |
| `group-stream.png` | https://fresh3.ddev.site/group/2/stream | steward | 2026-11-05T09:36:13Z | Group stream: main navbar, group hero, group tab bar with its active tab, amber "Joined" button, post form, AI assistant |
| `login.png` | https://fresh3.ddev.site/user/login | signed out | 2026-11-05T09:36:19Z | Login page: form, focus ring on the first field, primary button, "Sign in with Ethereum" in the navbar |

Not screenshotted (mirrored instead; reasons in `../../CANVAS-BRIEF.md` section 2):
- S3, S5, S6, S7, S8: not built yet (Phase 22 plans 22-24, 22-25, 22-20, 22-21, 22-22 open on 2026-11-05). Mirror the Phase 22 canvas artboards.
- The Nuxt sign-up site (`/`, `/onboarding`, `/success`, `/cancel`): mirrored from the Vue source at `origin/main`; the dev server wasn't started (D-12).
- Options A and B: HTML artboards of these same layouts, because recolouring the live site would regenerate the shared site's stylesheets (D-01, D-04).

Visible in every shot and worth a line on the canvas: the header shows the Open Social logo, the site footer shows the Open Social mark with "#MadeToShare by Open Social", and the AI assistant is titled "LocalNodes Liaison". The site name "Drush Site-Install" (login help text) is the DDEV install's default, not a brand choice.
