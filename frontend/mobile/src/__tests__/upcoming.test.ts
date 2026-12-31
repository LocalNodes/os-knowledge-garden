import { ApiError, madeUpApi } from '@/api';
import { upcoming } from '@/upcoming';

const api = () => madeUpApi({ now: new Date('2027-03-01T12:00:00Z') });
const ids = async (from: ReturnType<typeof api>) => (await from.myGroups()).map(({ id }) => id);

test('puts the events of every group in order, up to the limit', async () => {
  const from = api();
  const titles = (await upcoming(from, await ids(from), 4)).map(({ title }) => title);
  expect(titles).toEqual(['Garden work day', 'Sharpening evening', 'Stock count', 'Seed swap']);
});

test('leaves out an event that was deleted meanwhile', async () => {
  const from = api();
  const groups = await ids(from);
  const real = from.event;
  let first = true;
  from.event = async (id) => {
    if (first) {
      first = false;
      throw new ApiError('not-found');
    }
    return real(id);
  };
  expect((await upcoming(from, groups, 3)).map(({ title }) => title)).toEqual(['Sharpening evening', 'Stock count']);
});

test('does not hide being offline', async () => {
  const from = api();
  const groups = await ids(from);
  from.event = async () => {
    throw new ApiError('offline');
  };
  await expect(upcoming(from, groups, 3)).rejects.toMatchObject({ kind: 'offline' });
});
