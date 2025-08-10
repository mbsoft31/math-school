import * as React from 'react';

export interface Column<T> {
  id: string;
  header: string | React.ReactNode;
  cell: (row: T) => React.ReactNode;
  width?: string | number;
}

export interface DataTableProps<T> {
  rows: T[];
  columns: Column<T>[];
  isLoading?: boolean;
  empty?: React.ReactNode;
}

export default function DataTable<T>({ rows, columns, isLoading, empty }: DataTableProps<T>) {
  if (isLoading) return <div className="p-6 opacity-60">Loading…</div>;
  if (!rows.length) return <div className="p-6 opacity-60">{empty ?? 'No data'}</div>;

  return (
    <div className="overflow-x-auto">
      <table className="w-full text-sm">
        <thead>
          <tr className="border-b">
            {columns.map((c) => (
              <th key={c.id} style={{ width: c.width }} className="text-left p-2">{c.header}</th>
            ))}
          </tr>
        </thead>
        <tbody>
          {rows.map((r, idx) => (
            <tr key={idx} className="border-b last:border-0">
              {columns.map((c) => (
                <td key={c.id} className="p-2 align-top">{c.cell(r)}</td>
              ))}
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
