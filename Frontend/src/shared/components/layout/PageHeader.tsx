import type { ReactNode } from 'react';
import { Button } from '@/shared/components/ui/button';
import type { LucideIcon } from 'lucide-react';

/**
 * PageHeader - رأس الصفحة القابل لإعادة الاستخدام
 * يحتوي على العنوان والوصف وزر الإجراء
 */

interface PageHeaderProps {
    /** عنوان الصفحة */
    title: string;
    /** وصف الصفحة */
    description?: string;
    /** أيقونة العنوان (اختياري) */
    icon?: string;
    /** نص زر الإجراء (اختياري) */
    actionLabel?: string;
    /** أيقونة زر الإجراء */
    actionIcon?: LucideIcon;
    /** دالة النقر على زر الإجراء */
    onAction?: () => void;
    /** لون زر الإجراء */
    actionColor?: 'primary' | 'success' | 'danger';
    /** محتوى إضافي على اليسار (اختياري) */
    extra?: ReactNode;
}

const actionColors = {
    primary: 'bg-[#5B21B6] hover:bg-[#4C1D95] text-white',
    success: 'bg-[#10B981] hover:bg-[#059669] text-white',
    danger: 'bg-[#EF4444] hover:bg-[#DC2626] text-white',
};

export function PageHeader({
    title,
    description,
    icon,
    actionLabel,
    actionIcon: ActionIcon,
    onAction,
    actionColor = 'success',
    extra,
}: PageHeaderProps) {
    return (
        <div className="flex flex-col lg:flex-row lg:items-start lg:justify-between mb-8 gap-4">
            <div>
                <h1 className="text-[#5B21B6] mb-2 text-right text-2xl font-bold">
                    {icon && <span className="ml-2">{icon}</span>}
                    {title}
                </h1>
                {description && (
                    <p className="text-gray-600">{description}</p>
                )}
            </div>

            <div className="flex items-center gap-3">
                {extra}

                {actionLabel && onAction && (
                    <Button
                        className={actionColors[actionColor]}
                        onClick={onAction}
                    >
                        {ActionIcon && <ActionIcon className="w-4 h-4 ml-2" />}
                        {actionLabel}
                    </Button>
                )}
            </div>
        </div>
    );
}

export default PageHeader;
export type { PageHeaderProps };
