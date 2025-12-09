import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Button } from './ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from './ui/table';
import { Avatar, AvatarFallback, AvatarImage } from './ui/avatar';
import { Badge } from './ui/badge';
import { Plus, Pencil, Trash2, Search } from 'lucide-react';
import { Input } from './ui/input';
import AddEmployeeModal from './AddEmployeeModal';

interface Employee {
  id: number;
  name: string;
  role: string;
  hireDate: string;
  phone: string;
  status: 'active' | 'inactive';
  avatar?: string;
}

export default function Employees() {
  const [isAddModalOpen, setIsAddModalOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [employees, setEmployees] = useState<Employee[]>([
    {
      id: 1,
      name: 'محمد عبدالله الأحمدي',
      role: 'مدير فرع',
      hireDate: '25/05/2024',
      phone: '0501234567',
      status: 'active',
    },
    {
      id: 2,
      name: 'فاطمة خالد السعيد',
      role: 'كاشير',
      hireDate: '12/06/2024',
      phone: '0509876543',
      status: 'active',
    },
    {
      id: 3,
      name: 'أحمد محمود الزهراني',
      role: 'مسؤول مخزون',
      hireDate: '03/07/2024',
      phone: '0505551234',
      status: 'active',
    },
    {
      id: 4,
      name: 'سارة عبدالرحمن القحطاني',
      role: 'كاشير',
      hireDate: '18/08/2024',
      phone: '0502223456',
      status: 'active',
    },
    {
      id: 5,
      name: 'خالد سعد الغامدي',
      role: 'عامل توصيل',
      hireDate: '01/09/2024',
      phone: '0507778899',
      status: 'inactive',
    },
    {
      id: 6,
      name: 'نورة فهد العتيبي',
      role: 'محاسب',
      hireDate: '15/04/2024',
      phone: '0503334455',
      status: 'active',
    },
  ]);

  const handleAddEmployee = () => {
    setIsAddModalOpen(true);
  };

  const handleEditEmployee = (id: number) => {
    console.log('Edit employee:', id);
    // Handle edit logic
  };

  const handleDeleteEmployee = (id: number) => {
    if (confirm('هل أنت متأكد من حذف هذا الموظف؟')) {
      setEmployees(employees.filter(emp => emp.id !== id));
    }
  };

  const getInitials = (name: string) => {
    const parts = name.split(' ');
    return parts[0].charAt(0) + (parts[1] ? parts[1].charAt(0) : '');
  };

  const filteredEmployees = employees.filter(employee =>
    employee.name.includes(searchQuery) ||
    employee.role.includes(searchQuery) ||
    employee.phone.includes(searchQuery)
  );

  return (
    <div className="px-[10px] py-[32px]">
      {/* Header */}
      <div className="flex flex-col md:flex-row items-start md:items-center justify-between mb-8 gap-4">
        <div>
          <h1 className="text-[#5B21B6] mb-2">إدارة الموظفين</h1>
          <p className="text-gray-600">عرض وإدارة بيانات الموظفين والصلاحيات</p>
        </div>
        
        <Button
          onClick={handleAddEmployee}
          className="bg-[#10B981] hover:bg-[#059669] text-white"
        >
          <Plus className="w-4 h-4 ml-2" />
          إضافة موظف جديد
        </Button>
      </div>

      {/* Summary Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <Card className="border-none shadow-md">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div>
                <p className="text-gray-600 mb-2">إجمالي الموظفين</p>
                <h2 className="text-[#5B21B6]">{employees.length}</h2>
              </div>
              <div className="text-3xl">👥</div>
            </div>
          </CardContent>
        </Card>

        <Card className="border-none shadow-md">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div>
                <p className="text-gray-600 mb-2">الموظفين النشطين</p>
                <h2 className="text-[#10B981]">
                  {employees.filter(e => e.status === 'active').length}
                </h2>
              </div>
              <div className="text-3xl">✅</div>
            </div>
          </CardContent>
        </Card>

        <Card className="border-none shadow-md">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div>
                <p className="text-gray-600 mb-2">الموظفين غير النشطين</p>
                <h2 className="text-gray-500">
                  {employees.filter(e => e.status === 'inactive').length}
                </h2>
              </div>
              <div className="text-3xl">⏸️</div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Search Bar */}
      <Card className="border-none shadow-md mb-6">
        <CardContent className="p-4">
          <div className="relative">
            <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
            <Input
              placeholder="ابحث عن موظف بالاسم، الوظيفة، أو رقم الجوال..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pr-10 h-12 bg-white border-gray-300"
            />
          </div>
        </CardContent>
      </Card>

      {/* Employees Table */}
      <Card className="border-none shadow-md">
        <CardHeader className="bg-[#f4f6f8]">
          <CardTitle className="text-[#5B21B6]">
            قائمة الموظفين ({filteredEmployees.length})
          </CardTitle>
        </CardHeader>
        <CardContent className="p-0">
          <div className="overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow className="bg-gray-50">
                  <TableHead className="text-right text-gray-700">الموظف</TableHead>
                  <TableHead className="text-right text-gray-700">الوظيفة</TableHead>
                  <TableHead className="text-center text-gray-700">تاريخ التعيين</TableHead>
                  <TableHead className="text-center text-gray-700">رقم الجوال</TableHead>
                  <TableHead className="text-center text-gray-700">الحالة</TableHead>
                  <TableHead className="text-center text-gray-700">إجراءات</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {filteredEmployees.length === 0 ? (
                  <TableRow>
                    <TableCell colSpan={6} className="text-center text-gray-500 py-12">
                      لا توجد نتائج تطابق بحثك
                    </TableCell>
                  </TableRow>
                ) : (
                  filteredEmployees.map((employee) => (
                    <TableRow key={employee.id} className="hover:bg-gray-50">
                      <TableCell className="text-right">
                        <div className="flex items-center gap-3">
                          <Avatar className="w-10 h-10">
                            <AvatarImage src={employee.avatar} />
                            <AvatarFallback className="bg-gradient-to-br from-[#5B21B6] to-[#6D28D9] text-white">
                              {getInitials(employee.name)}
                            </AvatarFallback>
                          </Avatar>
                          <span className="text-gray-900">{employee.name}</span>
                        </div>
                      </TableCell>
                      <TableCell className="text-right">
                        <span className="text-gray-700">{employee.role}</span>
                      </TableCell>
                      <TableCell className="text-center text-gray-700">
                        {employee.hireDate}
                      </TableCell>
                      <TableCell className="text-center text-gray-700" dir="ltr">
                        {employee.phone}
                      </TableCell>
                      <TableCell className="text-center">
                        <Badge
                          className={`${
                            employee.status === 'active'
                              ? 'bg-green-100 text-green-700 hover:bg-green-100'
                              : 'bg-gray-100 text-gray-700 hover:bg-gray-100'
                          }`}
                        >
                          {employee.status === 'active' ? 'نشط' : 'غير نشط'}
                        </Badge>
                      </TableCell>
                      <TableCell className="text-center">
                        <div className="flex items-center justify-center gap-2">
                          <Button
                            size="sm"
                            variant="ghost"
                            onClick={() => handleEditEmployee(employee.id)}
                            className="text-[#5B21B6] hover:text-[#5B21B6] hover:bg-purple-50 h-8 w-8 p-0"
                          >
                            <Pencil className="w-4 h-4" />
                          </Button>
                          <Button
                            size="sm"
                            variant="ghost"
                            onClick={() => handleDeleteEmployee(employee.id)}
                            className="text-gray-600 hover:text-red-600 hover:bg-red-50 h-8 w-8 p-0"
                          >
                            <Trash2 className="w-4 h-4" />
                          </Button>
                        </div>
                      </TableCell>
                    </TableRow>
                  ))
                )}
              </TableBody>
            </Table>
          </div>
        </CardContent>
      </Card>

      {/* Add Employee Modal */}
      <AddEmployeeModal
        isOpen={isAddModalOpen}
        onClose={() => setIsAddModalOpen(false)}
      />
    </div>
  );
}
