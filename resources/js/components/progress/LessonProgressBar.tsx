import * as React from 'react';

export default function LessonProgressBar({ value }: { value: number }) {
  const v = Math.max(0, Math.min(100, value));
  return (
    <div className="h-2 rounded bg-muted overflow-hidden">
      <div className="h-full bg-primary" style={{ width: `${v}%` }} />
    </div>
  );
}
