import Link from 'next/link'

export default function NotFound() {
  return (
    <main>
      <title>Not found</title>
      <h1>We can&apos;t find this</h1>
      <p>It may have been moved or deleted, or it may be only for a group&apos;s members.</p>
      <p>
        <Link href="/">Go to my groups</Link>
      </p>
    </main>
  )
}
