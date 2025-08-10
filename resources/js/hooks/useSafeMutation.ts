import { useMutation, UseMutationOptions } from '@tanstack/react-query';

export function useSafeMutation<TData, TVars>(fn: (vars: TVars)=>Promise<TData>, opts?: UseMutationOptions<TData, Error, TVars>) {
  return useMutation<TData, Error, TVars>({
    mutationFn: fn,
    onError: (e) => { console.error(e); alert(e.message); },
    ...opts,
  });
}
