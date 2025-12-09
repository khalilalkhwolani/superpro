import React, { useState, useEffect } from 'react';
import { Card, CardContent } from './ui/card';
import { Plus, Users, Edit, Trash2, Search, Shield, UserCheck } from 'lucide-react';

interface User {
  id: string;
  username: string;
  fullName: string;
  role: 'admin' | 'accountant' | 'cashier' | 'warehouse' | 'sales';
  status: 'active' | 'inactive';
  email?: string;
}

const UsersRoles: React.FC = () => {
  // ============================================
  // STATE MANAGEMENT
  // ============================================
  const [users, setUsers] = useState<User[]>([]);
  const [isLoading, setIsLoading] = useState<boolean>(true);
  const [searchTerm, setSearchTerm] = useState<string>('');

  // ============================================
  // API FUNCTIONS
  // ============================================
  const fetchUsers = async () => {
    try {
      // TODO: Add API call here to GET users from /api/users
      // Example: const response = await fetch('/api/users');
      // const data = await response.json();
      // setUsers(data);

      // MOCK DATA - Replace with real API call
      const mockUsers: User[] = [
        {
          id: '1',
          username: 'admin',
          fullName: 'أحمد محمد العلي',
          role: 'admin',
          status: 'active',
          email: 'ahmed@supermarket.com',
        },
        {
          id: '2',
          username: 'accountant1',
          fullName: 'سارة خالد الأحمد',
          role: 'accountant',
          status: 'active',
          email: 'sara@supermarket.com',
        },
        {
          id: '3',
          username: 'cashier1',
          fullName: 'محمد عبدالله السالم',
          role: 'cashier',
          status: 'active',
          email: 'mohammed@supermarket.com',
        },
        {
          id: '4',
          username: 'cashier2',
          fullName: 'فاطمة علي الحسن',
          role: 'cashier',
          status: 'active',
          email: 'fatima@supermarket.com',
        },
        {
          id: '5',
          username: 'warehouse1',
          fullName: 'عمر حسن المطيري',
          role: 'warehouse',
          status: 'active',
          email: 'omar@supermarket.com',
        },
        {
          id: '6',
          username: 'sales1',
          fullName: 'نورة سعد القحطاني',
          role: 'sales',
          status: 'active',
          email: 'noura@supermarket.com',
        },
        {
          id: '7',
          username: 'accountant2',
          fullName: 'خالد يوسف الشمري',
          role: 'accountant',
          status: 'inactive',
          email: 'khaled@supermarket.com',
        },
        {
          id: '8',
          username: 'cashier3',
          fullName: 'ريم محمد العتيبي',
          role: 'cashier',
          status: 'inactive',
          email: 'reem@supermarket.com',
        },
      ];

      // Simulate API delay
      await new Promise((resolve) => setTimeout(resolve, 500));
      setUsers(mockUsers);
    } catch (error) {
      // TODO: Handle API error (e.g., show notification)
      console.error('Error fetching users:', error);
    } finally {
      setIsLoading(false);
    }
  };

  // ============================================
  // COMPONENT LIFECYCLE
  // ============================================
  useEffect(() => {
    fetchUsers();
  }, []);

  // ============================================
  // EVENT HANDLERS
  // ============================================
  const handleSearchChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    setSearchTerm(e.target.value);
  };

  const handleEditUser = (userId: string) => {
    // TODO: Implement edit user logic
    // Example: Open modal/drawer with user details
    console.log('Edit user:', userId);
  };

  const handleDeleteUser = (userId: string) => {
    // TODO: Implement delete user logic
    // Example: Show confirmation dialog, then call DELETE /api/users/:id
    console.log('Delete user:', userId);
  };

  const handleAddUser = () => {
    // TODO: Implement add user logic
    // Example: Open modal/drawer for creating new user
    console.log('Add new user');
  };

  // ============================================
  // HELPER FUNCTIONS
  // ============================================
  const getRoleName = (role: User['role']) => {
    switch (role) {
      case 'admin':
        return 'مدير النظام';
      case 'accountant':
        return 'محاسب';
      case 'cashier':
        return 'كاشير';
      case 'warehouse':
        return 'مسؤول مخزن';
      case 'sales':
        return 'موظف مبيعات';
    }
  };

  const getRoleColor = (role: User['role']) => {
    switch (role) {
      case 'admin':
        return 'text-[#5B21B6] bg-purple-50';
      case 'accountant':
        return 'text-blue-600 bg-blue-50';
      case 'cashier':
        return 'text-[#10B981] bg-green-50';
      case 'warehouse':
        return 'text-[#F59E0B] bg-orange-50';
      case 'sales':
        return 'text-cyan-600 bg-cyan-50';
    }
  };

  // Filter users based on search term
  const filteredUsers = users.filter(
    (user) =>
      user.username.toLowerCase().includes(searchTerm.toLowerCase()) ||
      user.fullName.toLowerCase().includes(searchTerm.toLowerCase())
  );

  // Calculate KPI metrics
  const totalUsers = users.length;
  const activeUsers = users.filter((u) => u.status === 'active').length;
  const totalRoles = 5; // admin, accountant, cashier, warehouse, sales

  return (
    <div className="p-6">
      {/* Header - CLONED FROM DASHBOARD */}
      <div className="mb-8">
        <h1 className="text-[#5B21B6] mb-2 text-right">👥 المستخدمين والصلاحيات</h1>
        <p className="text-gray-600">إدارة حسابات مستخدمي النظام وتعيين الأدوار والصلاحيات</p>
      </div>

      {/* KPI Cards Grid - CLONED EXACTLY FROM DASHBOARD */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        {/* Card 1 - إجمالي المستخدمين - Indigo (CLONED STYLE) */}
        <Card className="bg-gradient-to-br from-indigo-400 to-indigo-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي المستخدمين</p>
                <h3 className="mb-1">{isLoading ? '...' : totalUsers}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Users className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 2 - المستخدمين النشطين - Green (CLONED STYLE) */}
        <Card className="bg-gradient-to-br from-emerald-400 to-emerald-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">المستخدمين النشطين</p>
                <h3 className="mb-1">{isLoading ? '...' : activeUsers}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <UserCheck className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 3 - الأدوار والصلاحيات - Purple (CLONED STYLE) */}
        <Card className="bg-gradient-to-br from-purple-600 to-purple-700 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">الأدوار والصلاحيات</p>
                <h3 className="mb-1">{totalRoles}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Shield className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 4 - إضافة مستخدم - Blue (CLONED STYLE) */}
        <Card 
          onClick={handleAddUser}
          className="bg-gradient-to-br from-blue-400 to-blue-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer"
        >
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إضافة مستخدم جديد</p>
                <h3 className="mb-1">+</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Plus className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Main Content - Users Table in White Card (CLONED CONTAINER STYLE) */}
      <Card>
        <CardContent className="p-6">
          <h3 className="text-gray-900 mb-6">قائمة المستخدمين</h3>

          {/* Search Bar */}
          <div className="mb-6">
            <div className="relative">
              <Search className="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
              <input
                type="text"
                placeholder="ابحث باسم المستخدم أو الاسم الكامل..."
                value={searchTerm}
                onChange={handleSearchChange}
                className="w-full pr-10 pl-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#5B21B6] focus:border-transparent"
              />
            </div>

            {/* Results Count */}
            <div className="mt-3 text-sm text-gray-600">
              عرض {filteredUsers.length} من {users.length} مستخدم
            </div>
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
                    <th className="px-6 py-3 text-right text-gray-700">اسم المستخدم</th>
                    <th className="px-6 py-3 text-right text-gray-700">الاسم الكامل</th>
                    <th className="px-6 py-3 text-right text-gray-700">الدور</th>
                    <th className="px-6 py-3 text-right text-gray-700">الحالة</th>
                    <th className="px-6 py-3 text-center text-gray-700">الإجراءات</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-gray-200">
                  {filteredUsers.map((user) => (
                    <tr key={user.id} className="hover:bg-gray-50 transition-colors">
                      {/* Username */}
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-2">
                          <div className="w-8 h-8 bg-[#5B21B6] text-white rounded-full flex items-center justify-center">
                            <span className="text-sm">{user.fullName.charAt(0)}</span>
                          </div>
                          <span className="text-gray-900">{user.username}</span>
                        </div>
                      </td>

                      {/* Full Name */}
                      <td className="px-6 py-4 text-gray-900">{user.fullName}</td>

                      {/* Role */}
                      <td className="px-6 py-4">
                        <span className={`inline-flex items-center px-3 py-1 rounded-lg ${getRoleColor(user.role)}`}>
                          {getRoleName(user.role)}
                        </span>
                      </td>

                      {/* Status */}
                      <td className="px-6 py-4">
                        {user.status === 'active' ? (
                          <span className="inline-flex items-center px-3 py-1 rounded-lg bg-green-50 text-[#10B981]">
                            نشط
                          </span>
                        ) : (
                          <span className="inline-flex items-center px-3 py-1 rounded-lg bg-red-50 text-red-600">
                            موقوف
                          </span>
                        )}
                      </td>

                      {/* Actions */}
                      <td className="px-6 py-4">
                        <div className="flex items-center justify-center gap-2">
                          <button
                            onClick={() => handleEditUser(user.id)}
                            className="text-[#5B21B6] hover:bg-purple-50 p-2 rounded transition-colors"
                            title="تعديل"
                          >
                            <Edit className="w-4 h-4" />
                          </button>
                          <button
                            onClick={() => handleDeleteUser(user.id)}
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
              {filteredUsers.length === 0 && (
                <div className="text-center py-12">
                  <Users className="w-12 h-12 text-gray-400 mx-auto mb-3" />
                  <p className="text-gray-600">لا توجد نتائج مطابقة للبحث</p>
                </div>
              )}
            </div>
          )}

          {/* Mobile: Card List */}
          {!isLoading && (
            <div className="lg:hidden space-y-3">
              {filteredUsers.map((user) => (
                <div key={user.id} className="border border-gray-200 rounded-lg p-4 bg-gray-50">
                  {/* Header */}
                  <div className="flex items-start justify-between mb-3">
                    <div className="flex items-center gap-3 flex-1">
                      <div className="w-10 h-10 bg-[#5B21B6] text-white rounded-full flex items-center justify-center flex-shrink-0">
                        <span>{user.fullName.charAt(0)}</span>
                      </div>
                      <div className="flex-1 min-w-0">
                        <div className="text-gray-900">{user.fullName}</div>
                        <div className="text-sm text-gray-500">@{user.username}</div>
                      </div>
                    </div>
                  </div>

                  {/* Info Grid */}
                  <div className="space-y-3 mb-3">
                    {/* Role */}
                    <div>
                      <div className="text-xs text-gray-500 mb-1">الدور</div>
                      <span className={`inline-flex items-center px-3 py-1 rounded-lg ${getRoleColor(user.role)}`}>
                        {getRoleName(user.role)}
                      </span>
                    </div>

                    {/* Status */}
                    <div>
                      <div className="text-xs text-gray-500 mb-1">الحالة</div>
                      {user.status === 'active' ? (
                        <span className="inline-flex items-center px-3 py-1 rounded-lg bg-green-50 text-[#10B981]">
                          نشط
                        </span>
                      ) : (
                        <span className="inline-flex items-center px-3 py-1 rounded-lg bg-red-50 text-red-600">
                          موقوف
                        </span>
                      )}
                    </div>
                  </div>

                  {/* Actions */}
                  <div className="flex items-center gap-2 pt-3 border-t border-gray-200">
                    <button
                      onClick={() => handleEditUser(user.id)}
                      className="flex-1 bg-[#5B21B6] hover:bg-[#4C1D95] text-white px-3 py-2 rounded-lg flex items-center justify-center gap-2 transition-colors text-sm"
                    >
                      <Edit className="w-4 h-4" />
                      <span>تعديل</span>
                    </button>
                    <button
                      onClick={() => handleDeleteUser(user.id)}
                      className="flex-1 bg-white hover:bg-gray-50 text-red-600 border border-red-300 px-3 py-2 rounded-lg flex items-center justify-center gap-2 transition-colors text-sm"
                    >
                      <Trash2 className="w-4 h-4" />
                      <span>حذف</span>
                    </button>
                  </div>
                </div>
              ))}

              {/* Empty State */}
              {filteredUsers.length === 0 && (
                <div className="text-center py-12">
                  <Users className="w-12 h-12 text-gray-400 mx-auto mb-3" />
                  <p className="text-gray-600">لا توجد نتائج مطابقة للبحث</p>
                </div>
              )}
            </div>
          )}
        </CardContent>
      </Card>
    </div>
  );
};

export default UsersRoles;
