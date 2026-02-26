// Frontend/src/domains/core/api/branchesApi.ts
import { apiClient } from '@/shared/utils/apiClient';
import type { Branch, CreateBranchDto } from '../types/core.types';

export const branchesApi = {
    /**
     * Get all branches (DYNAMIC - no more hard-coded!)
     */
    getAll: async (): Promise<Branch[]> => {
        const response = await apiClient.get('/api/v1/branches');
        return response.data.data;
    },

    /**
     * Get single branch
     */
    getById: async (id: number): Promise<Branch> => {
        const response = await apiClient.get(`/api/v1/branches/${id}`);
        return response.data.data;
    },

    /**
     * Create branch
     */
    create: async (data: CreateBranchDto): Promise<Branch> => {
        const response = await apiClient.post('/api/v1/branches', data);
        return response.data.data;
    },

    /**
     * Update branch
     */
    update: async (id: number, data: CreateBranchDto): Promise<Branch> => {
        const response = await apiClient.put(`/api/v1/branches/${id}`, data);
        return response.data.data;
    },

    /**
     * Delete branch
     */
    delete: async (id: number): Promise<void> => {
        await apiClient.delete(`/api/v1/branches/${id}`);
    },
};
