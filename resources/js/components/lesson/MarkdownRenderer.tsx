import * as React from 'react';

export default function MarkdownRenderer({ html }: { html: string }) {
  // Expect sanitized HTML
  return <div className="prose prose-neutral dark:prose-invert max-w-none" dangerouslySetInnerHTML={{ __html: html }} />;
}
