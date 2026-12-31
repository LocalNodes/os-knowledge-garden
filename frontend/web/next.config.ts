import path from 'node:path'
import type { NextConfig } from 'next'

// The shared code and the design tokens live outside this folder.
const repo = path.join(import.meta.dirname, '..', '..')

const config: NextConfig = {
  // The community site answers every other path on the same domain.
  basePath: '/app',
  turbopack: { root: repo },
  poweredByHeader: false,
  headers: async () => [
    {
      source: '/:path*',
      headers: [
        { key: 'X-Content-Type-Options', value: 'nosniff' },
        { key: 'X-Frame-Options', value: 'DENY' },
        { key: 'Referrer-Policy', value: 'same-origin' },
      ],
    },
  ],
}

export default config
