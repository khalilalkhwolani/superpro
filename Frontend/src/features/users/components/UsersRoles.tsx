import React, { useState, useEffect } from 'react';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Plus, Users, Edit, Trash2, Search, Shield, UserCheck } from 'lucide-react';
import apiClient from '@/lib/api';

interface User {
  id: string;
  username: string;
  full_name: string;
  roles: { name: string }[];
  is_active: number;
  email?: string;
}

const UsersRoles: React.FC = () => {
  // ============================================
  // STATE MANAGEMENT
  // ============================================
  const [users, setUsers] = useState<User[]>([]);
  const [isLoading, setIsLoading] = useState<boolean>(true);
  const [searchTerm, setSearchTerm] = useState<string>('');
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [newUser, setNewUser] = useState({
    username: '',
    email: '',
    password: '',
    full_name: '',
    branch_id: '1', // Default to the first branch
    role_id: '3',   // Default to Cashier
  });
  const [formErrors, setFormErrors] = useState<Record<string, string>>({});

  // ============================================
  // API FUNCTIONS
  // ============================================
  const fetchUsers = async () => {
    setIsLoading(true);
    try {
      // This is the LIVE API call
      const response = await apiClient.get('/humanresources/users');
      setUsers(response.data);
    } catch (error) {
      console.error('Error fetching users:', error);
      // TODO: Handle API error (e.g., show notification)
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
    setIsModalOpen(true);
  };

  const handleCloseModal = () => {
    setIsModalOpen(false);
    setNewUser({ username: '', email: '', password: '', full_name: '', branch_id: '1', role_id: '3' });
    setFormErrors({});
  };

  const handleFormSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setFormErrors({}); // Clear previous errors

    try {
      const response = await apiClient.post('/humanresources/users', newUser);
      // Add the new user to the top of the list and close the modal
      setUsers([response.data, ...users]);
      handleCloseModal();
      // TODO: Show a success notification
    } catch (error: any) {
      if (error.response && error.response.status === 422) {
        // Handle validation errors from Laravel
        setFormErrors(error.response.data);
      } else {
        console.error('An unexpected error occurred:', error);
        // TODO: Show a generic error notification
      }
    }
  };

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) => {
    const { name, value } = e.target;
    setNewUser(prev => ({ ...prev, [name]: value }));
  };

  // ============================================
  // HELPER FUNCTIONS
  // ============================================
  const getRoleName = (roles: User['roles']) => {
    if (roles && roles.length > 0) {
      return roles.map(role => role.name).join(', '); // Join multiple roles with a comma
    }
    return 'No Role';
  };

  const getRoleColor = (roles: User['roles']) => {
    const roleName = roles && roles.length > 0 ? roles[0].name.toLowerCase() : '';
    switch (roleName) {
      case 'admin':
        return 'text-[#5B21B6] bg-purple-50';
      case 'manager':
        return 'text-blue-600 bg-blue-50';
      case 'cashier':
        return 'text-[#10B981] bg-green-50';
      default:
        return 'text-gray-600 bg-gray-100';
    }
  };

  // Filter users based on search term
  const filteredUsers = users.filter(
    (user) =>
      user.username.toLowerCase().includes(searchTerm.toLowerCase()) ||
      user.full_name.toLowerCase().includes(searchTerm.toLowerCase())
  );

  // Calculate KPI metrics
  const totalUsers = users.length;
  const activeUsers = users.filter((u) => u.is_active === 1).length;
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
                            <span className="text-sm">{user.full_name.charAt(0)}</span>
                          </div>
                          <span className="text-gray-900">{user.username}</span>
                        </div>
                      </td>

                      {/* Full Name */}
                      <td className="px-6 py-4 text-gray-900">{user.full_name}</td>

                      {/* Role */}
                      <td className="px-6 py-4">
                        <span className={`inline-flex items-center px-3 py-1 rounded-lg ${getRoleColor(user.roles)}`}>
                          {getRoleName(user.roles)}
                        </span>
                      </td>

                      {/* Status */}
                      <td className="px-6 py-4">
                        {user.is_active === 1 ? (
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
                        <span>{user.full_name.charAt(0)}</span>
                      </div>
                      <div className="flex-1 min-w-0">
                        <div className="text-gray-900">{user.full_name}</div>
                        <div className="text-sm text-gray-500">@{user.username}</div>
                      </div>
                    </div>
                  </div>

                  {/* Info Grid */}
                  <div className="space-y-3 mb-3">
                    {/* Role */}
                    <div>
                      <div className="text-xs text-gray-500 mb-1">الدور</div>
                      <span className={`inline-flex items-center px-3 py-1 rounded-lg ${getRoleColor(user.roles)}`}>
                        {getRoleName(user.roles)}
                      </span>
                    </div>

                    {/* Status */}
                    <div>
                      <div className="text-xs text-gray-500 mb-1">الحالة</div>
                      {user.is_active === 1 ? (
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

      {/* Add User Modal */}
      {isModalOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center">
          <div
            className="absolute inset-0 bg-black/40 backdrop-blur-sm"
            onClick={handleCloseModal}
            aria-hidden="true"
          />

          <div className="relative w-full max-w-lg p-8 overflow-y-auto bg-white shadow-2xl rounded-2xl" dir="rtl">
            <button
              type="button"
              onClick={handleCloseModal}
              className="absolute text-gray-400 transition-colors top-4 left-4 hover:text-gray-600"
              aria-label="إغلاق"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="1.5"
                className="w-5 h-5"
              >
                <path strokeLinecap="round" strokeLinejoin="round" d="M6 18 18 6M6 6l12 12" />
              </svg>
            </button>

            <h2 className="mb-2 text-2xl font-bold text-gray-800">إضافة مستخدم جديد</h2>
            <p className="mb-6 text-sm text-gray-500">
              قم بملء المعلومات التالية لإنشاء حساب مستخدم جديد وتعيين صلاحياته.
            </p>

            <form onSubmit={handleFormSubmit} className="space-y-5">
              <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div className="sm:col-span-2">
                  <label className="block mb-1 text-sm font-medium text-gray-700">اسم المستخدم</label>
                  <input
                    type="text"
                    name="username"
                    value={newUser.username}
                    onChange={handleInputChange}
                    className="w-full transition-all border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-[#5B21B6] focus:border-transparent"
                  />
                  {formErrors.username && <p className="mt-1 text-xs text-red-500">{formErrors.username}</p>}
                </div>

                <div>
                  <label className="block mb-1 text-sm font-medium text-gray-700">الاسم الكامل</label>
                  <input
                    type="text"
                    name="full_name"
                    value={newUser.full_name}
                    onChange={handleInputChange}
                    className="w-full transition-all border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-[#5B21B6] focus:border-transparent"
                  />
                  {formErrors.full_name && <p className="mt-1 text-xs text-red-500">{formErrors.full_name}</p>}
                </div>

                <div>
                  <label className="block mb-1 text-sm font-medium text-gray-700">البريد الإلكتروني</label>
                  <input
                    type="email"
                    name="email"
                    value={newUser.email}
                    onChange={handleInputChange}
                    className="w-full transition-all border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-[#5B21B6] focus:border-transparent"
                  />
                  {formErrors.email && <p className="mt-1 text-xs text-red-500">{formErrors.email}</p>}
                </div>

                <div>
                  <label className="block mb-1 text-sm font-medium text-gray-700">كلمة المرور</label>
                  <input
                    type="password"
                    name="password"
                    value={newUser.password}
                    onChange={handleInputChange}
                    className="w-full transition-all border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-[#5B21B6] focus:border-transparent"
                  />
                  {formErrors.password && <p className="mt-1 text-xs text-red-500">{formErrors.password}</p>}
                </div>

                <div>
                  <label className="block mb-1 text-sm font-medium text-gray-700">الفرع</label>
                  <select
                    name="branch_id"
                    value={newUser.branch_id}
                    onChange={handleInputChange}
                    className="w-full transition-all border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-[#5B21B6] focus:border-transparent"
                  >
                    <option value="1">الفرع الرئيسي</option>
                    <option value="2">فرع المبيعات</option>
                    <option value="3">فرع المخزون</option>
                  </select>
                  {formErrors.branch_id && <p className="mt-1 text-xs text-red-500">{formErrors.branch_id}</p>}
                </div>

                <div>
                  <label className="block mb-1 text-sm font-medium text-gray-700">الدور</label>
                  <select
                    name="role_id"
                    value={newUser.role_id}
                    onChange={handleInputChange}
                    className="w-full transition-all border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-[#5B21B6] focus:border-transparent"
                  >
                    <option value="1">المشرف العام</option>
                    <option value="2">المدير</option>
                    <option value="3">أمين الصندوق</option>
                    <option value="4">المخزون</option>
                    <option value="5">المبيعات</option>
                  </select>
                  {formErrors.role_id && <p className="mt-1 text-xs text-red-500">{formErrors.role_id}</p>}
                </div>
              </div>

              <div className="flex items-center justify-between gap-3 pt-4 border-t border-gray-200">
                <div className="text-xs text-gray-500">
                  سيتم إرسال بريد ترحيبي للمستخدم تلقائياً بعد الحفظ.
                </div>
                <div className="flex items-center gap-3">
                  <button
                    type="button"
                    onClick={handleCloseModal}
                    className="px-4 py-2 text-sm font-medium text-gray-700 transition-colors bg-gray-100 rounded-lg hover:bg-gray-200"
                  >
                    إلغاء
                  </button>
                  <button
                    type="submit"
                    className="px-4 py-2 text-sm font-medium text-white transition-colors rounded-lg bg-[#5B21B6] hover:bg-[#4C1D95]"
                  >
                    حفظ المستخدم
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default UsersRoles;

