import { useMutation, useQueryClient } from '@tanstack/react-query';
import { createSale, type CreateSaleDTO } from '../api/pos.api';
import { toast } from 'sonner';
import { queryKeys } from '@/shared/lib/query/queryKeys';

// ============================================
// CREATE SALE HOOK
// ============================================

export const useCreateSale = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (saleData: CreateSaleDTO) => createSale(saleData),
    onSuccess: (data) => {
      // Invalidate relevant queries
      queryClient.invalidateQueries({ queryKey: queryKeys.sales.lists() });
      queryClient.invalidateQueries({ queryKey: queryKeys.dashboard.all });
      queryClient.invalidateQueries({ queryKey: ['pos', 'products'] }); // Refresh stock

      toast.success('تم إتمام عملية البيع بنجاح');
      
      return data;
    },
    onError: (error: any) => {
      const message = error.response?.data?.message || 'حدث خطأ أثناء إتمام عملية البيع';
      toast.error(message);
    },
  });
};
