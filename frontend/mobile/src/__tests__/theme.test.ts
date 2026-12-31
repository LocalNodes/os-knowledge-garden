import tokens from '../../../../html/modules/custom/localnodes_platform/tokens/localnodes.tokens.json';

import { color, radius, size, space } from '@/ui/theme';

function resolve(value: unknown): unknown {
  const reference = typeof value === 'string' ? /^\{(.+)\}$/.exec(value) : null;
  if (!reference) return value;
  const leaf = reference[1].split('.').reduce<any>((node, key) => node[key], tokens);
  return resolve(leaf.$value);
}

test.each(Object.entries(color))('%s matches the token source', (name, value) => {
  expect(value).toBe(resolve(`{semantic.${name}}`));
});

test.each([
  ['space', space],
  ['radius', radius],
  ['size', size],
])('%s matches the token source', (group, values) => {
  for (const [name, value] of Object.entries(values)) {
    expect(`${value}px`).toBe(resolve(`{primitive.${group}.${name}}`));
  }
});
