import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';
import type { Product } from '@/shared/types/models.types';

export interface ProductDTO {
    sku: string;
    name: string;
    name_ar?: string;
    category_id: number;
    barcode?: string;
    description?: string;
    unit: string;
    cost_price: number;
    selling_price: number;
    tax_rate?: number;
    stock?: number;
    min_stock?: number;
    max_stock?: number;
    image?: string;
    is_active?: boolean;
    is_taxable?: boolean;
    is_trackable?: boolean;
}

export interface ProductFilters {
    search?: string;
    category_id?: number;
    is_active?: boolean;
    page?: number;
    per_page?: number;
}

export interface ProductsResponse {
    data: Product[];
    current_page: number;
    last_page: number;
    total: number;
    per_page: number;
}

export const getProducts = async (filters?: ProductFilters): Promise<ProductsResponse> => {
    const response = await api.get<ProductsResponse>(API_ENDPOINTS.INVENTORY.PRODUCTS.INDEX, { params: filters });
    const responseData = response.data as any;

    if (Array.isArray(responseData)) {
        return { data: responseData, current_page: 1, last_page: 1, total: responseData.length, per_page: responseData.length };
    }

    // Backend uses 'items' for paginated data
    if (responseData?.items && Array.isArray(responseData.items)) {
        return {
            data: responseData.items,
            current_page: responseData.pagination?.current_page || 1,
            last_page: responseData.pagination?.last_page || 1,
            total: responseData.pagination?.total || responseData.items.length,
            per_page: responseData.pagination?.per_page || 10
        };
    }

    if (responseData?.data && Array.isArray(responseData.data)) {
        return responseData;
    }

    return { data: [], current_page: 1, last_page: 1, total: 0, per_page: 10 };
};

export const getProduct = async (id: number): Promise<Product> => {
    const { data } = await api.get<Product>(API_ENDPOINTS.INVENTORY.PRODUCTS.SHOW(id.toString()));
    return data;
};

export const createProduct = async (product: ProductDTO): Promise<Product> => {
    const { data } = await api.post<Product>(API_ENDPOINTS.INVENTORY.PRODUCTS.CREATE, product);
    return data;
};

export const updateProduct = async (id: number, product: Partial<ProductDTO>): Promise<Product> => {
    const { data } = await api.put<Product>(API_ENDPOINTS.INVENTORY.PRODUCTS.UPDATE(id.toString()), product);
    return data;
};

export const deleteProduct = async (id: number): Promise<void> => {
    await api.delete(API_ENDPOINTS.INVENTORY.PRODUCTS.DELETE(id.toString()));
};
