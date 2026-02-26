import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select';
import {
    Search,
    Filter,
    Download,
    Upload,
    Printer,
    Plus,
    Calendar,
    RefreshCw
} from 'lucide-react';

/**
 * SubHeader Presets - مكونات جاهزة للـ SubHeader
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 * استخدمها مع useSubHeader لتعيين محتوى SubHeader بسهولة
 */

// ═══════════════════════════════════════════════════════════════
// 1. شريط البحث - للجداول
// ═══════════════════════════════════════════════════════════════

interface SearchBarProps {
    value: string;
    onChange: (value: string) => void;
    placeholder?: string;
}

export function SearchBar({ value, onChange, placeholder = '🔍 ابحث...' }: SearchBarProps) {
    return (
        <div className="relative w-full sm:w-64">
            <Search className="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
            <Input
                type="text"
                placeholder={placeholder}
                value={value}
                onChange={(e) => onChange(e.target.value)}
                className="pr-10 h-9 bg-white border-gray-200 rounded-lg"
            />
        </div>
    );
}

// ═══════════════════════════════════════════════════════════════
// 2. فلتر dropdown
// ═══════════════════════════════════════════════════════════════

interface FilterOption {
    value: string;
    label: string;
}

interface FilterDropdownProps {
    value: string;
    onChange: (value: string) => void;
    options: FilterOption[];
    placeholder?: string;
    icon?: boolean;
}

export function FilterDropdown({
    value,
    onChange,
    options,
    placeholder = 'فلتر',
    icon = true
}: FilterDropdownProps) {
    return (
        <Select value={value} onValueChange={onChange}>
            <SelectTrigger className="w-full sm:w-40 h-9 bg-white border-gray-200">
                {icon && <Filter className="w-4 h-4 ml-2 text-gray-400" />}
                <SelectValue placeholder={placeholder} />
            </SelectTrigger>
            <SelectContent>
                {options.map((option) => (
                    <SelectItem key={option.value} value={option.value}>
                        {option.label}
                    </SelectItem>
                ))}
            </SelectContent>
        </Select>
    );
}

// ═══════════════════════════════════════════════════════════════
// 3. أزرار الإجراءات
// ═══════════════════════════════════════════════════════════════

interface ActionButtonProps {
    label: string;
    onClick: () => void;
    variant?: 'primary' | 'secondary' | 'success' | 'outline' | 'danger';
    icon?: 'plus' | 'download' | 'upload' | 'print' | 'refresh';
    hideLabel?: boolean;
}

const iconMap = {
    plus: Plus,
    download: Download,
    upload: Upload,
    print: Printer,
    refresh: RefreshCw,
};

const variantStyles = {
    primary: 'bg-[#5B21B6] hover:bg-[#4C1D95] text-white',
    secondary: 'bg-gray-100 hover:bg-gray-200 text-gray-700',
    success: 'bg-[#10B981] hover:bg-[#059669] text-white',
    outline: 'bg-white hover:bg-gray-50 text-gray-700 border border-gray-200',
    danger: 'bg-red-600 hover:bg-red-700 text-white',
};

export function ActionButton({
    label,
    onClick,
    variant = 'outline',
    icon,
    hideLabel = false
}: ActionButtonProps) {
    const Icon = icon ? iconMap[icon] : null;

    return (
        <Button
            onClick={onClick}
            className={`h-9 px-3 rounded-lg ${variantStyles[variant]}`}
        >
            {Icon && <Icon className={`w-4 h-4 ${hideLabel ? '' : 'ml-2'}`} />}
            {!hideLabel && <span className="hidden sm:inline">{label}</span>}
        </Button>
    );
}

// ═══════════════════════════════════════════════════════════════
// 4. منتقي التاريخ - للتقارير
// ═══════════════════════════════════════════════════════════════

interface DateRangePickerProps {
    fromDate: string;
    toDate: string;
    onFromChange: (date: string) => void;
    onToChange: (date: string) => void;
}

export function DateRangePicker({
    fromDate,
    toDate,
    onFromChange,
    onToChange
}: DateRangePickerProps) {
    return (
        <div className="flex items-center gap-2 bg-white rounded-lg border border-gray-200 p-1">
            <div className="flex items-center gap-1 px-2">
                <Calendar className="w-4 h-4 text-gray-400" />
                <span className="text-xs text-gray-500">من</span>
                <input
                    type="date"
                    value={fromDate}
                    onChange={(e) => onFromChange(e.target.value)}
                    className="border-0 bg-transparent text-sm w-32 focus:outline-none"
                />
            </div>
            <div className="w-px h-6 bg-gray-200" />
            <div className="flex items-center gap-1 px-2">
                <span className="text-xs text-gray-500">إلى</span>
                <input
                    type="date"
                    value={toDate}
                    onChange={(e) => onToChange(e.target.value)}
                    className="border-0 bg-transparent text-sm w-32 focus:outline-none"
                />
            </div>
        </div>
    );
}

// ═══════════════════════════════════════════════════════════════
// 5. مجموعات جاهزة (Presets)
// ═══════════════════════════════════════════════════════════════

/**
 * شريط أدوات الجداول الكامل
 */
interface TableToolbarProps {
    searchValue: string;
    onSearchChange: (value: string) => void;
    searchPlaceholder?: string;
    filterOptions?: FilterOption[];
    filterValue?: string;
    onFilterChange?: (value: string) => void;
    onExport?: () => void;
    onPrint?: () => void;
    onAdd?: () => void;
    addLabel?: string;
}

export function TableToolbar({
    searchValue,
    onSearchChange,
    searchPlaceholder,
    filterOptions,
    filterValue,
    onFilterChange,
    onExport,
    onPrint,
    onAdd,
    addLabel = 'إضافة جديد',
}: TableToolbarProps) {
    return (
        <>
            <SearchBar
                value={searchValue}
                onChange={onSearchChange}
                placeholder={searchPlaceholder}
            />

            {filterOptions && onFilterChange && (
                <FilterDropdown
                    value={filterValue || 'all'}
                    onChange={onFilterChange}
                    options={filterOptions}
                />
            )}

            {onExport && (
                <ActionButton label="تصدير" onClick={onExport} icon="download" />
            )}

            {onPrint && (
                <ActionButton label="طباعة" onClick={onPrint} icon="print" />
            )}

            {onAdd && (
                <ActionButton
                    label={addLabel}
                    onClick={onAdd}
                    icon="plus"
                    variant="success"
                />
            )}
        </>
    );
}

/**
 * شريط أدوات التقارير
 */
interface ReportToolbarProps {
    fromDate: string;
    toDate: string;
    onFromChange: (date: string) => void;
    onToChange: (date: string) => void;
    onRefresh?: () => void;
    onExport?: () => void;
    onPrint?: () => void;
}

export function ReportToolbar({
    fromDate,
    toDate,
    onFromChange,
    onToChange,
    onRefresh,
    onExport,
    onPrint,
}: ReportToolbarProps) {
    return (
        <>
            <DateRangePicker
                fromDate={fromDate}
                toDate={toDate}
                onFromChange={onFromChange}
                onToChange={onToChange}
            />

            {onRefresh && (
                <ActionButton label="تحديث" onClick={onRefresh} icon="refresh" variant="primary" />
            )}

            {onExport && (
                <ActionButton label="تصدير" onClick={onExport} icon="download" />
            )}

            {onPrint && (
                <ActionButton label="طباعة" onClick={onPrint} icon="print" />
            )}
        </>
    );
}
