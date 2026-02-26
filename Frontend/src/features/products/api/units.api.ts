import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';

export interface UnitDTO {
    id?: number;
    name: string;
    abbreviation: string;
    is_base_unit?: boolean;
}

export interface Unit extends UnitDTO {
    id: number;
    created_at?: string;
    updated_at?: string;
}

export const getUnits = async (): Promise<Unit[]> => {
    const { data } = await api.get<Unit[]>(API_ENDPOINTS.INVENTORY.UNITS.INDEX);
    return data;
};

export const createUnit = async (unit: UnitDTO): Promise<Unit> => {
    const { data } = await api.post<Unit>(API_ENDPOINTS.INVENTORY.UNITS.CREATE, unit);
    return data;
};

export const updateUnit = async (id: number, unit: UnitDTO): Promise<Unit> => {
    const { data } = await api.put<Unit>(API_ENDPOINTS.INVENTORY.UNITS.UPDATE(id.toString()), unit);
    return data;
};

export const deleteUnit = async (id: number): Promise<void> => {
    await api.delete(API_ENDPOINTS.INVENTORY.UNITS.DELETE(id.toString()));
};
