import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import {
    getSessions,
    openSession,
    closeSession,
    getCurrentSession,
    getSessionSummary,
    type CashierSessionDTO,
    type CloseSessionDTO
} from '../api/shifts.api';
import { toast } from 'sonner';

export const useSessions = (params?: any) => {
    return useQuery({
        queryKey: ['sessions', params],
        queryFn: () => getSessions(params),
    });
};

export const useCurrentSession = () => {
    return useQuery({
        queryKey: ['currentSession'],
        queryFn: getCurrentSession,
        retry: false,
    });
};

export const useSessionSummary = (id: number | null) => {
    return useQuery({
        queryKey: ['sessionSummary', id],
        queryFn: () => getSessionSummary(id!),
        enabled: !!id,
    });
};

export const useOpenSession = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: openSession,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['currentSession'] });
            queryClient.invalidateQueries({ queryKey: ['sessions'] });
            toast.success('تم فتح الوردية بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في فتح الوردية');
        },
    });
};

export const useCloseSession = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: ({ id, data }: { id: number; data: CloseSessionDTO }) => closeSession(id, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['currentSession'] });
            queryClient.invalidateQueries({ queryKey: ['sessions'] });
            toast.success('تم إغلاق الوردية بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في إغلاق الوردية');
        },
    });
};
