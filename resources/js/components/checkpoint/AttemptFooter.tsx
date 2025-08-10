import * as React from 'react';
import type { AttemptStatus } from '@/types/models';

export interface AttemptFooterProps {
  required: boolean;
  status: AttemptStatus | 'started';
  onSubmit: () => void;
  onSkip?: () => void;
  onClose?: () => void;
}

export default function AttemptFooter({ required, status, onSubmit, onSkip, onClose }: AttemptFooterProps) {
  const canSkip = !required && status !== 'completed';
  return (
    <div className="mt-4 flex items-center justify-end gap-2">
      {canSkip && <button className="px-3 py-1 border rounded" onClick={onSkip}>Skip</button>}
      <button className="px-3 py-1 border rounded bg-primary text-primary-foreground" onClick={onSubmit}>
        Submit
      </button>
      <button className="px-3 py-1 border rounded" onClick={onClose}>Close</button>
    </div>
  );
}
