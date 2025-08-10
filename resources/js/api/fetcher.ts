export type FetcherConfig = {
  url: string;
  method: string;
  headers?: Record<string, string>;
  params?: {
    query?: Record<string, any>;
  };
  data?: any; // body
  signal?: AbortSignal;
};

/**
 * Orval mutator: centralized fetch with baseUrl + auth header.
 */
export async function fetcher<T>(config: FetcherConfig): Promise<T> {
  const baseUrl = (window as any).__API_BASE__ ?? '/api'; // override if needed
  const token = localStorage.getItem('token');            // or Inertia page props

  // Build query string if provided
  const qs = config.params?.query
    ? `?${new URLSearchParams(
        Object.entries(config.params.query).reduce<Record<string, string>>((acc, [k, v]) => {
          if (v === undefined || v === null) return acc;
          acc[k] = typeof v === 'string' ? v : JSON.stringify(v);
          return acc;
        }, {})
      ).toString()}`
    : '';

  const res = await fetch(`${baseUrl}${config.url}${qs}`, {
    method: config.method,
    headers: {
      'Content-Type': 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...(config.headers ?? {}),
    },
    body: config.data ? JSON.stringify(config.data) : undefined,
    signal: config.signal,
    credentials: 'same-origin',
  });

  if (!res.ok) {
    const text = await res.text().catch(() => '');
    throw new Error(`API ${res.status} ${res.statusText}: ${text}`);
  }

  if (res.status === 204) return undefined as unknown as T;
  return (await res.json()) as T;
}
