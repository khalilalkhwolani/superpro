// Frontend/src/domains/core/types/core.types.ts

export interface Branch {
    id: number;
    code: string;
    name: string;
    address?: string;
    phone?: string;
    email?: string;
    is_active: boolean;
    created_at: string;
    updated_at: string;
}

export interface CreateBranchDto {
    code: string;
    name: string;
    address?: string;
    phone?: string;
    email?: string;
    is_active?: boolean;
}

export interface User {
    id: number;
    username: string;
    email: string;
    full_name: string;
    branch_id?: number;
    is_active: boolean;
}

export interface DashboardData {
    sales: {
        today_sales: number;
        monthly_sales: number;
        invoices_count: number;
    };
    inventory: {
        low_stock_items: number;
        total_products: number;
    };
    purchasing: {
        pending_orders: number;
    };
    finance: {
        cash_balance: number;
        receivables: number;
    };
}
