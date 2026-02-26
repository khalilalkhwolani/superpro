import React, { useState, useEffect } from 'react';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Plus, Edit, Trash2, Percent } from 'lucide-react';
import { Switch } from '@/shared/components/ui/switch';

interface Tax {
  id: string;
  name: string;
  rate: number;
  status: 'active' | 'inactive';
  description?: string;
}

const Taxes: React.FC = () => {
  // ============================================
  // STATE MANAGEMENT
  // ============================================
  const [taxes, setTaxes] = useState<Tax[]>([]);
  const [isLoading, setIsLoading] = useState<boolean>(true);

  // ============================================
  // API FUNCTIONS
  // ============================================
  const fetchTaxes = async () => {
    try {
      // API call to GET /api/taxes goes here
      // Example: const response = await fetch('/api/taxes');
      // const data = await response.json();
      // setTaxes(data);

      // MOCK DATA - Replace with real API call
      const mockTaxes: Tax[] = [
        {
          id: '1',
          name: 'ضريبة القيمة المضافة',
          rate: 15,
          status: 'active',
          description: 'ضريبة القيمة المضافة المطبقة على معظم السلع والخدمات',
        },
        {
          id: '2',
          name: 'ضريبة المبيعات',
          rate: 5,
          status: 'active',
          description: 'ضريبة إضافية على المبيعات',
        },
        {
          id: '3',
          name: 'ضريبة الخدمات',
          rate: 10,
          status: 'inactive',
          description: 'ضريبة على الخدمات المقدمة',
        },
        {
          id: '4',
          name: 'ضريبة الاستيراد',
          rate: 20,
          status: 'active',
          description: 'ضريبة على البضائع المستوردة',
        },
      ];

      // Simulate API delay
      await new Promise((resolve) => setTimeout(resolve, 500));
      setTaxes(mockTaxes);
    } catch (error) {
      // TODO: Handle API error (e.g., show notification)
      console.error('Error fetching taxes:', error);
    } finally {
      setIsLoading(false);
    }
  };

  // ============================================
  // COMPONENT LIFECYCLE
  // ============================================
  useEffect(() => {
    fetchTaxes();
  }, []);

  // ============================================
  // EVENT HANDLERS
  // ============================================
  const handleAddNewTax = () => {
    // TODO: Implement add new tax logic
    // Example: Open modal/drawer for creating new tax
    console.log('Add new tax');
  };

  const handleEditTax = (taxId: string) => {
    // TODO: Implement edit tax logic
    // Example: Open modal/drawer with tax details
    console.log('Edit tax:', taxId);
  };

  const handleDeleteTax = (taxId: string) => {
    // TODO: Implement delete tax logic
    // Example: Show confirmation dialog, then call DELETE /api/taxes/:id
    console.log('Delete tax:', taxId);
  };

  const handleToggleStatus = async (taxId: string) => {
    // TODO: Implement toggle status logic
    // Example: Call PATCH /api/taxes/:id/toggle-status
    console.log('Toggle status for tax:', taxId);

    // Optimistic UI update
    setTaxes((prevTaxes) =>
      prevTaxes.map((tax) =>
        tax.id === taxId
          ? { ...tax, status: tax.status === 'active' ? 'inactive' : 'active' }
          : tax
      )
    );
  };

  return (
    <div className="p-6">
      {/* Header - CLONED FROM USERS & ROLES */}
      <div className="mb-8">
        <h1 className="text-[#5B21B6] mb-2 text-right">％ الضرائب</h1>
        <p className="text-gray-600">إدارة الضرائب المطبقة على المنتجات والخدمات في النظام</p>
      </div>

      {/* Main Content Card - CLONED CONTAINER STYLE */}
      <Card>
        <CardContent className="p-6">
          {/* Card Header with Title and Add Button */}
          <div className="flex items-center justify-between mb-6">
            <h3 className="text-gray-900">قائمة الضرائب</h3>

            {/* Add New Tax Button - CLONED GREEN BUTTON STYLE */}
            <button
              onClick={handleAddNewTax}
              className="bg-[#10B981] hover:bg-[#059669] text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors whitespace-nowrap"
            >
              <Plus className="w-4 h-4" />
              <span>إضافة ضريبة جديدة</span>
            </button>
          </div>

          {/* Loading State */}
          {isLoading && (
            <div className="text-center py-12">
              <div className="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-[#5B21B6]"></div>
              <p className="text-gray-600 mt-4">جاري التحميل...</p>
            </div>
          )}

          {/* Desktop: Table */}
          {!isLoading && (
            <div className="hidden lg:block overflow-x-auto">
              <table className="w-full">
                <thead className="bg-gray-50 border-b border-gray-200">
                  <tr>
                    <th className="px-6 py-3 text-right text-gray-700">اسم الضريبة</th>
                    <th className="px-6 py-3 text-right text-gray-700">نسبة الضريبة</th>
                    <th className="px-6 py-3 text-right text-gray-700">الحالة</th>
                    <th className="px-6 py-3 text-center text-gray-700">الإجراءات</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-gray-200">
                  {taxes.map((tax) => (
                    <tr key={tax.id} className="hover:bg-gray-50 transition-colors">
                      {/* Tax Name */}
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-2">
                          <div className="w-8 h-8 bg-[#5B21B6] text-white rounded-full flex items-center justify-center">
                            <Percent className="w-4 h-4" />
                          </div>
                          <div>
                            <div className="text-gray-900">{tax.name}</div>
                            {tax.description && (
                              <div className="text-sm text-gray-500">{tax.description}</div>
                            )}
                          </div>
                        </div>
                      </td>

                      {/* Tax Rate */}
                      <td className="px-6 py-4">
                        <span className="inline-flex items-center px-3 py-1 rounded-lg bg-purple-50 text-[#5B21B6]">
                          {tax.rate.toLocaleString('en-US')}%
                        </span>
                      </td>

                      {/* Status Toggle */}
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-3">
                          <Switch
                            checked={tax.status === 'active'}
                            onCheckedChange={() => handleToggleStatus(tax.id)}
                          />
                          <span className="text-sm text-gray-700">
                            {tax.status === 'active' ? 'نشط' : 'غير نشط'}
                          </span>
                        </div>
                      </td>

                      {/* Actions */}
                      <td className="px-6 py-4">
                        <div className="flex items-center justify-center gap-2">
                          <button
                            onClick={() => handleEditTax(tax.id)}
                            className="text-[#5B21B6] hover:bg-purple-50 p-2 rounded transition-colors"
                            title="تعديل"
                          >
                            <Edit className="w-4 h-4" />
                          </button>
                          <button
                            onClick={() => handleDeleteTax(tax.id)}
                            className="text-red-600 hover:bg-red-50 p-2 rounded transition-colors"
                            title="حذف"
                          >
                            <Trash2 className="w-4 h-4" />
                          </button>
                        </div>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>

              {/* Empty State */}
              {taxes.length === 0 && (
                <div className="text-center py-12">
                  <Percent className="w-12 h-12 text-gray-400 mx-auto mb-3" />
                  <p className="text-gray-600">لا توجد ضرائب مسجلة في النظام</p>
                </div>
              )}
            </div>
          )}

          {/* Mobile: Card List */}
          {!isLoading && (
            <div className="lg:hidden space-y-3">
              {taxes.map((tax) => (
                <div key={tax.id} className="border border-gray-200 rounded-lg p-4 bg-gray-50">
                  {/* Header */}
                  <div className="flex items-start justify-between mb-3">
                    <div className="flex items-center gap-3 flex-1">
                      <div className="w-10 h-10 bg-[#5B21B6] text-white rounded-full flex items-center justify-center flex-shrink-0">
                        <Percent className="w-5 h-5" />
                      </div>
                      <div className="flex-1 min-w-0">
                        <div className="text-gray-900">{tax.name}</div>
                        {tax.description && (
                          <div className="text-sm text-gray-500 mt-1">{tax.description}</div>
                        )}
                      </div>
                    </div>
                  </div>

                  {/* Info Grid */}
                  <div className="space-y-3 mb-3">
                    {/* Rate */}
                    <div>
                      <div className="text-xs text-gray-500 mb-1">نسبة الضريبة</div>
                      <span className="inline-flex items-center px-3 py-1 rounded-lg bg-purple-50 text-[#5B21B6]">
                        {tax.rate.toLocaleString('en-US')}%
                      </span>
                    </div>

                    {/* Status */}
                    <div>
                      <div className="text-xs text-gray-500 mb-1">الحالة</div>
                      <div className="flex items-center gap-3">
                        <Switch
                          checked={tax.status === 'active'}
                          onCheckedChange={() => handleToggleStatus(tax.id)}
                        />
                        <span className="text-sm text-gray-700">
                          {tax.status === 'active' ? 'نشط' : 'غير نشط'}
                        </span>
                      </div>
                    </div>
                  </div>

                  {/* Actions */}
                  <div className="flex items-center gap-2 pt-3 border-t border-gray-200">
                    <button
                      onClick={() => handleEditTax(tax.id)}
                      className="flex-1 bg-[#5B21B6] hover:bg-[#4C1D95] text-white px-3 py-2 rounded-lg flex items-center justify-center gap-2 transition-colors text-sm"
                    >
                      <Edit className="w-4 h-4" />
                      <span>تعديل</span>
                    </button>
                    <button
                      onClick={() => handleDeleteTax(tax.id)}
                      className="flex-1 bg-white hover:bg-gray-50 text-red-600 border border-red-300 px-3 py-2 rounded-lg flex items-center justify-center gap-2 transition-colors text-sm"
                    >
                      <Trash2 className="w-4 h-4" />
                      <span>حذف</span>
                    </button>
                  </div>
                </div>
              ))}

              {/* Empty State */}
              {taxes.length === 0 && (
                <div className="text-center py-12">
                  <Percent className="w-12 h-12 text-gray-400 mx-auto mb-3" />
                  <p className="text-gray-600">لا توجد ضرائب مسجلة في النظام</p>
                </div>
              )}
            </div>
          )}
        </CardContent>
      </Card>
    </div>
  );
};

export default Taxes;

