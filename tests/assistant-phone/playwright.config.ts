// The assistant button on a phone (tests/assistant-phone/assistant-phone.spec.ts).
// Run by tests/assistant-phone/run.sh against a walk site; one worker, headless,
// no trace or video (the sign-in links are one-time links).
import { defineConfig } from '@playwright/test';

const channel = process.env.LN_BROWSER_CHANNEL ?? 'chrome';

export default defineConfig({
  testDir: '.',
  testMatch: 'assistant-phone.spec.ts',
  fullyParallel: false,
  workers: 1,
  retries: 0,
  timeout: 60_000,
  reporter: [['list']],
  outputDir: '../../test-results/assistant-phone-playwright',
  use: {
    channel: channel === 'chromium' ? undefined : channel,
    headless: true,
    trace: 'off',
    video: 'off',
    screenshot: 'off',
  },
});
