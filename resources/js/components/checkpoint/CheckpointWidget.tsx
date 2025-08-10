import * as React from 'react';
import type { Checkpoint } from '@/types/models';

export interface CheckpointWidgetProps {
  checkpoint: Checkpoint;
  status: 'idle' | 'started' | 'completed';
  onStart: () => void;
}

export default function CheckpointWidget({ checkpoint, status, onStart }: CheckpointWidgetProps) {
  return (
    <div className="my-4 rounded-lg border p-3 flex items-center justify-between">
      <div>
        <div className="text-sm font-medium">Checkpoint</div>
        {checkpoint.hint && <div className="text-xs opacity-70">{checkpoint.hint}</div>}
      </div>
      <button className="px-3 py-1 rounded border" onClick={onStart} disabled={status === 'completed'}>
        {status === 'completed' ? 'Completed' : 'Start'}
      </button>
    </div>
  );
}
