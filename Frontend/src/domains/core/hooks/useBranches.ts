// Frontend/src/domains/core/hooks/useBranches.ts
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { branchesApi } from '../api/branchesApi';
import type { CreateBranchDto } from '../types/core.types';

export const useBranches = () => {
    const queryClient = useQueryClient();

    // Get all branches (with caching from react-query)
    const { data: branches, isLoading, error, refetch } = useQuery({
        queryKey: ['branches'],
        queryFn: branchesApi.getAll,
        staleTime: 5 * 60 * 1000, // 5 minutes
        gcTime: 10 * 60 * 1000, // 10 minutes (previously cacheTime)
    });

    // Create branch
    const createMutation = useMutation({
        mutationFn: (data: CreateBranchDto) => branchesApi.create(data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['branches'] });
        },
    });

    // Update branch
    const updateMutation = useMutation({
        mutationFn: ({ id, data }: { id: number; data: CreateBranchDto }) =>
            branchesApi.update(id, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['branches'] });
        },
    });

    // Delete branch
    const deleteMutation = useMutation({
        mutationFn: (id: number) => branchesApi.delete(id),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['branches'] });
        },
    });

    return {
        branches: branches || [],
        isLoading,
        error,
        refetch,
        createBranch: createMutation.mutate,
        isCreating: createMutation.isPending,
        updateBranch: updateMutation.mutate,
        isUpdating: updateMutation.isPending,
        deleteBranch: deleteMutation.mutate,
        isDeleting: deleteMutation.isPending,
    };
};
