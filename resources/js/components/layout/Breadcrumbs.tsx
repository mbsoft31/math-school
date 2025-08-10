import * as React from 'react';

export type Crumb = { label: string; href?: string };
export interface BreadcrumbsProps { items: Crumb[] }

export default function Breadcrumbs({ items }: BreadcrumbsProps) {
  return (
    <nav className="text-sm p-2">
      <ol className="flex flex-wrap gap-1 opacity-80">
        {items.map((c, i) => (
          <li key={i} className="flex items-center">
            {c.href ? <a href={c.href} className="hover:underline">{c.label}</a> : <span>{c.label}</span>}
            {i < items.length - 1 && <span className="mx-2">/</span>}
          </li>
        ))}
      </ol>
    </nav>
  );
}
