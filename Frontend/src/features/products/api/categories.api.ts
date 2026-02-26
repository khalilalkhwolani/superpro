import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';

export interface CategoryDTO {
    id?: number;
    name: string;
    parent_id?: number | null;
    description?: string;
    image_url?: string;
    is_active?: boolean;
}

export interface Category {
    id: number;
    name: string;
    nameEn: string;
    parentId: number | null;
    parentName: string | null;
    productsCount: number;
    isActive: boolean;
    icon: string;
    color: string;
    description?: string;
}

export const getCategories = async (): Promise<Category[]> => {
    const { data } = await api.get<Category[]>(API_ENDPOINTS.INVENTORY.CATEGORIES.INDEX);
    return data;
};

export const createCategory = async (category: CategoryDTO): Promise<Category> => {
    const { data } = await api.post<Category>(API_ENDPOINTS.INVENTORY.CATEGORIES.CREATE, category);
    return data;
};

export const updateCategory = async (id: number, category: CategoryDTO): Promise<Category> => {
    const { data } = await api.put<Category>(API_ENDPOINTS.INVENTORY.CATEGORIES.UPDATE(id.toString()), category);
    return data;
};

export const deleteCategory = async (id: number): Promise<void> => {
    await api.delete(API_ENDPOINTS.INVENTORY.CATEGORIES.DELETE(id.toString()));
};
