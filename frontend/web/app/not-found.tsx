import Link from 'next/link'
import { Screen } from '@/ui/screen'

export default function NotFound() {
  return (
    <Screen
      stage={
        <>
          <title>Not found</title>
          <h1>We can&apos;t find this</h1>
        </>
      }
    >
      <p>It may have been moved or deleted, or it may be only for a group&apos;s members.</p>
      <p>
        <Link href="/">Go to your events and groups</Link>
      </p>
    </Screen>
  )
}
