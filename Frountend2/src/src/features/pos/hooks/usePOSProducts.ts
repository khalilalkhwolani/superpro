import { useQuery } from '@tanstack/react-query';
import { queryKeys } from '@/shared/lib/query/queryKeys';
import { getPOSProducts } from '../api/pos.api';

// ============================================
// POS PRODUCTS HOOK
// ============================================

interface UsePOSProductsOptions {
  category?: string;
  brand?: string;
  search?: string;
}

export const usePOSProducts = (filters?: UsePOSProductsOptions) => {
  return useQuery({
    queryKey: ['pos', 'products', filters],
    queryFn: () => getPOSProducts(filters),
    staleTime: 2 * 60 * 1000, // 2 minutes (shorter for POS - real-time stock)
    gcTime: 5 * 60 * 1000, // 5 minutes
  });
};
