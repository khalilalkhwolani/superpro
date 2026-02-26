import type { AuditFields } from './common.types';
import type { ID } from './common.types';
import type { Status } from './common.types';
import type { Address } from './common.types';
// ============================================
// DOMAIN MODELS
// ============================================

// User
export interface User extends AuditFields {
  id: ID;
  name: string;
  full_name?: string; // From backend API
  email: string;
  username: string;
  phone?: string;
  avatar?: string;
  role?: Role; // Single role for backward compatibility
  role_id?: ID;
  roles?: Role[]; // Array of roles
  permissions?: Permission[]; // Direct permissions
  branch_id?: ID;
  branch?: Branch;
  warehouse?: any; // TODO: Define warehouse type
  user_profile?: any; // TODO: Define user profile type
  is_active: boolean;
  last_login_at?: string;
}

// Role
export interface Role {
  id: ID;
  name: string;
  display_name: string;
  description?: string;
  permissions: Permission[];
}

// Permission
export interface Permission {
  id: ID;
  name: string;
  display_name: string;
  module: string;
}

// Product
export interface Product extends AuditFields {
  id: ID;
  name: string;
  name_ar: string;
  sku: string;
  barcode?: string;
  description?: string;
  category_id: ID;
  category?: Category;
  brand?: string;
  unit: string;
  cost_price: number;
  selling_price: number;
  tax_rate: number;
  stock: number;
  min_stock: number;
  max_stock: number;
  image?: string;
  is_active: boolean;
}

// Category
export interface Category {
  id: ID;
  name: string;
  name_ar: string;
  parent_id?: ID;
  description?: string;
  image?: string;
}

// Customer
export interface Customer extends AuditFields {
  id: ID;
  name: string;
  phone: string;
  email?: string;
  address?: Address;
  type: 'individual' | 'company';
  credit_limit: number;
  balance: number;
  loyalty_points: number;
  is_active: boolean;
}

// Supplier
export interface Supplier extends AuditFields {
  id: ID;
  company_name: string;
  contact_person: string;
  phone: string;
  email?: string;
  address?: Address;
  tax_number?: string;
  balance: number;
  is_active: boolean;
}

// Sale
export interface Sale extends AuditFields {
  id: ID;
  invoice_number: string;
  customer_id?: ID;
  customer?: Customer;
  branch_id: ID;
  cashier_id: ID;
  cashier?: User;
  sale_date: string;
  subtotal: number;
  discount: number;
  tax: number;
  total: number;
  payment_method: 'cash' | 'card' | 'credit';
  payment_status: 'paid' | 'partial' | 'unpaid';
  status: Status;
  items: SaleItem[];
  notes?: string;
}

// Sale Item
export interface SaleItem {
  id: ID;
  sale_id: ID;
  product_id: ID;
  product?: Product;
  quantity: number;
  price: number;
  discount: number;
  tax: number;
  total: number;
}

// Purchase
export interface Purchase extends AuditFields {
  id: ID;
  invoice_number: string;
  supplier_invoice_number?: string;
  supplier_id: ID;
  supplier?: Supplier;
  branch_id: ID;
  purchase_date: string;
  subtotal: number;
  discount: number;
  tax: number;
  total: number;
  payment_status: 'paid' | 'partial' | 'unpaid';
  status: Status;
  items: PurchaseItem[];
  notes?: string;
}

// Purchase Item
export interface PurchaseItem {
  id: ID;
  purchase_id: ID;
  product_id: ID;
  product?: Product;
  quantity: number;
  cost_price: number;
  total: number;
}

// Branch
export interface Branch extends AuditFields {
  id: ID;
  name: string;
  code: string;
  address?: Address;
  phone?: string;
  manager_id?: ID;
  is_active: boolean;
}

// Expense
export interface Expense extends AuditFields {
  id: ID;
  expense_number: string;
  category: string;
  amount: number;
  expense_date: string;
  description?: string;
  paid_from: 'cash' | 'bank';
  status: Status;
  receipt_image?: string;
}

// Stocktake
export interface Stocktake extends AuditFields {
  id: ID;
  stocktake_number: string;
  name: string;
  branch_id: ID;
  status: 'draft' | 'in_progress' | 'completed' | 'cancelled';
  started_at?: string;
  completed_at?: string;
  items?: StocktakeItem[];
}

// Stocktake Item
export interface StocktakeItem {
  id: ID;
  stocktake_id: ID;
  product_id: ID;
  product?: Product;
  expected_quantity: number;
  actual_quantity?: number;
  difference?: number;
  notes?: string;
}

// Account (Chart of Accounts)
export interface Account extends AuditFields {
  id: ID;
  code: string;
  name: string;
  name_ar: string;
  type: 'asset' | 'liability' | 'equity' | 'revenue' | 'expense';
  parent_id?: ID;
  parent?: Account;
  balance: number;
  is_active: boolean;
}

// Journal Entry
export interface JournalEntry extends AuditFields {
  id: ID;
  entry_number: string;
  entry_date: string;
  description: string;
  reference?: string;
  status: 'draft' | 'posted';
  lines: JournalEntryLine[];
}

// Journal Entry Line
export interface JournalEntryLine {
  id: ID;
  journal_entry_id: ID;
  account_id: ID;
  account?: Account;
  debit: number;
  credit: number;
  description?: string;
}

// Voucher
export interface Voucher extends AuditFields {
  id: ID;
  voucher_number: string;
  type: 'receipt' | 'payment';
  voucher_date: string;
  amount: number;
  payment_method: 'cash' | 'bank' | 'check';
  account_id: ID;
  account?: Account;
  reference?: string;
  description?: string;
  status: Status;
}

// Promotion
export interface Promotion extends AuditFields {
  id: ID;
  name: string;
  type: 'percentage' | 'fixed' | 'buy_x_get_y';
  value: number;
  start_date: string;
  end_date: string;
  min_purchase?: number;
  max_discount?: number;
  applicable_products?: ID[];
  is_active: boolean;
}

// Marketing Campaign
export interface Campaign extends AuditFields {
  id: ID;
  name: string;
  type: 'sms' | 'email' | 'whatsapp';
  target_audience: 'all' | 'active' | 'inactive' | 'vip';
  message: string;
  scheduled_at?: string;
  sent_at?: string;
  status: 'draft' | 'scheduled' | 'sent' | 'failed';
  recipients_count?: number;
}

// Notification
export interface Notification extends AuditFields {
  id: ID;
  user_id: ID;
  type: string;
  title: string;
  message: string;
  data?: any;
  read_at?: string;
  is_read: boolean;
}

