import { Card, CardContent } from '@/shared/components/ui/card';
import type { LucideIcon } from 'lucide-react';

/**
 * StatsCard - بطاقة إحصائيات قابلة لإعادة الاستخدام
 * مستوحاة من تصميم Dashboard الحالي
 */

// الألوان المتاحة للبطاقات (نفس ألوان Dashboard)
const colorVariants = {
    orange: 'from-orange-400 to-orange-500',
    blue: 'from-blue-400 to-blue-500',
    emerald: 'from-emerald-400 to-emerald-500',
    indigo: 'from-indigo-400 to-indigo-500',
    red: 'from-red-500 to-red-600',
    cyan: 'from-cyan-400 to-cyan-500',
    pink: 'from-pink-400 to-pink-500',
    purple: 'from-purple-600 to-purple-700',
    green: 'from-green-400 to-green-500',
    yellow: 'from-yellow-400 to-yellow-500',
    teal: 'from-teal-400 to-teal-500',
} as const;

type ColorVariant = keyof typeof colorVariants;

interface StatsCardProps {
    /** عنوان البطاقة */
    title: string;
    /** القيمة المعروضة */
    value: string | number;
    /** الأيقونة (من lucide-react) */
    icon: LucideIcon;
    /** لون البطاقة */
    color?: ColorVariant;
    /** عند النقر على البطاقة (اختياري) */
    onClick?: () => void;
    /** وصف إضافي (اختياري) */
    subtitle?: string;
    /** نص التغيير (مثل +5% أو -2%) */
    change?: string;
    /** إذا كان التغيير إيجابي */
    changePositive?: boolean;
}

export function StatsCard({
    title,
    value,
    icon: Icon,
    color = 'purple',
    onClick,
    subtitle,
    change,
    changePositive,
}: StatsCardProps) {
    return (
        <Card
            className={`bg-gradient-to-br ${colorVariants[color]} border-0 shadow-lg hover:shadow-xl transition-shadow ${onClick ? 'cursor-pointer' : ''} flex-1 min-w-[200px]`}
            onClick={onClick}
        >
            <CardContent className="p-5">
                <div className="flex items-start justify-between">
                    <div className="text-white">
                        <p className="text-sm opacity-90 mb-2">{title}</p>
                        <h3 className="text-2xl font-bold mb-1">{value}</h3>
                        {subtitle && (
                            <p className="text-xs opacity-75">{subtitle}</p>
                        )}
                        {change && (
                            <div className={`flex items-center gap-1 mt-2 text-xs ${changePositive ? 'text-green-200' : 'text-red-200'}`}>
                                <span>{change}</span>
                            </div>
                        )}
                    </div>
                    <div className="bg-white/20 p-3 rounded-lg">
                        <Icon className="w-6 h-6 text-white" />
                    </div>
                </div>
            </CardContent>
        </Card>
    );
}

// Export للاستخدام السهل
export default StatsCard;
export type { StatsCardProps, ColorVariant };
