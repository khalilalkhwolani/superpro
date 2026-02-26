import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';

export interface CashierSessionDTO {
    cash_register_id: number;
    opening_balance: number;
}

export interface CloseSessionDTO {
    closing_balance: number;
}

export interface CashierSession {
    id: number;
    cash_register_id: number;
    user_id: number;
    opening_balance: number;
    closing_balance: number | null;
    system_calculated_cash: number | null;
    difference: number | null;
    status: 'open' | 'closed';
    session_start: string;
    session_end: string | null;
    cash_register?: {
        id: number;
        name: string;
    };
    user?: {
        id: number;
        name: string;
    };
}

export interface SessionSummary {
    session_id: number;
    cash_register: string;
    user: string;
    opening_balance: number;
    closing_balance: number | null;
    system_calculated_cash: number | null;
    difference: number | null;
    status: string;
    session_start: string;
    session_end: string | null;
    sales_count: number;
    sales_amount: number;
}

export const getSessions = async (params?: any): Promise<{ data: CashierSession[], meta: any }> => {
    const { data } = await api.get(API_ENDPOINTS.FINANCE.SESSIONS.INDEX, { params });
    return data;
};

export const openSession = async (sessionData: CashierSessionDTO): Promise<CashierSession> => {
    const { data } = await api.post(API_ENDPOINTS.FINANCE.SESSIONS.CREATE, sessionData);
    return data.data;
};

export const closeSession = async (id: number, closeData: CloseSessionDTO): Promise<any> => {
    const { data } = await api.post(API_ENDPOINTS.FINANCE.SESSIONS.CLOSE(id.toString()), closeData);
    return data;
};

export const getCurrentSession = async (): Promise<CashierSession | null> => {
    try {
        const { data } = await api.get(API_ENDPOINTS.FINANCE.SESSIONS.CURRENT);
        return data.data;
    } catch (error: any) {
        if (error.response?.status === 404) {
            return null;
        }
        throw error;
    }
};

export const getSessionSummary = async (id: number): Promise<SessionSummary> => {
    const { data } = await api.get(API_ENDPOINTS.FINANCE.SESSIONS.SUMMARY(id.toString()));
    return data.data;
};
