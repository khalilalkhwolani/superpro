import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';

export interface SupplierDTO {
    name: string;
    contact_person?: string;
    email?: string;
    phone?: string;
    address?: string;
    tax_number?: string;
    payment_terms?: string;
    is_active?: boolean;
}

export interface Supplier extends SupplierDTO {
    id: number;
    created_at: string;
    updated_at: string;
}

export const getSuppliers = async (params?: any): Promise<{ data: Supplier[], meta: any }> => {
    const response = await api.get(API_ENDPOINTS.PURCHASES.SUPPLIERS.INDEX, { params });
    // Handle both wrapped and unwrapped responses
    const responseData = response.data;

    // If response is already an array, wrap it
    if (Array.isArray(responseData)) {
        return { data: responseData, meta: {} };
    }

    // Backend uses 'items' for paginated data (ApiResponse::paginated)
    if (responseData?.items && Array.isArray(responseData.items)) {
        return { data: responseData.items, meta: responseData.pagination || {} };
    }

    // Fallback: If it has data property containing array
    if (responseData?.data && Array.isArray(responseData.data)) {
        return { data: responseData.data, meta: responseData.meta || {} };
    }

    // Last fallback
    return { data: [], meta: {} };
};

export const getSupplier = async (id: number): Promise<Supplier> => {
    const { data } = await api.get(API_ENDPOINTS.PURCHASES.SUPPLIERS.SHOW(id.toString()));
    return data.data;
};

export const createSupplier = async (supplier: SupplierDTO): Promise<Supplier> => {
    const { data } = await api.post(API_ENDPOINTS.PURCHASES.SUPPLIERS.CREATE, supplier);
    return data.data;
};

export const updateSupplier = async (id: number, supplier: SupplierDTO): Promise<Supplier> => {
    const { data } = await api.put(API_ENDPOINTS.PURCHASES.SUPPLIERS.UPDATE(id.toString()), supplier);
    return data.data;
};

export const deleteSupplier = async (id: number): Promise<void> => {
    await api.delete(API_ENDPOINTS.PURCHASES.SUPPLIERS.DELETE(id.toString()));
};
