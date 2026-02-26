import { Badge } from '@/shared/components/ui/badge';

/**
 * StatusBadge - شارة الحالة القابلة لإعادة الاستخدام
 * نفس تصميم CustomersList
 */

// الحالات المتاحة
const statusVariants = {
    active: {
        label: 'نشط',
        className: 'bg-green-100 text-green-800 border-green-300 border',
    },
    inactive: {
        label: 'غير نشط',
        className: 'bg-gray-100 text-gray-800 border-gray-300 border',
    },
    pending: {
        label: 'معلقة',
        className: 'bg-yellow-100 text-yellow-800 border-yellow-300 border',
    },
    completed: {
        label: 'مكتمل',
        className: 'bg-blue-100 text-blue-800 border-blue-300 border',
    },
    cancelled: {
        label: 'ملغي',
        className: 'bg-red-100 text-red-800 border-red-300 border',
    },
    paid: {
        label: 'مدفوعة',
        className: 'bg-green-100 text-green-800 border-green-300 border',
    },
    unpaid: {
        label: 'غير مدفوع',
        className: 'bg-red-100 text-red-800 border-red-300 border',
    },
    partial: {
        label: 'مدفوع جزئياً',
        className: 'bg-orange-100 text-orange-800 border-orange-300 border',
    },
    returned: {
        label: 'مرتجعة',
        className: 'bg-orange-100 text-orange-800 border-orange-300 border',
    },
} as const;

type StatusVariant = keyof typeof statusVariants;

interface StatusBadgeProps {
    /** الحالة */
    status: StatusVariant;
    /** نص مخصص (اختياري) */
    customLabel?: string;
    /** حجم صغير */
    small?: boolean;
}

export function StatusBadge({
    status,
    customLabel,
    small = false
}: StatusBadgeProps) {
    const variant = statusVariants[status];

    return (
        <Badge
            className={`${variant.className} ${small ? 'text-xs' : ''}`}
        >
            {customLabel || variant.label}
        </Badge>
    );
}

export default StatusBadge;
export { statusVariants };
export type { StatusBadgeProps, StatusVariant };
