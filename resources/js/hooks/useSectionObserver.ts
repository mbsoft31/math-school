export function useSectionObserver(cb: (order: number)=>void) {
  return { onEnter: cb };
}
