import { useState, useEffect } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { toast } from 'sonner';
import { Button } from '@/shared/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Avatar, AvatarFallback, AvatarImage } from '@/shared/components/ui/avatar';
import { Badge } from '@/shared/components/ui/badge';
import { Pencil, Trash2, Users, UserCheck, UserX, Loader2 } from 'lucide-react';
import { Card, CardContent } from '@/shared/components/ui/card';
import { useAuth } from '@/shared/lib/auth/AuthContext';
import AddEmployeeModal from './AddEmployeeModal';
import { getUsers, deleteUser, toggleUserStatus, type UsersListParams } from '../services/users.api';
import type { User } from '@/shared/types/models.types';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { StatusBadge } from '@/shared/components/data';
import { EmptyState, LoadingState } from '@/shared/components/feedback';

export default function Employees() {
  const { hasPermission } = useAuth();
  const queryClient = useQueryClient();
  const { setConfig, resetConfig } = useSubHeader();

  const [isAddModalOpen, setIsAddModalOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [filters] = useState<UsersListParams>({
    page: 1,
    per_page: 15,
  });

  // Fetch users
  const { data: usersResponse, isLoading, error } = useQuery({
    queryKey: ['users', filters, searchQuery],
    queryFn: () => getUsers({ ...filters, search: searchQuery || undefined }),
    retry: 0,
  });

  // Mutations
  const deleteMutation = useMutation({
    mutationFn: deleteUser,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['users'] });
      toast.success('تم حذف المستخدم بنجاح');
    },
    onError: (error: any) => {
      toast.error(error.apiError?.message || 'حدث خطأ أثناء حذف المستخدم');
    },
  });

  const toggleStatusMutation = useMutation({
    mutationFn: toggleUserStatus,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['users'] });
      toast.success('تم تحديث حالة المستخدم');
    },
    onError: (error: any) => {
      toast.error(error.apiError?.message || 'حدث خطأ أثناء تحديث حالة المستخدم');
    },
  });

  const users = usersResponse?.items || [];
  const pagination = usersResponse?.pagination;
  const activeUsers = users.filter(u => u.is_active).length;
  const inactiveUsers = users.filter(u => !u.is_active).length;

  // ✅ SubHeader Configuration
  useEffect(() => {
    setConfig({
      title: 'إدارة المستخدمين',
      icon: '👥',
      description: `عرض وإدارة بيانات الموظفين والصلاحيات - ${pagination?.total || users.length} مستخدم`,
      visible: true,
      actions: (
        <>
          <SearchBar
            value={searchQuery}
            onChange={setSearchQuery}
            placeholder="🔍 ابحث بالاسم أو البريد..."
          />
          <ActionButton
            label="موظف جديد"
            onClick={() => setIsAddModalOpen(true)}
            icon="plus"
            variant="success"
          />
        </>
      ),
    });

    return () => resetConfig();
  }, [searchQuery, users.length, pagination?.total]);

  const handleEditEmployee = (id: string) => {
    console.log('Edit employee:', id);
  };

  const handleDeleteEmployee = (id: string) => {
    if (!hasPermission('manage-users')) {
      toast.error('ليس لديك صلاحية حذف المستخدمين');
      return;
    }
    if (confirm('هل أنت متأكد من حذف هذا المستخدم؟')) {
      deleteMutation.mutate(id);
    }
  };

  const handleToggleStatus = (id: string) => {
    if (!hasPermission('manage-users')) {
      toast.error('ليس لديك صلاحية تعديل حالة المستخدمين');
      return;
    }
    toggleStatusMutation.mutate(id);
  };

  const getInitials = (name?: string) => {
    if (!name) return '??';
    const parts = name.trim().split(' ');
    return parts[0].charAt(0) + (parts[1] ? parts[1].charAt(0) : '');
  };

  const getUserRoleName = (user: User) => {
    if (user.roles && user.roles.length > 0) {
      return user.roles[0].display_name;
    }
    return user.role?.display_name || 'غير محدد';
  };

  return (
    <div dir="rtl">
      {/* ✅ StatsCards - 3 بطاقات */}
      <div className="flex flex-wrap gap-4 mb-6">
        <StatsCard
          title="إجمالي المستخدمين"
          value={(pagination?.total || users.length).toString()}
          icon={Users}
          color="indigo"
        />
        <StatsCard
          title="المستخدمين النشطين"
          value={activeUsers.toString()}
          icon={UserCheck}
          color="emerald"
        />
        <StatsCard
          title="غير النشطين"
          value={inactiveUsers.toString()}
          icon={UserX}
          color="orange"
        />
      </div>

      {/* ═══════════ Desktop Table ═══════════ */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <Table>
          <TableHeader>
            <TableRow className="bg-gray-50 border-b border-gray-200">
              <TableHead className="text-right text-gray-700 font-semibold py-4">المستخدم</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">الدور</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold">تاريخ الانضمام</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold">رقم الجوال</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold">الحالة</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold w-24">إجراءات</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {isLoading ? (
              <TableRow>
                <TableCell colSpan={6}>
                  <LoadingState text="جاري تحميل المستخدمين..." />
                </TableCell>
              </TableRow>
            ) : error ? (
              <TableRow>
                <TableCell colSpan={6} className="text-center text-red-500 py-12">
                  خطأ في تحميل البيانات: {(error as any)?.apiError?.message || 'حدث خطأ'}
                </TableCell>
              </TableRow>
            ) : users.length === 0 ? (
              <TableRow>
                <TableCell colSpan={6}>
                  <EmptyState icon="users" title="لا يوجد مستخدمين" message="قم بإضافة موظف جديد" />
                </TableCell>
              </TableRow>
            ) : (
              users.map((user) => (
                <TableRow key={user.id} className="hover:bg-gray-50 transition-colors">
                  <TableCell className="py-3">
                    <div className="flex items-center gap-3">
                      <Avatar className="w-10 h-10">
                        <AvatarImage src={user.avatar} />
                        <AvatarFallback className="bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] text-white">
                          {getInitials(user.full_name || user.name)}
                        </AvatarFallback>
                      </Avatar>
                      <div>
                        <span className="font-medium text-gray-900">{user.full_name || user.name || 'غير محدد'}</span>
                        <div className="text-sm text-gray-500">{user.email}</div>
                      </div>
                    </div>
                  </TableCell>
                  <TableCell>
                    <Badge variant="outline" className="bg-purple-50 text-purple-700 border-purple-200">
                      {getUserRoleName(user)}
                    </Badge>
                  </TableCell>
                  <TableCell className="text-center text-gray-600">
                    {user.created_at ? new Date(user.created_at).toLocaleDateString('ar-SA') : 'غير محدد'}
                  </TableCell>
                  <TableCell className="text-center text-gray-600" dir="ltr">
                    {user.phone || 'غير محدد'}
                  </TableCell>
                  <TableCell className="text-center">
                    <Badge
                      className={`cursor-pointer ${user.is_active
                        ? 'bg-green-100 text-green-700 hover:bg-green-200'
                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                        }`}
                      onClick={() => handleToggleStatus(user.id.toString())}
                    >
                      {user.is_active ? 'نشط' : 'غير نشط'}
                    </Badge>
                  </TableCell>
                  <TableCell>
                    <div className="flex items-center justify-center gap-1">
                      <Button
                        size="sm"
                        variant="ghost"
                        onClick={() => handleEditEmployee(user.id.toString())}
                        className="text-[#5B21B6] hover:bg-purple-50 h-8 w-8 p-0"
                      >
                        <Pencil className="w-4 h-4" />
                      </Button>
                      <Button
                        size="sm"
                        variant="ghost"
                        onClick={() => handleDeleteEmployee(user.id.toString())}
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

      {/* Mobile Cards */}
      <div className="md:hidden space-y-4 mt-4">
        {users.map((user) => (
          <Card key={user.id}>
            <CardContent className="p-4">
              <div className="flex items-center justify-between">
                <div className="flex items-center gap-3">
                  <Avatar className="w-12 h-12">
                    <AvatarImage src={user.avatar} />
                    <AvatarFallback className="bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] text-white">
                      {getInitials(user.full_name || user.name)}
                    </AvatarFallback>
                  </Avatar>
                  <div>
                    <p className="font-semibold text-gray-900">{user.full_name || user.name}</p>
                    <p className="text-sm text-gray-500">{getUserRoleName(user)}</p>
                  </div>
                </div>
                <StatusBadge status={user.is_active ? 'active' : 'inactive'} small />
              </div>
            </CardContent>
          </Card>
        ))}
      </div>

      {/* Add Employee Modal */}
      <AddEmployeeModal
        isOpen={isAddModalOpen}
        onClose={() => setIsAddModalOpen(false)}
      />
    </div>
  );
}
