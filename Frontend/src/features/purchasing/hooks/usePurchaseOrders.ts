import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import {
    getPurchaseOrders,
    getPurchaseOrder,
    createPurchaseOrder,
    updatePurchaseOrder,
    deletePurchaseOrder,
    type PurchaseOrderDTO
} from '../api/purchase-orders.api';
import { toast } from 'sonner';

export const usePurchaseOrders = (params?: any) => {
    return useQuery({
        queryKey: ['purchase-orders', params],
        queryFn: () => getPurchaseOrders(params),
    });
};

export const usePurchaseOrder = (id: number | null) => {
    return useQuery({
        queryKey: ['purchase-order', id],
        queryFn: () => getPurchaseOrder(id!),
        enabled: !!id,
    });
};

export const useCreatePurchaseOrder = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: createPurchaseOrder,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['purchase-orders'] });
            toast.success('تم إنشاء أمر الشراء بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في إنشاء أمر الشراء');
        },
    });
};

export const useUpdatePurchaseOrder = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: ({ id, data }: { id: number; data: Partial<PurchaseOrderDTO> }) => updatePurchaseOrder(id, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['purchase-orders'] });
            queryClient.invalidateQueries({ queryKey: ['purchase-order'] });
            toast.success('تم تحديث أمر الشراء بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في تحديث أمر الشراء');
        },
    });
};

export const useDeletePurchaseOrder = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: deletePurchaseOrder,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['purchase-orders'] });
            toast.success('تم حذف أمر الشراء بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في حذف أمر الشراء');
        },
    });
};
