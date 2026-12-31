/** Plain text from the site, a blank line between paragraphs. */
export function Prose({ text }: { text: string }) {
  if (!text) return null
  return (
    <div className="prose">
      {text.split('\n\n').map((paragraph, index) => (
        <p key={index}>{paragraph}</p>
      ))}
    </div>
  )
}
