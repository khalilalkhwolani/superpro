import { Button } from '@/shared/components/ui/button';
import { Eye, Edit, Trash2, MoreHorizontal } from 'lucide-react';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/shared/components/ui/dropdown-menu';

/**
 * TableActions - أزرار الإجراءات للجداول
 * عرض/تعديل/حذف
 */

interface TableActionsProps {
    /** دالة العرض */
    onView?: () => void;
    /** دالة التعديل */
    onEdit?: () => void;
    /** دالة الحذف */
    onDelete?: () => void;
    /** رسالة تأكيد الحذف */
    deleteConfirmMessage?: string;
    /** عرض كـ Dropdown (للموبايل) */
    asDropdown?: boolean;
}

export function TableActions({
    onView,
    onEdit,
    onDelete,
    deleteConfirmMessage = 'هل أنت متأكد من الحذف؟',
    asDropdown = false,
}: TableActionsProps) {
    const handleDelete = () => {
        if (window.confirm(deleteConfirmMessage)) {
            onDelete?.();
        }
    };

    // عرض كـ Dropdown للموبايل
    if (asDropdown) {
        return (
            <DropdownMenu>
                <DropdownMenuTrigger asChild>
                    <Button variant="ghost" size="sm" className="h-8 w-8 p-0">
                        <MoreHorizontal className="w-4 h-4" />
                    </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end">
                    {onView && (
                        <DropdownMenuItem onClick={onView}>
                            <Eye className="w-4 h-4 ml-2" />
                            عرض
                        </DropdownMenuItem>
                    )}
                    {onEdit && (
                        <DropdownMenuItem onClick={onEdit}>
                            <Edit className="w-4 h-4 ml-2" />
                            تعديل
                        </DropdownMenuItem>
                    )}
                    {onDelete && (
                        <DropdownMenuItem onClick={handleDelete} className="text-red-600">
                            <Trash2 className="w-4 h-4 ml-2" />
                            حذف
                        </DropdownMenuItem>
                    )}
                </DropdownMenuContent>
            </DropdownMenu>
        );
    }

    // عرض كأزرار منفصلة (Desktop)
    return (
        <div className="flex items-center gap-2">
            {onView && (
                <Button
                    variant="ghost"
                    size="sm"
                    className="h-8 w-8 p-0 hover:bg-blue-50 hover:text-blue-600"
                    onClick={onView}
                    title="عرض"
                >
                    <Eye className="w-4 h-4" />
                </Button>
            )}
            {onEdit && (
                <Button
                    variant="ghost"
                    size="sm"
                    className="h-8 w-8 p-0 hover:bg-green-50 hover:text-green-600"
                    onClick={onEdit}
                    title="تعديل"
                >
                    <Edit className="w-4 h-4" />
                </Button>
            )}
            {onDelete && (
                <Button
                    variant="ghost"
                    size="sm"
                    className="h-8 w-8 p-0 hover:bg-red-50 hover:text-red-600"
                    onClick={handleDelete}
                    title="حذف"
                >
                    <Trash2 className="w-4 h-4" />
                </Button>
            )}
        </div>
    );
}

export default TableActions;
export type { TableActionsProps };
