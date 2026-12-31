import type { Metadata, Viewport } from 'next'
import localFont from 'next/font/local'
import Link from 'next/link'
import type { ReactNode } from 'react'
import { communityName } from '@/lib/community'
import '../../../html/modules/custom/localnodes_platform/css/ln-tokens.css'
import './app.css'

const montserrat = localFont({
  src: '../node_modules/@fontsource-variable/montserrat/files/montserrat-latin-wght-normal.woff2',
  variable: '--font-montserrat',
  weight: '100 900',
})

// Each page draws its own <title>. One here as well would come first and win.
export const metadata: Metadata = { robots: { index: false } }
export const viewport: Viewport = { themeColor: '#042f2e' }

// Every page is one person's own view of the site.
export const dynamic = 'force-dynamic'

export default function Layout({ children }: { children: ReactNode }) {
  return (
    <html lang="en" className={montserrat.variable}>
      <body>
        <header className="top">
          <Link href="/">{communityName()}</Link>
          <nav aria-label="Main">
            <Link href="/find">Find</Link>
            <Link href="/new">New</Link>
            <Link href="/you">You</Link>
          </nav>
        </header>
        {children}
      </body>
    </html>
  )
}
