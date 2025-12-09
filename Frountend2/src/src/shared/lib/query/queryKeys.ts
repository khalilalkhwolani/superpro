// ============================================
// QUERY KEYS FACTORY
// ============================================
// Organized query keys for better cache management
// Following TanStack Query best practices

export const queryKeys = {
  // ============================================
  // AUTH
  // ============================================
  auth: {
    all: ['auth'] as const,
    me: () => [...queryKeys.auth.all, 'me'] as const,
    permissions: () => [...queryKeys.auth.all, 'permissions'] as const,
  },

  // ============================================
  // INVENTORY
  // ============================================
  inventory: {
    all: ['inventory'] as const,
    
    // Products
    products: {
      all: () => [...queryKeys.inventory.all, 'products'] as const,
      lists: () => [...queryKeys.inventory.products.all(), 'list'] as const,
      list: (filters: any) => [...queryKeys.inventory.products.lists(), filters] as const,
      details: () => [...queryKeys.inventory.products.all(), 'detail'] as const,
      detail: (id: string) => [...queryKeys.inventory.products.details(), id] as const,
      lowStock: () => [...queryKeys.inventory.products.all(), 'low-stock'] as const,
    },
    
    // Stocktakes
    stocktakes: {
      all: () => [...queryKeys.inventory.all, 'stocktakes'] as const,
      lists: () => [...queryKeys.inventory.stocktakes.all(), 'list'] as const,
      list: (filters: any) => [...queryKeys.inventory.stocktakes.lists(), filters] as const,
      detail: (id: string) => [...queryKeys.inventory.stocktakes.all(), id] as const,
    },
    
    // Adjustments
    adjustments: {
      all: () => [...queryKeys.inventory.all, 'adjustments'] as const,
      list: (filters: any) => [...queryKeys.inventory.adjustments.all(), filters] as const,
    },
    
    // Transfers
    transfers: {
      all: () => [...queryKeys.inventory.all, 'transfers'] as const,
      list: (filters: any) => [...queryKeys.inventory.transfers.all(), filters] as const,
      detail: (id: string) => [...queryKeys.inventory.transfers.all(), id] as const,
    },
  },

  // ============================================
  // SALES
  // ============================================
  sales: {
    all: ['sales'] as const,
    lists: () => [...queryKeys.sales.all, 'list'] as const,
    list: (filters: any) => [...queryKeys.sales.lists(), filters] as const,
    detail: (id: string) => [...queryKeys.sales.all, id] as const,
    statistics: () => [...queryKeys.sales.all, 'statistics'] as const,
  },

  // ============================================
  // PURCHASES
  // ============================================
  purchases: {
    all: ['purchases'] as const,
    lists: () => [...queryKeys.purchases.all, 'list'] as const,
    list: (filters: any) => [...queryKeys.purchases.lists(), filters] as const,
    detail: (id: string) => [...queryKeys.purchases.all, id] as const,
  },

  // ============================================
  // CUSTOMERS
  // ============================================
  customers: {
    all: ['customers'] as const,
    lists: () => [...queryKeys.customers.all, 'list'] as const,
    list: (filters: any) => [...queryKeys.customers.lists(), filters] as const,
    detail: (id: string) => [...queryKeys.customers.all, id] as const,
    statistics: () => [...queryKeys.customers.all, 'statistics'] as const,
  },

  // ============================================
  // SUPPLIERS
  // ============================================
  suppliers: {
    all: ['suppliers'] as const,
    lists: () => [...queryKeys.suppliers.all, 'list'] as const,
    list: (filters: any) => [...queryKeys.suppliers.lists(), filters] as const,
    detail: (id: string) => [...queryKeys.suppliers.all, id] as const,
  },

  // ============================================
  // RECEIVABLES (DEBT)
  // ============================================
  receivables: {
    all: ['receivables'] as const,
    dashboard: () => [...queryKeys.receivables.all, 'dashboard'] as const,
    lists: () => [...queryKeys.receivables.all, 'list'] as const,
    list: (filters: any) => [...queryKeys.receivables.lists(), filters] as const,
    overdue: () => [...queryKeys.receivables.all, 'overdue'] as const,
  },

  // ============================================
  // ACCOUNTING
  // ============================================
  accounting: {
    all: ['accounting'] as const,
    
    chartOfAccounts: {
      all: () => [...queryKeys.accounting.all, 'chart-of-accounts'] as const,
      list: () => [...queryKeys.accounting.chartOfAccounts.all(), 'list'] as const,
    },
    
    journalEntries: {
      all: () => [...queryKeys.accounting.all, 'journal-entries'] as const,
      list: (filters: any) => [...queryKeys.accounting.journalEntries.all(), filters] as const,
    },
    
    vouchers: {
      all: () => [...queryKeys.accounting.all, 'vouchers'] as const,
      list: (filters: any) => [...queryKeys.accounting.vouchers.all(), filters] as const,
    },
  },

  // ============================================
  // TREASURY
  // ============================================
  treasury: {
    all: ['treasury'] as const,
    accounts: () => [...queryKeys.treasury.all, 'accounts'] as const,
    balance: () => [...queryKeys.treasury.all, 'balance'] as const,
    transactions: (filters: any) => [...queryKeys.treasury.all, 'transactions', filters] as const,
  },

  // ============================================
  // EMPLOYEES
  // ============================================
  employees: {
    all: ['employees'] as const,
    lists: () => [...queryKeys.employees.all, 'list'] as const,
    list: (filters: any) => [...queryKeys.employees.lists(), filters] as const,
    detail: (id: string) => [...queryKeys.employees.all, id] as const,
  },

  // ============================================
  // USERS & ROLES
  // ============================================
  users: {
    all: ['users'] as const,
    list: (filters: any) => [...queryKeys.users.all, filters] as const,
    detail: (id: string) => [...queryKeys.users.all, id] as const,
  },

  roles: {
    all: ['roles'] as const,
    list: () => [...queryKeys.roles.all, 'list'] as const,
    permissions: () => [...queryKeys.roles.all, 'permissions'] as const,
  },

  // ============================================
  // REPORTS
  // ============================================
  reports: {
    all: ['reports'] as const,
    salesProfit: (filters: any) => [...queryKeys.reports.all, 'sales-profit', filters] as const,
    inventory: (filters: any) => [...queryKeys.reports.all, 'inventory', filters] as const,
    endOfDay: (date: string) => [...queryKeys.reports.all, 'end-of-day', date] as const,
    customer: (filters: any) => [...queryKeys.reports.all, 'customer', filters] as const,
  },

  // ============================================
  // DASHBOARD
  // ============================================
  dashboard: {
    all: ['dashboard'] as const,
    manager: () => [...queryKeys.dashboard.all, 'manager'] as const,
    cashier: () => [...queryKeys.dashboard.all, 'cashier'] as const,
    statistics: () => [...queryKeys.dashboard.all, 'statistics'] as const,
  },

  // ============================================
  // SETTINGS
  // ============================================
  settings: {
    all: ['settings'] as const,
    system: () => [...queryKeys.settings.all, 'system'] as const,
    company: () => [...queryKeys.settings.all, 'company'] as const,
    branches: () => [...queryKeys.settings.all, 'branches'] as const,
    taxes: () => [...queryKeys.settings.all, 'taxes'] as const,
  },

  // ============================================
  // NOTIFICATIONS
  // ============================================
  notifications: {
    all: ['notifications'] as const,
    unread: () => [...queryKeys.notifications.all, 'unread'] as const,
  },
} as const;

// Type helpers
export type QueryKeys = typeof queryKeys;
