import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { getCategories, createCategory, updateCategory, deleteCategory, type CategoryDTO } from '../api/categories.api';
import { toast } from 'sonner';

export const useCategories = () => {
    return useQuery({
        queryKey: ['categories'],
        queryFn: getCategories,
    });
};

export const useCreateCategory = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: createCategory,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['categories'] });
            toast.success('تم إضافة الفئة بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في إضافة الفئة');
        },
    });
};

export const useUpdateCategory = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: ({ id, data }: { id: number; data: CategoryDTO }) => updateCategory(id, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['categories'] });
            toast.success('تم تحديث الفئة بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في تحديث الفئة');
        },
    });
};

export const useDeleteCategory = () => {
    const queryClient = useQueryClient();
    return useMutation({
        mutationFn: deleteCategory,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['categories'] });
            toast.success('تم حذف الفئة بنجاح');
        },
        onError: (error: any) => {
            toast.error(error.response?.data?.message || 'خطأ في حذف الفئة');
        },
    });
};
