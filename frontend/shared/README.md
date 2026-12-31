# Shared code for the website and the phone app

Plain TypeScript, with no runtime dependencies and nothing from React, the browser or Node, so
`frontend/web` (Next.js) and `frontend/mobile` (Expo) can both import it by relative path. Each app keeps
its own lockfile; there is no workspace.

- `types.ts`: what a person, a group and an event look like to the apps
- `api.ts`: `CommunityApi`, everything the apps ask a site
- `client.ts`: the real implementation, given a `fetch` that adds the cookie or the token
- `made-up.ts`: a made-up community, for tests and for working without a site
- `rules.ts`: decisions both apps must make the same way
- `seats.ts`: who sits where in the ring of people around an event or a group
- `errors.ts`: `ApiError`, the only error the client throws
