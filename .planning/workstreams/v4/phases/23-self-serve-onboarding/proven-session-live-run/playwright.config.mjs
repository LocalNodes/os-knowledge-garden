export default {
  testDir: '.',
  testMatch: '*.live.mjs',
  workers: 1,
  timeout: 120000,
  reporter: [['list']],
  outputDir: './out',
  use: { baseURL: 'http://fresh3-p23.ddev.site:30000', headless: true, trace: 'on', screenshot: 'on' },
};
