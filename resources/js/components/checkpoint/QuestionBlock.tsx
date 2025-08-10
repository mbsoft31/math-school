import * as React from 'react';

export default function QuestionBlock({ title, body }: { title: string; body?: string }) {
  return (
    <div className="space-y-1 mb-3">
      <h3 className="font-semibold">{title}</h3>
      {body && <p className="text-sm opacity-80 whitespace-pre-wrap">{body}</p>}
    </div>
  );
}
