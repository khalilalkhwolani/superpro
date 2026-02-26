import { QueryClient } from '@tanstack/react-query';
import type { DefaultOptions } from '@tanstack/react-query';

// ============================================
// DEFAULT QUERY OPTIONS
// ============================================
const queryConfig: DefaultOptions = {
  queries: {
    // Refetch on window focus (useful for real-time data)
    refetchOnWindowFocus: false,
    
    // Retry failed requests
    retry: 1,
    
    // Stale time - how long data is considered fresh
    staleTime: 5 * 60 * 1000, // 5 minutes
    
    // Cache time - how long unused data stays in cache
    gcTime: 10 * 60 * 1000, // 10 minutes (formerly cacheTime in v4)
    
    // Error handling
    throwOnError: false,
  },
  mutations: {
    // Retry failed mutations
    retry: 0,
    
    // Error handling
    throwOnError: false,
  },
};

// ============================================
// CREATE QUERY CLIENT
// ============================================
export const queryClient = new QueryClient({
  defaultOptions: queryConfig,
});

// ============================================
// QUERY INVALIDATION HELPERS
// ============================================
export const invalidateQueries = {
  // Invalidate all queries
  all: () => queryClient.invalidateQueries(),
  
  // Invalidate specific feature queries
  inventory: () => queryClient.invalidateQueries({ queryKey: ['inventory'] }),
  sales: () => queryClient.invalidateQueries({ queryKey: ['sales'] }),
  customers: () => queryClient.invalidateQueries({ queryKey: ['customers'] }),
  purchases: () => queryClient.invalidateQueries({ queryKey: ['purchases'] }),
  accounting: () => queryClient.invalidateQueries({ queryKey: ['accounting'] }),
  reports: () => queryClient.invalidateQueries({ queryKey: ['reports'] }),
  
  // Invalidate dashboard
  dashboard: () => queryClient.invalidateQueries({ queryKey: ['dashboard'] }),
};

// ============================================
// PREFETCH HELPERS
// ============================================
export const prefetchQuery = {
  // Prefetch common data on app load
  appData: async () => {
    // Example: Prefetch categories, brands, etc.
    // await queryClient.prefetchQuery({
    //   queryKey: ['categories'],
    //   queryFn: fetchCategories,
    // });
  },
};
