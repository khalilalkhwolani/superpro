import { Loader2 } from 'lucide-react';

/**
 * LoadingState - حالة التحميل القابلة لإعادة الاستخدام
 */

interface LoadingStateProps {
    /** النص */
    text?: string;
    /** الحجم */
    size?: 'sm' | 'md' | 'lg';
    /** ملء الشاشة */
    fullScreen?: boolean;
}

const sizes = {
    sm: 'w-6 h-6',
    md: 'w-10 h-10',
    lg: 'w-16 h-16',
};

export function LoadingState({
    text = 'جاري التحميل...',
    size = 'md',
    fullScreen = false,
}: LoadingStateProps) {
    const content = (
        <div className="flex flex-col items-center justify-center py-12">
            <Loader2 className={`${sizes[size]} text-[#5B21B6] animate-spin mb-3`} />
            <p className="text-gray-600">{text}</p>
        </div>
    );

    if (fullScreen) {
        return (
            <div className="fixed inset-0 bg-white/80 backdrop-blur-sm z-50 flex items-center justify-center">
                {content}
            </div>
        );
    }

    return content;
}

export default LoadingState;
export type { LoadingStateProps };
