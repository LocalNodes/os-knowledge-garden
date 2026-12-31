/**
 * The semantic values from the one token source,
 * html/modules/custom/localnodes_platform/tokens/localnodes.tokens.json.
 * `theme.test.ts` fails when a value here differs from it.
 */
export const color = {
  primary: '#0f766e',
  'primary-strong': '#134e4a',
  link: '#115e59',
  text: '#27272a',
  'text-strong': '#18181b',
  'text-muted': '#555b57',
  'border-control': '#828784',
  divider: '#e2e5e3',
  surface: '#ffffff',
  canvas: '#f4f5f4',
  tint: '#f0fdfa',
  'tint-line': '#c5ece5',
  danger: '#b42318',
  'danger-bg': '#fef3f2',
  success: '#1e6b2e',
  'success-bg': '#ecfdf3',
  'on-primary': '#ffffff',
} as const;

export const space = { xs: 4, sm: 8, md: 16, lg: 24, xl: 32, '2xl': 48 } as const;
export const radius = { control: 6, card: 8, pill: 999 } as const;
export const size = { body: 16, label: 14, heading: 20, display: 28 } as const;

/** Each weight is its own font file, so `fontWeight` is never set beside it. */
export const font = {
  regular: 'Montserrat_400Regular',
  strong: 'Montserrat_600SemiBold',
} as const;

/** Apple asks for 44 points and Android for 48. */
export const touchTarget = 48;
