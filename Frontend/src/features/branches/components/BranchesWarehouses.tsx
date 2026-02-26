import { useState } from 'react';
import { Plus, Edit2, EyeOff, Building2, Warehouse, X } from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/shared/components/ui/table';
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
} from '@/shared/components/ui/dialog';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';
import { Switch } from '@/shared/components/ui/switch';

interface Location {
  id: string;
  name: string;
  type: 'branch' | 'warehouse';
  city: string;
  phone: string;
  status: 'active' | 'inactive';
}

export default function BranchesWarehouses() {
  const [isAddModalOpen, setIsAddModalOpen] = useState(false);
  const [formData, setFormData] = useState({
    type: 'branch',
    name: '',
    address: '',
    city: '',
    phone: '',
    status: true,
  });

  const [locations] = useState<Location[]>([
    {
      id: '1',
      name: 'الفرع الرئيسي',
      type: 'branch',
      city: 'الرياض',
      phone: '011-1234567',
      status: 'active',
    },
    {
      id: '2',
      name: 'فرع العليا',
      type: 'branch',
      city: 'الرياض',
      phone: '011-7654321',
      status: 'active',
    },
    {
      id: '3',
      name: 'المستودع المركزي',
      type: 'warehouse',
      city: 'الرياض',
      phone: '-',
      status: 'active',
    },
    {
      id: '4',
      name: 'فرع جدة (قيد الإنشاء)',
      type: 'branch',
      city: 'جدة',
      phone: '-',
      status: 'inactive',
    },
  ]);

  const handleSaveLocation = () => {
    // Logic to save the new location
    console.log('Saving location:', formData);
    setIsAddModalOpen(false);
    // Reset form
    setFormData({
      type: 'branch',
      name: '',
      address: '',
      city: '',
      phone: '',
      status: true,
    });
  };

  const getTypeLabel = (type: string) => {
    return type === 'branch' ? 'فرع بيع' : 'مخزن فقط';
  };

  const getStatusLabel = (status: string) => {
    return status === 'active' ? 'نشط' : 'غير نشط';
  };

  return (
    <div className="p-8">
      {/* Header */}
      <div className="mb-8 flex items-center justify-between">
        <div>
          <h1 className="text-gray-900 mb-2">إدارة الفروع والمخازن</h1>
          <p className="text-gray-600">
            إدارة جميع المواقع الفعلية للعمل من فروع ومخازن وتحديد صلاحيات ��لوصول
          </p>
        </div>
        <Button
          className="bg-[#10B981] hover:bg-[#059669] text-white gap-2"
          onClick={() => setIsAddModalOpen(true)}
        >
          <Plus className="w-5 h-5" />
          إضافة فرع / مخزن جديد
        </Button>
      </div>

      {/* Statistics Cards */}
      <div className="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div className="bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] rounded-lg p-6 text-white">
          <div className="flex items-center justify-between mb-2">
            <p className="text-purple-100 text-sm">إجمالي الفروع</p>
            <Building2 className="w-5 h-5 text-purple-200" />
          </div>
          <p className="text-3xl mb-1">3</p>
          <p className="text-xs text-purple-200">فرع بيع نشط</p>
        </div>

        <div className="bg-white border border-gray-200 rounded-lg p-6">
          <div className="flex items-center justify-between mb-2">
            <p className="text-gray-600 text-sm">المخازن</p>
            <Warehouse className="w-5 h-5 text-gray-400" />
          </div>
          <p className="text-3xl text-gray-900 mb-1">1</p>
          <p className="text-xs text-gray-500">مخزن رئيسي</p>
        </div>

        <div className="bg-white border border-gray-200 rounded-lg p-6">
          <div className="flex items-center justify-between mb-2">
            <p className="text-gray-600 text-sm">المواقع النشطة</p>
            <div className="w-2 h-2 bg-[#10B981] rounded-full"></div>
          </div>
          <p className="text-3xl text-gray-900 mb-1">3</p>
          <p className="text-xs text-gray-500">من أصل 4 مواقع</p>
        </div>

        <div className="bg-white border border-gray-200 rounded-lg p-6">
          <div className="flex items-center justify-between mb-2">
            <p className="text-gray-600 text-sm">المدن المغطاة</p>
            <div className="flex gap-1">
              <div className="w-1.5 h-1.5 bg-[#5B21B6] rounded-full"></div>
              <div className="w-1.5 h-1.5 bg-[#5B21B6] rounded-full"></div>
            </div>
          </div>
          <p className="text-3xl text-gray-900 mb-1">2</p>
          <p className="text-xs text-gray-500">الرياض، جدة</p>
        </div>
      </div>

      {/* Table */}
      <div className="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <Table>
          <TableHeader>
            <TableRow className="bg-gradient-to-l from-[#5B21B6] to-[#7C3AED] hover:bg-gradient-to-l hover:from-[#5B21B6] hover:to-[#7C3AED]">
              <TableHead className="text-white text-right">اسم الفرع/المخزن</TableHead>
              <TableHead className="text-white text-right">النوع</TableHead>
              <TableHead className="text-white text-right">المدينة</TableHead>
              <TableHead className="text-white text-right">رقم الهاتف</TableHead>
              <TableHead className="text-white text-right">الحالة</TableHead>
              <TableHead className="text-white text-right">إجراءات</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {locations.map((location, index) => (
              <TableRow
                key={location.id}
                className={index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50'}
              >
                <TableCell>
                  <div className="flex items-center gap-3">
                    <div
                      className={`w-10 h-10 rounded-lg flex items-center justify-center ${
                        location.type === 'branch'
                          ? 'bg-blue-100 text-blue-600'
                          : 'bg-gray-100 text-gray-600'
                      }`}
                    >
                      {location.type === 'branch' ? (
                        <Building2 className="w-5 h-5" />
                      ) : (
                        <Warehouse className="w-5 h-5" />
                      )}
                    </div>
                    <div>
                      <p className="text-gray-900">{location.name}</p>
                    </div>
                  </div>
                </TableCell>
                <TableCell>
                  <span
                    className={`inline-flex items-center px-3 py-1 rounded-full text-xs ${
                      location.type === 'branch'
                        ? 'bg-blue-100 text-blue-700'
                        : 'bg-gray-100 text-gray-700'
                    }`}
                  >
                    {getTypeLabel(location.type)}
                  </span>
                </TableCell>
                <TableCell className="text-gray-700">{location.city}</TableCell>
                <TableCell className="text-gray-700">{location.phone}</TableCell>
                <TableCell>
                  <span
                    className={`inline-flex items-center px-3 py-1 rounded-full text-xs ${
                      location.status === 'active'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-orange-100 text-orange-700'
                    }`}
                  >
                    {getStatusLabel(location.status)}
                  </span>
                </TableCell>
                <TableCell>
                  <div className="flex items-center gap-2">
                    <button
                      className="p-2 hover:bg-purple-50 rounded-lg transition-colors group"
                      title="تعديل"
                    >
                      <Edit2 className="w-4 h-4 text-gray-400 group-hover:text-[#5B21B6]" />
                    </button>
                    <button
                      className="p-2 hover:bg-orange-50 rounded-lg transition-colors group"
                      title={
                        location.status === 'active' ? 'إلغاء التفعيل' : 'تفعيل'
                      }
                    >
                      <EyeOff className="w-4 h-4 text-gray-400 group-hover:text-[#F59E0B]" />
                    </button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </div>

      {/* Footer Info */}
      <div className="mt-6 flex items-center justify-between text-sm text-gray-600">
        <p>عرض {locations.length.toLocaleString('en-US')} موقع</p>
        <p>
          آخر تحديث: اليوم، الساعة{' '}
          {new Date().toLocaleTimeString('ar-SA', {
            hour: '2-digit',
            minute: '2-digit',
          })}
        </p>
      </div>

      {/* Add Location Modal */}
      <Dialog open={isAddModalOpen} onOpenChange={setIsAddModalOpen}>
        <DialogContent className="sm:max-w-[600px] p-0">
          {/* Modal Header */}
          <DialogHeader className="border-b border-gray-200 p-6 pb-4">
            <div className="flex items-center justify-between">
              <div>
                <DialogTitle className="text-gray-900">إضافة موقع جديد</DialogTitle>
                <DialogDescription className="text-sm text-gray-600 mt-1">
                  أضف فرع بيع جديد أو مخزن إلى النظام
                </DialogDescription>
              </div>
              <button
                onClick={() => setIsAddModalOpen(false)}
                className="text-gray-400 hover:text-gray-600 transition-colors"
              >
                <X className="w-5 h-5" />
              </button>
            </div>
          </DialogHeader>

          {/* Modal Content */}
          <div className="p-6 space-y-6">
            {/* Location Type */}
            <div className="space-y-2">
              <Label htmlFor="type" className="text-gray-700">
                نوع الموقع <span className="text-red-500">*</span>
              </Label>
              <Select
                value={formData.type}
                onValueChange={(value) =>
                  setFormData({ ...formData, type: value })
                }
              >
                <SelectTrigger id="type" className="w-full">
                  <SelectValue placeholder="اختر نوع الموقع" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="branch">فرع بيع</SelectItem>
                  <SelectItem value="warehouse">مخزن فقط</SelectItem>
                </SelectContent>
              </Select>
            </div>

            {/* Location Name */}
            <div className="space-y-2">
              <Label htmlFor="name" className="text-gray-700">
                اسم الموقع <span className="text-red-500">*</span>
              </Label>
              <Input
                id="name"
                placeholder="مثال: فرع الدمام، المستودع الغربي"
                value={formData.name}
                onChange={(e) =>
                  setFormData({ ...formData, name: e.target.value })
                }
                className="w-full"
              />
            </div>

            {/* Address */}
            <div className="space-y-2">
              <Label htmlFor="address" className="text-gray-700">
                العنوان <span className="text-red-500">*</span>
              </Label>
              <Input
                id="address"
                placeholder="مثال: شارع الملك فهد، حي النخيل"
                value={formData.address}
                onChange={(e) =>
                  setFormData({ ...formData, address: e.target.value })
                }
                className="w-full"
              />
            </div>

            {/* City & Phone Row */}
            <div className="grid grid-cols-2 gap-4">
              {/* City */}
              <div className="space-y-2">
                <Label htmlFor="city" className="text-gray-700">
                  المدينة <span className="text-red-500">*</span>
                </Label>
                <Input
                  id="city"
                  placeholder="مثال: الرياض"
                  value={formData.city}
                  onChange={(e) =>
                    setFormData({ ...formData, city: e.target.value })
                  }
                  className="w-full"
                />
              </div>

              {/* Phone */}
              <div className="space-y-2">
                <Label htmlFor="phone" className="text-gray-700">
                  رقم الهاتف
                </Label>
                <Input
                  id="phone"
                  placeholder="011-1234567"
                  value={formData.phone}
                  onChange={(e) =>
                    setFormData({ ...formData, phone: e.target.value })
                  }
                  className="w-full"
                />
              </div>
            </div>

            {/* Status Toggle */}
            <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
              <div className="space-y-0.5">
                <Label className="text-gray-900">الحالة</Label>
                <p className="text-sm text-gray-500">
                  {formData.status ? 'الموقع نشط وجاهز للعمل' : 'الموقع غير نشط'}
                </p>
              </div>
              <Switch
                checked={formData.status}
                onCheckedChange={(checked) =>
                  setFormData({ ...formData, status: checked })
                }
              />
            </div>
          </div>

          {/* Modal Footer */}
          <div className="border-t border-gray-200 p-6 flex items-center justify-start gap-3">
            <Button
              onClick={handleSaveLocation}
              className="bg-[#10B981] hover:bg-[#059669] text-white px-6"
            >
              حفظ الموقع
            </Button>
            <Button
              variant="ghost"
              onClick={() => setIsAddModalOpen(false)}
              className="text-gray-600 hover:text-gray-900 hover:bg-gray-100"
            >
              إلغاء
            </Button>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  );
}

