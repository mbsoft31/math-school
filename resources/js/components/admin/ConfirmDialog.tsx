import * as React from 'react';

export interface ConfirmDialogProps {
  open: boolean;
  title?: string;
  message?: string;
  onConfirm: () => void;
  onCancel: () => void;
}

export default function ConfirmDialog({ open, title='Confirm', message, onConfirm, onCancel }: ConfirmDialogProps) {
  if (!open) return null;
  return (
    <div className="fixed inset-0 grid place-items-center bg-black/40 z-50">
      <div className="bg-background rounded-xl p-4 shadow-lg w-full max-w-md">
        <h3 className="font-semibold">{title}</h3>
        {message && <p className="text-sm opacity-80 mt-1">{message}</p>}
        <div className="mt-3 flex justify-end gap-2">
          <button className="px-3 py-1 border rounded" onClick={onCancel}>Cancel</button>
          <button className="px-3 py-1 border rounded bg-destructive text-destructive-foreground" onClick={onConfirm}>Delete</button>
        </div>
      </div>
    </div>
  );
}
