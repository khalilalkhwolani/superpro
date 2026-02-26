import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import {
    getSuppliers,
    getSupplier,
    createSupplier,
    updateSupplier,
    deleteSupplier,
    type SupplierDTO
} from '../api/suppliers.api';
import { toast } from 'sonner';

export const useSuppliers = (params?: any) => {
    return useQuery({
        queryKey: ['suppliers', params],
        queryFn: () => getSuppliers(params),
    });
};

export const useSupplier = (id: number | null) => {
    return useQuery({
        queryKey: ['supplier', id],
        queryFn: () => getSupplier(id!),
        enabled: !!id,
    });
};

export const useCreateSupplier = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: createSupplier,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['suppliers'] });
            toast.success('تم إضافة المورد بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في إضافة المورد');
        },
    });
};

export const useUpdateSupplier = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: ({ id, data }: { id: number; data: SupplierDTO }) => updateSupplier(id, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['suppliers'] });
            queryClient.invalidateQueries({ queryKey: ['supplier'] });
            toast.success('تم تحديث المورد بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في تحديث المورد');
        },
    });
};

export const useDeleteSupplier = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: deleteSupplier,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['suppliers'] });
            toast.success('تم حذف المورد بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في حذف المورد');
        },
    });
};
