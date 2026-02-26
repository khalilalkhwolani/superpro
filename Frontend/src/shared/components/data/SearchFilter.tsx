import { Input } from '@/shared/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select';
import { Search, Filter } from 'lucide-react';

/**
 * SearchFilter - مكون البحث والفلترة القابل لإعادة الاستخدام
 * نفس تصميم CustomersList
 */

interface FilterOption {
    value: string;
    label: string;
}

interface SearchFilterProps {
    /** قيمة البحث */
    searchValue: string;
    /** تغيير قيمة البحث */
    onSearchChange: (value: string) => void;
    /** نص placeholder للبحث */
    searchPlaceholder?: string;
    /** خيارات الفلتر */
    filterOptions?: FilterOption[];
    /** قيمة الفلتر المختار */
    filterValue?: string;
    /** تغيير قيمة الفلتر */
    onFilterChange?: (value: string) => void;
    /** نص placeholder للفلتر */
    filterPlaceholder?: string;
    /** إظهار أيقونة البحث */
    showSearchIcon?: boolean;
    /** إظهار أيقونة الفلتر */
    showFilterIcon?: boolean;
}

export function SearchFilter({
    searchValue,
    onSearchChange,
    searchPlaceholder = '🔍 ابحث...',
    filterOptions,
    filterValue,
    onFilterChange,
    filterPlaceholder = 'اختر...',
    showSearchIcon = true,
    showFilterIcon = true,
}: SearchFilterProps) {
    return (
        <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
            <div className="flex flex-col md:flex-row gap-3">
                {/* Search Input */}
                <div className="flex-1 relative">
                    {showSearchIcon && (
                        <Search className="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                    )}
                    <Input
                        type="text"
                        placeholder={searchPlaceholder}
                        value={searchValue}
                        onChange={(e) => onSearchChange(e.target.value)}
                        className={showSearchIcon ? 'pr-10' : ''}
                    />
                </div>

                {/* Filter Select */}
                {filterOptions && filterOptions.length > 0 && onFilterChange && (
                    <div className="w-full md:w-56">
                        <Select value={filterValue} onValueChange={onFilterChange}>
                            <SelectTrigger>
                                <div className="flex items-center gap-2">
                                    {showFilterIcon && <Filter className="w-4 h-4" />}
                                    <SelectValue placeholder={filterPlaceholder} />
                                </div>
                            </SelectTrigger>
                            <SelectContent>
                                {filterOptions.map((option) => (
                                    <SelectItem key={option.value} value={option.value}>
                                        {option.label}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                )}
            </div>
        </div>
    );
}

export default SearchFilter;
export type { SearchFilterProps, FilterOption };
