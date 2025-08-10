import { useQueryClient } from '@tanstack/react-query';
import * as api from '@/api/generated';

export function useApi() {
  const qc = useQueryClient();
  return { api, qc };
}
