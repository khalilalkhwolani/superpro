import React, { useState, useEffect } from 'react';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Plus, Edit, Trash2, Building2, Warehouse, MapPin } from 'lucide-react';
import { Switch } from '@/shared/components/ui/switch';

interface Branch {
  id: string;
  name: string;
  type: 'branch' | 'warehouse';
  address: string;
  status: 'active' | 'inactive';
  phone?: string;
}

const Branches: React.FC = () => {
  const [branches, setBranches] = useState<Branch[]>([]);
  const [isLoading, setIsLoading] = useState<boolean>(true);

  const fetchBranches = async () => {
    try {
      const mockBranches: Branch[] = [
        { id: '1', name: 'الفرع الرئيسي', type: 'branch', address: 'شارع الملك فهد، الرياض', status: 'active', phone: '+966 50 123 4567' },
        { id: '2', name: 'فرع جدة', type: 'branch', address: 'طريق الكورنيش، جدة', status: 'active', phone: '+966 50 234 5678' },
        { id: '3', name: 'مخزن المواد الغذائية', type: 'warehouse', address: 'المنطقة الصناعية الأولى، الرياض', status: 'active', phone: '+966 50 345 6789' },
        { id: '4', name: 'مخزن المنتجات المجمدة', type: 'warehouse', address: 'المنطقة الصناعية الثانية، الرياض', status: 'active', phone: '+966 50 456 7890' },
        { id: '5', name: 'فرع الدمام', type: 'branch', address: 'شارع الخليج، الدمام', status: 'inactive', phone: '+966 50 567 8901' },
        { id: '6', name: 'مخزن المشروبات', type: 'warehouse', address: 'المنطقة الصناعية الثالثة، جدة', status: 'active', phone: '+966 50 678 9012' },
      ];
      await new Promise((resolve) => setTimeout(resolve, 500));
      setBranches(mockBranches);
    } catch (error) {
      console.error('Error fetching branches:', error);
    } finally {
      setIsLoading(false);
    }
  };

  useEffect(() => {
    fetchBranches();
  }, []);

  const handleAddNewBranch = () => {
    console.log('Add new branch/warehouse');
  };

  const handleEditBranch = (branchId: string) => {
    console.log('Edit branch:', branchId);
  };

  const handleDeleteBranch = (branchId: string) => {
    console.log('Delete branch:', branchId);
  };

  const handleToggleStatus = async (branchId: string) => {
    console.log('Toggle status for branch:', branchId);
    setBranches((prevBranches) =>
      prevBranches.map((branch) =>
        branch.id === branchId
          ? { ...branch, status: branch.status === 'active' ? 'inactive' : 'active' }
          : branch
      )
    );
  };

  const getTypeLabel = (type: 'branch' | 'warehouse'): string => {
    return type === 'branch' ? 'فرع' : 'مخزن';
  };

  const getTypeColor = (type: 'branch' | 'warehouse'): string => {
    return type === 'branch' ? 'bg-blue-50 text-blue-600' : 'bg-orange-50 text-[#F59E0B]';
  };

  const getTypeIcon = (type: 'branch' | 'warehouse') => {
    return type === 'branch' ? <Building2 className="w-4 h-4" /> : <Warehouse className="w-4 h-4" />;
  };

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen">
      <div className="mb-8">
        <h1 className="text-[#5B21B6] mb-2 text-right">🏢 إدارة الفروع والمخازن</h1>
        <p className="text-gray-600">إدارة الفروع والمخازن المختلفة في النظام</p>
      </div>

      <Card>
        <CardContent className="p-6">
          <div className="flex items-center justify-between mb-6">
            <h3 className="text-gray-900">قائمة الفروع والمخازن</h3>
            <button onClick={handleAddNewBranch} className="bg-[#10B981] hover:bg-[#059669] text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors whitespace-nowrap">
              <Plus className="w-4 h-4" />
              <span>إضافة فرع / مخزن جديد</span>
            </button>
          </div>

          {isLoading && (
            <div className="text-center py-12">
              <div className="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-[#5B21B6]"></div>
              <p className="text-gray-600 mt-4">جاري التحميل...</p>
            </div>
          )}

          {!isLoading && (
            <div className="hidden lg:block overflow-x-auto">
              <table className="w-full">
                <thead className="bg-gray-50 border-b border-gray-200">
                  <tr>
                    <th className="px-6 py-3 text-right text-gray-700">الاسم</th>
                    <th className="px-6 py-3 text-right text-gray-700">النوع</th>
                    <th className="px-6 py-3 text-right text-gray-700">العنوان / الموقع</th>
                    <th className="px-6 py-3 text-right text-gray-700">الحالة</th>
                    <th className="px-6 py-3 text-center text-gray-700">الإجراءات</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-gray-200">
                  {branches.map((branch) => (
                    <tr key={branch.id} className="hover:bg-gray-50 transition-colors">
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-2">
                          <div className="w-8 h-8 bg-[#5B21B6] text-white rounded-full flex items-center justify-center">
                            {getTypeIcon(branch.type)}
                          </div>
                          <div>
                            <div className="text-gray-900">{branch.name}</div>
                            {branch.phone && <div className="text-sm text-gray-500">{branch.phone}</div>}
                          </div>
                        </div>
                      </td>
                      <td className="px-6 py-4">
                        <span className={`inline-flex items-center px-3 py-1 rounded-lg ${getTypeColor(branch.type)}`}>
                          {getTypeLabel(branch.type)}
                        </span>
                      </td>
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-2 text-gray-700">
                          <MapPin className="w-4 h-4 text-gray-400" />
                          <span>{branch.address}</span>
                        </div>
                      </td>
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-3">
                          <Switch checked={branch.status === 'active'} onCheckedChange={() => handleToggleStatus(branch.id)} />
                          <span className="text-sm text-gray-700">{branch.status === 'active' ? 'نشط' : 'غير نشط'}</span>
                        </div>
                      </td>
                      <td className="px-6 py-4">
                        <div className="flex items-center justify-center gap-2">
                          <button onClick={() => handleEditBranch(branch.id)} className="text-[#5B21B6] hover:bg-purple-50 p-2 rounded transition-colors" title="تعديل">
                            <Edit className="w-4 h-4" />
                          </button>
                          <button onClick={() => handleDeleteBranch(branch.id)} className="text-red-600 hover:bg-red-50 p-2 rounded transition-colors" title="حذف">
                            <Trash2 className="w-4 h-4" />
                          </button>
                        </div>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
              {branches.length === 0 && (
                <div className="text-center py-12">
                  <Building2 className="w-12 h-12 text-gray-400 mx-auto mb-3" />
                  <p className="text-gray-600">لا توجد فروع أو مخازن مسجلة في النظام</p>
                </div>
              )}
            </div>
          )}

          {!isLoading && (
            <div className="lg:hidden space-y-3">
              {branches.map((branch) => (
                <div key={branch.id} className="border border-gray-200 rounded-lg p-4 bg-gray-50">
                  <div className="flex items-start justify-between mb-3">
                    <div className="flex items-center gap-3 flex-1">
                      <div className="w-10 h-10 bg-[#5B21B6] text-white rounded-full flex items-center justify-center flex-shrink-0">
                        {getTypeIcon(branch.type)}
                      </div>
                      <div className="flex-1 min-w-0">
                        <div className="text-gray-900">{branch.name}</div>
                        {branch.phone && <div className="text-sm text-gray-500 mt-1">{branch.phone}</div>}
                      </div>
                    </div>
                  </div>
                  <div className="space-y-3 mb-3">
                    <div>
                      <div className="text-xs text-gray-500 mb-1">النوع</div>
                      <span className={`inline-flex items-center px-3 py-1 rounded-lg ${getTypeColor(branch.type)}`}>
                        {getTypeLabel(branch.type)}
                      </span>
                    </div>
                    <div>
                      <div className="text-xs text-gray-500 mb-1">العنوان / الموقع</div>
                      <div className="flex items-center gap-2 text-gray-700">
                        <MapPin className="w-4 h-4 text-gray-400" />
                        <span>{branch.address}</span>
                      </div>
                    </div>
                    <div>
                      <div className="text-xs text-gray-500 mb-1">الحالة</div>
                      <div className="flex items-center gap-3">
                        <Switch checked={branch.status === 'active'} onCheckedChange={() => handleToggleStatus(branch.id)} />
                        <span className="text-sm text-gray-700">{branch.status === 'active' ? 'نشط' : 'غير نشط'}</span>
                      </div>
                    </div>
                  </div>
                  <div className="flex items-center gap-2 pt-3 border-t border-gray-200">
                    <button onClick={() => handleEditBranch(branch.id)} className="flex-1 bg-[#5B21B6] hover:bg-[#4C1D95] text-white px-3 py-2 rounded-lg flex items-center justify-center gap-2 transition-colors text-sm">
                      <Edit className="w-4 h-4" />
                      <span>تعديل</span>
                    </button>
                    <button onClick={() => handleDeleteBranch(branch.id)} className="flex-1 bg-white hover:bg-gray-50 text-red-600 border border-red-300 px-3 py-2 rounded-lg flex items-center justify-center gap-2 transition-colors text-sm">
                      <Trash2 className="w-4 h-4" />
                      <span>حذف</span>
                    </button>
                  </div>
                </div>
              ))}
              {branches.length === 0 && (
                <div className="text-center py-12">
                  <Building2 className="w-12 h-12 text-gray-400 mx-auto mb-3" />
                  <p className="text-gray-600">لا توجد فروع أو مخازن مسجلة في النظام</p>
                </div>
              )}
            </div>
          )}
        </CardContent>
      </Card>
    </div>
  );
};

export default Branches;
