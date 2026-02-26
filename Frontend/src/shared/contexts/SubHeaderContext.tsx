import { createContext, useContext, useState, useCallback, useEffect } from 'react';
import type { ReactNode } from 'react';

/**
 * SubHeader Context - نظام ديناميكي للـ SubHeader
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 * - يسمح لكل صفحة بتحديد محتوى SubHeader الخاص بها
 * - يدعم: عنوان، أيقونة، وصف، وأي محتوى مخصص (slots)
 */

interface SubHeaderConfig {
    /** عنوان الصفحة */
    title?: string;
    /** أيقونة/إيموجي */
    icon?: string;
    /** وصف الصفحة */
    description?: string;
    /** محتوى مخصص (React Node) - للبحث والفلاتر والأزرار */
    actions?: ReactNode;
    /** إظهار SubHeader */
    visible?: boolean;
}

interface SubHeaderContextType {
    config: SubHeaderConfig;
    setConfig: (config: SubHeaderConfig) => void;
    resetConfig: () => void;
}

const defaultConfig: SubHeaderConfig = {
    title: '',
    icon: '',
    description: '',
    actions: null,
    visible: true,
};

const SubHeaderContext = createContext<SubHeaderContextType | undefined>(undefined);

/**
 * SubHeader Provider
 */
export function SubHeaderProvider({ children }: { children: ReactNode }) {
    const [config, setConfigState] = useState<SubHeaderConfig>(defaultConfig);

    const setConfig = useCallback((newConfig: SubHeaderConfig) => {
        setConfigState((prev) => ({ ...prev, ...newConfig }));
    }, []);

    const resetConfig = useCallback(() => {
        setConfigState(defaultConfig);
    }, []);

    return (
        <SubHeaderContext.Provider value={{ config, setConfig, resetConfig }}>
            {children}
        </SubHeaderContext.Provider>
    );
}

/**
 * Hook لاستخدام SubHeader
 */
export function useSubHeader() {
    const context = useContext(SubHeaderContext);
    if (!context) {
        throw new Error('useSubHeader must be used within a SubHeaderProvider');
    }
    return context;
}

/**
 * Hook لتعيين SubHeader عند تحميل الصفحة
 * يمكن استخدامه داخل أي component
 */
export function useSetSubHeader(config: SubHeaderConfig) {
    const { setConfig, resetConfig } = useSubHeader();

    useEffect(() => {
        setConfig(config);

        // Cleanup: reset when component unmounts
        return () => {
            resetConfig();
        };
    }, []); // eslint-disable-line react-hooks/exhaustive-deps
}

export { SubHeaderContext };
export type { SubHeaderConfig, SubHeaderContextType };
