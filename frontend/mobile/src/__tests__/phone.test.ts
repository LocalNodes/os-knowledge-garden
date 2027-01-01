import { fetch } from 'expo/fetch';

import { send } from '@/phone';

jest.mock('expo/fetch', () => ({ fetch: jest.fn() }));

const init = { method: 'GET', headers: {} };

test('gives up on a site that never finishes its answer, and stops asking', async () => {
  jest.useFakeTimers();
  let signal: AbortSignal | undefined;
  jest.mocked(fetch).mockImplementation(async (_, options) => {
    signal = options?.signal ?? undefined;
    return { ok: true, status: 200, text: () => new Promise(() => {}) } as never;
  });
  const fails = expect(send('https://garden.example', init)).rejects.toThrow('No answer in time');
  await jest.advanceTimersByTimeAsync(30_000);
  await fails;
  expect(signal?.aborted).toBe(true);
  jest.useRealTimers();
});

test('hands on a whole answer, also one without JSON', async () => {
  jest.mocked(fetch).mockResolvedValueOnce({ ok: true, status: 200, text: async () => '{"a":1}' } as never);
  expect(await (await send('https://garden.example', init)).json()).toEqual({ a: 1 });
  jest.mocked(fetch).mockResolvedValueOnce({ ok: false, status: 502, text: async () => '<html>' } as never);
  const broken = await send('https://garden.example', init);
  expect(broken.status).toBe(502);
  await expect(broken.json()).rejects.toThrow();
});
