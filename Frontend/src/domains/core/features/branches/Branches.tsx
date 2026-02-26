// Frontend/src/domains/core/features/branches/Branches.tsx
import React, { useState } from 'react';
import { useBranches } from '../../hooks/useBranches';
import type { Branch } from '../../types/core.types';

function Branches() {
    // Temporary: use hardcoded text instead of translation
    const { branches, isLoading, deleteBranch, isDeleting } = useBranches();
    const [showAddModal, setShowAddModal] = useState(false);
    const [selectedBranch, setSelectedBranch] = useState<Branch | null>(null);

    const handleDelete = (id: number) => {
        if (confirm('هل أنت متأكد من حذف هذا الفرع؟')) {
            deleteBranch(id);
        }
    };

    if (isLoading) {
        return (
            <div className="flex items-center justify-center h-64">
                <div className="text-lg">جاري التحميل...</div>
            </div>
        );
    }

    return (
        <div className="p-6">
            {/* Header */}
            <div className="flex justify-between items-center mb-6">
                <h1 className="text-2xl font-bold">الفروع</h1>
                <button
                    onClick={() => setShowAddModal(true)}
                    className="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                >
                    إضافة فرع
                </button>
            </div>

            {/* Table */}
            {branches.length === 0 ? (
                <div className="text-center py-12 text-gray-500">
                    لا توجد فروع
                </div>
            ) : (
                <div className="bg-white rounded-lg shadow overflow-hidden">
                    <table className="w-full">
                        <thead className="bg-gray-100">
                            <tr>
                                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    الكود
                                </th>
                                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    الاسم
                                </th>
                                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    العنوان
                                </th>
                                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    الهاتف
                                </th>
                                <th className="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                    الإجراءات
                                </th>
                            </tr>
                        </thead>
                        <tbody className="bg-white divide-y divide-gray-200">
                            {branches.map((branch) => (
                                <tr key={branch.id} className="hover:bg-gray-50">
                                    <td className="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        {branch.code}
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap text-sm">
                                        {branch.name}
                                    </td>
                                    <td className="px-6 py-4 text-sm text-gray-500">
                                        {branch.address || '-'}
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {branch.phone || '-'}
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap text-center text-sm">
                                        <button
                                            onClick={() => {
                                                setSelectedBranch(branch);
                                                setShowAddModal(true);
                                            }}
                                            className="text-blue-600 hover:text-blue-800 ml-4"
                                        >
                                            تعديل
                                        </button>
                                        <button
                                            onClick={() => handleDelete(branch.id)}
                                            disabled={isDeleting}
                                            className="text-red-600 hover:text-red-800 disabled:opacity-50"
                                        >
                                            حذف
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}

            {/* Debug info */}
            <div className="mt-4 p-4 bg-gray-100 rounded" dir="ltr">
                <p className="text-sm">Debug: {branches.length} branches loaded</p>
                <p className="text-sm">Loading: {isLoading ? 'Yes' : 'No'}</p>
            </div>
        </div>
    );
}

export default Branches;
