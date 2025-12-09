import React from 'react';

// ============================================
// APP PROVIDERS (SIMPLIFIED VERSION)
// ============================================
// TODO: Add React Query, Toast, ErrorBoundary after installing dependencies

interface AppProvidersProps {
  children: React.ReactNode;
}

export const AppProviders: React.FC<AppProvidersProps> = ({ children }) => {
  return (
    <>
      {children}
    </>
  );
};