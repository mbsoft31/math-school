import * as React from 'react';
import type { TriggerType } from '@/types/models';
import { formatTimecode, parseTimecode } from '@/utils/formatTimecode';

export interface CheckpointFormValues {
  lesson_id: number;
  question_id: number | null;
  trigger_type: TriggerType;
  timecode_seconds: number | null;
  section_order: number | null;
  required: boolean;
  hint: string | null;
}

export default function CheckpointForm({ initial, onSubmit }: {
  initial?: Partial<CheckpointFormValues>;
  onSubmit: (v: CheckpointFormValues) => void;
}) {
  const [v, set] = React.useState<CheckpointFormValues>({
    lesson_id: initial?.lesson_id ?? 0,
    question_id: initial?.question_id ?? null,
    trigger_type: initial?.trigger_type ?? 'time',
    timecode_seconds: initial?.timecode_seconds ?? 0,
    section_order: initial?.section_order ?? null,
    required: initial?.required ?? true,
    hint: initial?.hint ?? '',
  });

  const isTime = v.trigger_type === 'time';

  return (
    <form onSubmit={(e)=>{e.preventDefault(); onSubmit({ ...v, timecode_seconds: isTime ? v.timecode_seconds ?? 0 : null, section_order: isTime ? null : v.section_order });}} className="space-y-3">
      <div className="flex gap-2">
        {(['time','section'] as const).map(t => (
          <button key={t} type="button" className={`px-3 py-1 border rounded ${v.trigger_type===t?'bg-muted':''}`} onClick={()=>set({ ...v, trigger_type: t })}>{t}</button>
        ))}
      </div>
      {isTime ? (
        <input className="w-full border rounded p-2" placeholder="mm:ss" value={formatTimecode(v.timecode_seconds ?? 0)}
               onChange={(e)=>set({ ...v, timecode_seconds: parseTimecode(e.target.value) })}/>
      ) : (
        <input className="w-full border rounded p-2" type="number" placeholder="Section order" value={v.section_order ?? 1}
               onChange={(e)=>set({ ...v, section_order: Number(e.target.value) })}/>
      )}
      <textarea className="w-full border rounded p-2" placeholder="Hint (optional)" value={v.hint ?? ''} onChange={(e)=>set({ ...v, hint: e.target.value })}/>
      <label className="inline-flex items-center gap-2 text-sm">
        <input type="checkbox" checked={v.required} onChange={(e)=>set({ ...v, required: e.target.checked })}/> Required
      </label>
      <button className="px-3 py-1 border rounded bg-primary text-primary-foreground">Save</button>
    </form>
  );
}
