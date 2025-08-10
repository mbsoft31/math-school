import * as React from 'react';

export default function HintCallout({ hint }: { hint?: string | null }) {
  if (!hint) return null;
  return <div className="border rounded-lg p-2 text-sm bg-muted/30">{hint}</div>;
}
