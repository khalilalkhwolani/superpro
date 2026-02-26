import React from 'react';

interface LoadingSpinnerProps {
  size?: 'sm' | 'md' | 'lg';
  message?: string;
  fullScreen?: boolean;
}

export const LoadingSpinner: React.FC<LoadingSpinnerProps> = ({
  size = 'md',
  message = 'جاري التحميل...',
  fullScreen = false,
}) => {
  const sizeClasses = {
    sm: 'h-8 w-8 border-2',
    md: 'h-12 w-12 border-b-2',
    lg: 'h-16 w-16 border-b-3',
  };

  const spinnerClass = `inline-block animate-spin rounded-full ${sizeClasses[size]} border-[#5B21B6]`;

  if (fullScreen) {
    return (
      <div className="fixed inset-0 bg-white/80 backdrop-blur-sm flex items-center justify-center z-50">
        <div className="text-center">
          <div className={spinnerClass}></div>
          {message && <p className="text-gray-600 mt-4">{message}</p>}
        </div>
      </div>
    );
  }

  return (
    <div className="text-center py-12">
      <div className={spinnerClass}></div>
      {message && <p className="text-gray-600 mt-4">{message}</p>}
    </div>
  );
};
