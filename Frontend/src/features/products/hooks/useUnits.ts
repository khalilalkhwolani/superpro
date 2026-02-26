import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { getUnits, createUnit, updateUnit, deleteUnit, type UnitDTO } from '../api/units.api';
import { toast } from 'sonner';

export const useUnits = () => {
    return useQuery({
        queryKey: ['units'],
        queryFn: getUnits,
    });
};

export const useCreateUnit = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: createUnit,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['units'] });
            toast.success('تم إضافة الوحدة بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في إضافة الوحدة');
        },
    });
};

export const useUpdateUnit = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: ({ id, data }: { id: number; data: UnitDTO }) => updateUnit(id, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['units'] });
            toast.success('تم تحديث الوحدة بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في تحديث الوحدة');
        },
    });
};

export const useDeleteUnit = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: deleteUnit,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['units'] });
            toast.success('تم حذف الوحدة بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في حذف الوحدة');
        },
    });
};
