import { get, post, put, del } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';
import type { User } from '@/shared/types/models.types';

export interface UsersListParams {
  page?: number;
  per_page?: number;
  role?: string;
  branch_id?: string;
  is_active?: boolean;
  search?: string;
}

export interface CreateUserData {
  username: string;
  email: string;
  password: string;
  full_name: string;
  phone?: string;
  branch_id?: string;
  warehouse_id?: string;
  roles?: string[];
  permissions?: string[];
  is_active?: boolean;
}

export interface UpdateUserData {
  username?: string;
  email?: string;
  full_name?: string;
  phone?: string;
  branch_id?: string;
  warehouse_id?: string;
  is_active?: boolean;
  password?: string;
}

export interface PaginatedUsersResponse {
  items: User[];
  pagination: {
    current_page: number;
    per_page: number;
    total: number;
    last_page: number;
    from: number;
    to: number;
    has_more_pages: boolean;
  };
}

// Get users list with pagination and filters
export const getUsers = async (params: UsersListParams = {}): Promise<PaginatedUsersResponse> => {
  const response = await get(API_ENDPOINTS.USERS.INDEX, { params });
  return response.data;
};

// Get single user
export const getUser = async (id: string): Promise<User> => {
  const response = await get(API_ENDPOINTS.USERS.SHOW(id));
  return response.data;
};

// Create new user
export const createUser = async (data: CreateUserData): Promise<User> => {
  const response = await post(API_ENDPOINTS.USERS.CREATE, data);
  return response.data;
};

// Update user
export const updateUser = async (id: string, data: UpdateUserData): Promise<User> => {
  const response = await put(API_ENDPOINTS.USERS.UPDATE(id), data);
  return response.data;
};

// Delete user
export const deleteUser = async (id: string): Promise<void> => {
  await del(API_ENDPOINTS.USERS.DELETE(id));
};

// Assign roles to user
export const assignUserRoles = async (userId: string, roles: string[]): Promise<User> => {
  const response = await post(API_ENDPOINTS.USERS.UPDATE(userId) + '/assign-roles', { roles });
  return response.data;
};

// Remove role from user
export const removeUserRole = async (userId: string, roleId: string): Promise<User> => {
  const response = await del(API_ENDPOINTS.USERS.UPDATE(userId) + '/roles/' + roleId);
  return response.data;
};

// Assign permissions to user
export const assignUserPermissions = async (userId: string, permissions: string[]): Promise<User> => {
  const response = await post(API_ENDPOINTS.USERS.UPDATE(userId) + '/assign-permissions', { permissions });
  return response.data;
};

// Toggle user active status
export const toggleUserStatus = async (userId: string): Promise<User> => {
  const response = await put(API_ENDPOINTS.USERS.UPDATE(userId) + '/toggle-active', {});
  return response.data;
};

// Send password reset link
export const sendPasswordReset = async (userId: string): Promise<void> => {
  await post(API_ENDPOINTS.USERS.UPDATE(userId) + '/send-password-reset', {});
};

// Get user activity log
export const getUserActivity = async (userId: string, page: number = 1): Promise<any> => {
  const response = await get(API_ENDPOINTS.USERS.UPDATE(userId) + '/activity', {
    params: { page, per_page: 20 }
  });
  return response.data;
};