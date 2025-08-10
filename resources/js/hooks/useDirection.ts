import { useEffect } from 'react';
export function useDirection(dir: 'ltr'|'rtl') {
  useEffect(() => { document.documentElement.dir = dir; }, [dir]);
}
