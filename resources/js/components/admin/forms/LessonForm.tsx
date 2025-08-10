import * as React from 'react';
import type { LessonType } from '@/types/models';

export interface LessonFormValues {
  course_id: number;
  title: string;
  description: string | null;
  order: number;
  type: LessonType;
  content_url: string | null;
  body: string | null;
}

export default function LessonForm({ initial, onSubmit }: {
  initial?: Partial<LessonFormValues>;
  onSubmit: (v: LessonFormValues) => void;
}) {
  const [v, set] = React.useState<LessonFormValues>({
    course_id: initial?.course_id ?? 0,
    title: initial?.title ?? '',
    description: initial?.description ?? null,
    order: initial?.order ?? 1,
    type: initial?.type ?? 'video',
    content_url: initial?.content_url ?? '',
    body: initial?.body ?? '',
  });

  const isMarkdown = v.type === 'markdown';

  return (
    <form onSubmit={(e)=>{e.preventDefault(); onSubmit({ ...v, content_url: isMarkdown? null : v.content_url || null, body: isMarkdown ? v.body || '' : null });}} className="space-y-3">
      <input className="w-full border rounded p-2" placeholder="Title" value={v.title} onChange={(e)=>set({ ...v, title: e.target.value })}/>
      <textarea className="w-full border rounded p-2" placeholder="Description" value={v.description ?? ''} onChange={(e)=>set({ ...v, description: e.target.value })}/>
      <input className="w-full border rounded p-2" type="number" placeholder="Order" value={v.order} onChange={(e)=>set({ ...v, order: Number(e.target.value) })}/>
      <div className="flex gap-2">
        {(['video','pdf','markdown'] as const).map(t => (
          <button key={t} type="button" className={`px-3 py-1 border rounded ${v.type===t?'bg-muted':''}`} onClick={()=>set({ ...v, type: t })}>{t}</button>
        ))}
      </div>
      {!isMarkdown && (
        <input className="w-full border rounded p-2" placeholder="Content URL" value={v.content_url ?? ''} onChange={(e)=>set({ ...v, content_url: e.target.value })}/>
      )}
      {isMarkdown && (
        <textarea className="w-full border rounded p-2 min-h-40" placeholder="Markdown body" value={v.body ?? ''} onChange={(e)=>set({ ...v, body: e.target.value })}/>
      )}
      <button className="px-3 py-1 border rounded bg-primary text-primary-foreground">Save</button>
    </form>
  );
}
