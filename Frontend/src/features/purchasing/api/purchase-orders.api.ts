import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';

export interface PurchaseOrderItemDTO {
    product_id: number;
    quantity: number;
    unit_price: number;
    unit_id?: number;
}

export interface PurchaseOrderDTO {
    supplier_id: number;
    expected_date?: string;
    notes?: string;
    items: PurchaseOrderItemDTO[];
}

export interface PurchaseOrder {
    id: number;
    supplier_id: number;
    reference_number: string;
    status: 'draft' | 'pending' | 'approved' | 'rejected' | 'ordered' | 'received' | 'cancelled';
    total_amount: number;
    expected_date?: string;
    notes?: string;
    created_at: string;
    updated_at: string;
    supplier?: {
        id: number;
        name: string;
    };
    items?: any[];
}

export const getPurchaseOrders = async (params?: any): Promise<{ data: PurchaseOrder[], meta: any }> => {
    const response = await api.get(API_ENDPOINTS.PURCHASES.ORDERS.INDEX, { params });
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
};

export const getPurchaseOrder = async (id: number): Promise<PurchaseOrder> => {
    const { data } = await api.get(API_ENDPOINTS.PURCHASES.ORDERS.SHOW(id.toString()));
    return data.data;
};

export const createPurchaseOrder = async (order: PurchaseOrderDTO): Promise<PurchaseOrder> => {
    const { data } = await api.post(API_ENDPOINTS.PURCHASES.ORDERS.CREATE, order);
    return data.data;
};

export const updatePurchaseOrder = async (id: number, order: Partial<PurchaseOrderDTO>): Promise<PurchaseOrder> => {
    const { data } = await api.put(API_ENDPOINTS.PURCHASES.ORDERS.UPDATE(id.toString()), order);
    return data.data;
};

export const deletePurchaseOrder = async (id: number): Promise<void> => {
    await api.delete(API_ENDPOINTS.PURCHASES.ORDERS.DELETE(id.toString()));
};
