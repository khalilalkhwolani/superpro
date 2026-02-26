import type { ReactNode } from 'react';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';

/**
 * SubHeader - الشريط الفرعي (أسفل Header)
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 * ✅ يظهر دائمًا أسفل Header في جميع الصفحات
 * ✅ لون مختلف عن الخلفية (Highlight + Shadow)
 * ✅ المحتوى يتغير ديناميكياً حسب الصفحة (Slot-based)
 * ✅ يستخدم Context لاستقبال المحتوى من الصفحات
 */

interface SubHeaderProps {
    /** محتوى مخصص مباشر (بدل Context) */
    children?: ReactNode;
    /** إخفاء SubHeader */
    hidden?: boolean;
}

export function SubHeader({ children, hidden }: SubHeaderProps) {
    const { config } = useSubHeader();

    // إخفاء إذا طُلب أو لا يوجد محتوى
    if (hidden || (!config.visible && !children)) {
        return null;
    }

    // استخدام المحتوى المباشر أو من Context
    const hasContent = children || config.title || config.actions;

    if (!hasContent) {
        return null;
    }

    return (
        <div className="bg-gradient-to-r from-slate-50 via-purple-50/60 to-blue-50/50 border-b border-purple-100/60 shadow-sm">
            <div className="px-4 lg:px-6 py-3">
                <div className="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                    {/* ═══════════ Left: Title & Description (من Context) ═══════════ */}
                    {(config.title || config.description) && (
                        <div className="flex-shrink-0">
                            {config.title && (
                                <h1 className="text-lg lg:text-xl font-bold text-gray-900 flex items-center gap-2">
                                    {config.icon && (
                                        <span className="text-xl">{config.icon}</span>
                                    )}
                                    <span className="bg-gradient-to-r from-[#5B21B6] to-[#7C3AED] bg-clip-text text-transparent">
                                        {config.title}
                                    </span>
                                </h1>
                            )}
                            {config.description && (
                                <p className="text-gray-500 text-sm mt-0.5 max-w-xl">
                                    {config.description}
                                </p>
                            )}
                        </div>
                    )}

                    {/* ═══════════ Right: Actions (من Context أو children) ═══════════ */}
                    <div className="flex flex-wrap items-center gap-2 lg:gap-3">
                        {/* المحتوى من children (أولوية) */}
                        {children}

                        {/* أو المحتوى من Context */}
                        {!children && config.actions}
                    </div>
                </div>
            </div>
        </div>
    );
}

export default SubHeader;
