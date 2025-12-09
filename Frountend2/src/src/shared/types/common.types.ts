// ============================================
// COMMON TYPES
// ============================================

// Pagination
export interface PaginationMeta {
  current_page: number;
  from: number;
  last_page: number;
  per_page: number;
  to: number;
  total: number;
}

export interface PaginatedResponse<T> {
  data: T[];
  meta: PaginationMeta;
  links?: {
    first: string;
    last: string;
    prev: string | null;
    next: string | null;
  };
}

// API Response
export interface ApiResponse<T = any> {
  data: T;
  message?: string;
  status: number;
}

// Error Response
export interface ApiErrorResponse {
  message: string;
  errors?: Record<string, string[]>;
  status: number;
}

// ID Types
export type ID = string | number;

// Status Types
export type Status = 'active' | 'inactive' | 'pending' | 'cancelled' | 'completed';

// Date Range
export interface DateRange {
  from: string;
  to: string;
}

// Filter Options
export interface FilterOptions {
  search?: string;
  status?: Status;
  page?: number;
  per_page?: number;
  sort_by?: string;
  sort_order?: 'asc' | 'desc';
  date_from?: string;
  date_to?: string;
}

// Select Option
export interface SelectOption {
  value: string;
  label: string;
  disabled?: boolean;
}

// Money/Currency
export interface Money {
  amount: number;
  currency: string;
}

// Address
export interface Address {
  street?: string;
  city?: string;
  state?: string;
  country?: string;
  postal_code?: string;
}

// Audit Fields
export interface AuditFields {
  created_at: string;
  updated_at: string;
  created_by?: ID;
  updated_by?: ID;
}

// Soft Delete
export interface SoftDelete {
  deleted_at: string | null;
  deleted_by?: ID;
}
