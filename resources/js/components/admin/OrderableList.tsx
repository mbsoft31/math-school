import * as React from 'react';

export interface OrderableItem { id: number; label: string; order: number }
export interface OrderableListProps {
  items: OrderableItem[];
  onReorder: (next: OrderableItem[]) => void;
}

export default function OrderableList({ items, onReorder }: OrderableListProps) {
  // Placeholder: implement drag/drop later. For now, up/down buttons.
  const move = (id: number, delta: -1 | 1) => {
    const arr = [...items].sort((a,b) => a.order - b.order);
    const idx = arr.findIndex(i => i.id === id);
    const j = idx + delta;
    if (j < 0 || j >= arr.length) return;
    [arr[idx].order, arr[j].order] = [arr[j].order, arr[idx].order];
    onReorder(arr);
  };
  return (
    <ul className="space-y-2">
      {[...items].sort((a,b) => a.order - b.order).map(i => (
        <li key={i.id} className="border rounded p-2 flex justify-between items-center">
          <span className="font-medium">#{i.order} {i.label}</span>
          <div className="flex gap-2">
            <button className="px-2 py-1 border rounded" onClick={() => move(i.id, -1)}>Up</button>
            <button className="px-2 py-1 border rounded" onClick={() => move(i.id, +1)}>Down</button>
          </div>
        </li>
      ))}
    </ul>
  );
}
