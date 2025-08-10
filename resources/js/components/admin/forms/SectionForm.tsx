import * as React from 'react';

export interface SectionFormValues {
  lesson_id: number;
  title: string;
  order: number;
  body: string;
}

export default function SectionForm({ initial, onSubmit }: {
  initial?: Partial<SectionFormValues>;
  onSubmit: (v: SectionFormValues) => void;
}) {
  const [v, set] = React.useState<SectionFormValues>({
    lesson_id: initial?.lesson_id ?? 0,
    title: initial?.title ?? '',
    order: initial?.order ?? 1,
    body: initial?.body ?? '',
  });

  return (
    <form onSubmit={(e)=>{e.preventDefault(); onSubmit(v);}} className="space-y-3">
      <input className="w-full border rounded p-2" placeholder="Title" value={v.title} onChange={(e)=>set({ ...v, title: e.target.value })}/>
      <input className="w-full border rounded p-2" type="number" placeholder="Order" value={v.order} onChange={(e)=>set({ ...v, order: Number(e.target.value) })}/>
      <textarea className="w-full border rounded p-2 min-h-40" placeholder="Markdown/HTML" value={v.body} onChange={(e)=>set({ ...v, body: e.target.value })}/>
      <button className="px-3 py-1 border rounded bg-primary text-primary-foreground">Save</button>
    </form>
  );
}
