// The cut walk: a signed-in, read-only click-through of a group's fund and
// vote pages as three people (tests/walk/README.md).
//
//   Local (tests/walk/local.sh sets everything):  WALK_MODE=local
//   Live (the laptop lead, against a deployed site): WALK_MODE=live
//
// No trace, no video and no failure screenshots: in live mode a sign-in form
// holds a password, and the walk takes its own screenshots of the pages only.
// One worker, headless, list reporter (the HTML report would keep step
// details).
import { defineConfig } from '@playwright/test';

const channel = process.env.LN_BROWSER_CHANNEL ?? 'chrome';

// The acting leg (jobs.spec.ts) reports, removes, closes, blocks and edits, so
// it is selected only when tests/walk/local.sh sets WALK_ACTING=1 for a local
// run, and it refuses any base address but the local walk site's own
// (http://127.0.0.1:<WALK_PORT>). No other setting can select it.
function spec(): string {
  if (process.env.WALK_ACTING === '1') {
    const base = process.env.WALK_BASE_URL ?? '';
    const port = process.env.WALK_PORT ?? '';
    if (process.env.WALK_MODE !== 'local' || !port || base.replace(/\/+$/, '') !== `http://127.0.0.1:${port}`) {
      throw new Error(`The acting leg runs only against the local walk site (http://127.0.0.1:<WALK_PORT>), set by tests/walk/local.sh; got "${base}".`);
    }
    return 'jobs.spec.ts';
  }
  // walk.spec.ts (the five walkers) unless existing.sh names existing.spec.ts.
  return process.env.WALK_SPEC === 'existing.spec.ts' ? 'existing.spec.ts' : 'walk.spec.ts';
}

export default defineConfig({
  testDir: '.',
  testMatch: spec(),
  fullyParallel: false,
  workers: 1,
  retries: 0,
  timeout: 10 * 60_000,
  reporter: [['list']],
  outputDir: '../../test-results/walk-playwright',
  use: {
    channel: channel === 'chromium' ? undefined : channel,
    headless: true,
    ignoreHTTPSErrors: process.env.WALK_MODE !== 'live',
    viewport: { width: 1280, height: 900 },
    trace: 'off',
    video: 'off',
    screenshot: 'off',
  },
});
