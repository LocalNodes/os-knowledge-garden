# The website

Next.js screens over a LocalNodes community site: sign in, a first page with your next events and what's new, finding
groups, events and topics, joining and leaving, signing up for events, comments, and adding posts, topics, events and
groups. A group's votes and their results show here too, on a site that has `localnodes_app_votes` enabled, and
the payments from its fund on one that has `localnodes_app_payments`. Voting, approving and sending themselves, organizer
tools and everything else stay on the Drupal pages, and these screens link to them.

The server asks the site's `localnodes_app` endpoints as the visitor, with the visitor's own Drupal session cookie.
It keeps no copy of anything. Pages arrive as finished HTML, and every form works before the page's script loads.

## Try it

With made-up data and no site:

    npm ci
    MADE_UP=1 npm run dev        # http://localhost:3000/app

With a local Drupal site that has `localnodes_app` enabled, in two terminals:

    SITE_URL=http://localhost:4000 SITE_NAME="Maple Street" npm run dev
    SITE=http://localhost:8080 npm run proxy        # then open http://localhost:4000/app

| Setting | Meaning |
|---|---|
| `SITE_URL` | the community site's address as visitors know it. Drupal names its session cookie after it, so an internal address won't do. |
| `SITE_NAME` | the community's name. Defaults to the host name. |
| `MADE_UP=1` | made-up data. Everyone is signed in and shares it. Never on a real site. |

## On a real site

The site's web server has to send `/app` here, with the path left as it is, and every other path to Drupal, on one
domain. Then a session started on Drupal's sign-in page works here too.

`Dockerfile` builds the image from the repository's root. It listens on port 3000 and reads `SITE_URL` and `SITE_NAME`
when it starts.

`npm test`, `npm run typecheck` and `npm run build` run in `.github/workflows/web-app.yml`.
