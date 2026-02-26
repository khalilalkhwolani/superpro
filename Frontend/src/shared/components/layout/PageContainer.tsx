import type { ReactNode } from 'react';

/**
 * PageContainer - حاوية محتوى الصفحة
 * تغلف المحتوى بتصميم موحد
 */

interface PageContainerProps {
    children: ReactNode;
    /** بدون padding */
    noPadding?: boolean;
    /** خلفية رمادية */
    gray?: boolean;
}

export function PageContainer({
    children,
    noPadding = false,
    gray = true
}: PageContainerProps) {
    return (
        <main className={`
      flex-1 
      ${gray ? 'bg-[#f4f6f8]' : 'bg-white'}
      ${noPadding ? '' : 'p-4 md:p-6'}
      min-h-[calc(100vh-7.5rem)]
    `}>
            {children}
        </main>
    );
}

export default PageContainer;
