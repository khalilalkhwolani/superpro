import { useMutation, useQueryClient, useQuery } from '@tanstack/react-query';
import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';
import { toast } from 'sonner';

export const usePurchaseInvoices = (params?: any) => {
    return useQuery({
        queryKey: ['purchase-invoices', params],
        queryFn: async () => {
            const response = await api.get(API_ENDPOINTS.PURCHASES.INVOICES.INDEX, { params });
            const responseData = response.data;

            if (Array.isArray(responseData)) {
                return { data: responseData, meta: {} };
            }

            // Backend uses 'items' for paginated data
            if (responseData?.items && Array.isArray(responseData.items)) {
                return { data: responseData.items, meta: responseData.pagination || {} };
            }

            if (responseData?.data && Array.isArray(responseData.data)) {
                return { data: responseData.data, meta: responseData.meta || {} };
            }

            return { data: [], meta: {} };
        },
    });
};

export const useCreatePurchaseInvoice = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: async (data: any) => {
            const response = await api.post(API_ENDPOINTS.PURCHASES.INVOICES.CREATE, data);
            return response.data;
        },
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['purchase-invoices'] });
            toast.success('تم إنشاء فاتورة المشتريات بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'حدث خطأ أثناء إنشاء الفاتورة');
        }
    });
};
