export function usePagination(meta?: { current_page?: number; last_page?: number; per_page?: number; total?: number }) {
  return {
    page: meta?.current_page ?? 1,
    pageCount: meta?.last_page ?? 1,
    perPage: meta?.per_page ?? 15,
    total: meta?.total ?? 0,
  };
}
