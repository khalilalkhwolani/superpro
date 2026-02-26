import React from 'react';
import { FileX, PackageOpen, Users, ShoppingCart, Search } from 'lucide-react';

interface EmptyStateProps {
  icon?: 'file' | 'package' | 'users' | 'cart' | 'search' | 'custom';
  customIcon?: React.ReactNode;
  title?: string;
  message: string;
  action?: {
    label: string;
    onClick: () => void;
  };
}

export const EmptyState: React.FC<EmptyStateProps> = ({
  icon = 'file',
  customIcon,
  title,
  message,
  action,
}) => {
  const icons = {
    file: FileX,
    package: PackageOpen,
    users: Users,
    cart: ShoppingCart,
    search: Search,
    custom: () => customIcon,
  };

  const IconComponent = icons[icon];

  return (
    <div className="text-center py-12 px-4">
      <div className="flex justify-center mb-4">
        {customIcon ? (
          customIcon
        ) : (
          <IconComponent className="w-16 h-16 text-gray-300" />
        )}
      </div>

      {title && (
        <h3 className="text-gray-900 mb-2">{title}</h3>
      )}

      <p className="text-gray-500 mb-6">{message}</p>

      {action && (
        <button
          onClick={action.onClick}
          className="bg-[#5B21B6] hover:bg-[#4C1D95] text-white px-6 py-2 rounded-lg transition-colors"
        >
          {action.label}
        </button>
      )}
    </div>
  );
};
