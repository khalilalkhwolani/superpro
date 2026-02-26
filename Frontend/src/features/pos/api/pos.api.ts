import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';
import type { Product } from '@/shared/types/models.types';

// ============================================
// POS API CALLS
// ============================================

/**
 * Get products for POS
 */
export const getPOSProducts = async (params?: {
  category?: string;
  brand?: string;
  search?: string;
}): Promise<Product[]> => {
  const { data } = await api.get<{ data: Product[] }>(
    API_ENDPOINTS.POS.PRODUCTS,
    { params }
  );
  return data.data || data;
};

/**
 * Search products by barcode or name
 */
export const searchPOSProducts = async (query: string): Promise<Product[]> => {
  const { data } = await api.get<{ data: Product[] }>(
    API_ENDPOINTS.POS.SEARCH_PRODUCTS,
    { params: { q: query } }
  );
  return data.data || data;
};

/**
 * Create sale
 */
export interface CreateSaleDTO {
  customer_id?: string | number;
  items: {
    product_id: string | number;
    quantity: number;
    price: number;
    discount?: number;
    tax?: number;
  }[];
  payment_method: 'cash' | 'card' | 'credit';
  discount?: number;
  notes?: string;
}

export const createSale = async (saleData: CreateSaleDTO) => {
  const { data } = await api.post(API_ENDPOINTS.POS.CREATE_SALE, saleData);
  return data;
};

/**
 * Print receipt
 */
export const printReceipt = async (saleId: string) => {
  const { data } = await api.get(API_ENDPOINTS.POS.PRINT_RECEIPT(saleId));
  return data;
};
