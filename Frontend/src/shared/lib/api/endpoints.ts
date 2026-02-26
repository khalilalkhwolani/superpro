// ============================================
// API ENDPOINTS CONFIGURATION
// ============================================
// يتوافق مع Laravel DDD Bounded Contexts

export const API_ENDPOINTS = {
  // ============================================
  // AUTH CONTEXT
  // ============================================
  AUTH: {
    LOGIN: '/login',
    LOGOUT: '/humanresources/logout',
    REFRESH: '/humanresources/refresh-token',
    ME: '/humanresources/me',
    REGISTER: '/register',
    FORGOT_PASSWORD: '/auth/forgot-password',
    RESET_PASSWORD: '/auth/reset-password',
  },

  // ============================================
  // POS CONTEXT
  // ============================================
  POS: {
    PRODUCTS: '/pos/products',
    SEARCH_PRODUCTS: '/pos/products/search',
    CREATE_SALE: '/pos/sales',
    CATEGORIES: '/pos/categories',
    BRANDS: '/pos/brands',
    PRINT_RECEIPT: (saleId: string) => `/pos/sales/${saleId}/receipt`,
  },

  // ============================================
  // SALES CONTEXT
  // ============================================
  SALES: {
    INDEX: '/sales',
    SHOW: (id: string) => `/sales/${id}`,
    CREATE: '/sales',
    UPDATE: (id: string) => `/sales/${id}`,
    DELETE: (id: string) => `/sales/${id}`,
    STATISTICS: '/sales/statistics',
    BY_DATE_RANGE: '/sales/by-date-range',
    INVOICE: (id: string) => `/sales/${id}/invoice`,
  },

  // ============================================
  // INVENTORY CONTEXT
  // ============================================
  INVENTORY: {
    // Products
    PRODUCTS: {
      INDEX: '/inventory/products',
      SHOW: (id: string) => `/inventory/products/${id}`,
      CREATE: '/inventory/products',
      UPDATE: (id: string) => `/inventory/products/${id}`,
      DELETE: (id: string) => `/inventory/products/${id}`,
      SEARCH: '/inventory/products/search',
      LOW_STOCK: '/inventory/products/low-stock',
      IMPORT: '/inventory/products/import',
      EXPORT: '/inventory/products/export',
    },

    // Stocktake
    STOCKTAKE: {
      INDEX: '/inventory/stocktakes',
      SHOW: (id: string) => `/inventory/stocktakes/${id}`,
      CREATE: '/inventory/stocktakes',
      START: (id: string) => `/inventory/stocktakes/${id}/start`,
      EXECUTE: (id: string) => `/inventory/stocktakes/${id}/execute`,
      COMPLETE: (id: string) => `/inventory/stocktakes/${id}/complete`,
      CANCEL: (id: string) => `/inventory/stocktakes/${id}/cancel`,
    },

    // Stock Adjustments
    ADJUSTMENTS: {
      INDEX: '/inventory/adjustments',
      SHOW: (id: string) => `/inventory/adjustments/${id}`,
      CREATE: '/inventory/adjustments',
      APPROVE: (id: string) => `/inventory/adjustments/${id}/approve`,
    },

    // Stock Transfers
    TRANSFERS: {
      INDEX: '/inventory/transfers',
      SHOW: (id: string) => `/inventory/transfers/${id}`,
      CREATE: '/inventory/transfers',
      UPDATE: (id: string) => `/inventory/transfers/${id}`,
      APPROVE: (id: string) => `/inventory/transfers/${id}/approve`,
      REJECT: (id: string) => `/inventory/transfers/${id}/reject`,
    },

    // Categories
    CATEGORIES: {
      INDEX: '/inventory/categories',
      CREATE: '/inventory/categories',
      UPDATE: (id: string) => `/inventory/categories/${id}`,
      DELETE: (id: string) => `/inventory/categories/${id}`,
    },

    // Units
    UNITS: {
      INDEX: '/inventory/units',
      CREATE: '/inventory/units',
      UPDATE: (id: string) => `/inventory/units/${id}`,
      DELETE: (id: string) => `/inventory/units/${id}`,
    },
  },

  // ============================================
  // FINANCE
  // ============================================
  FINANCE: {
    SESSIONS: {
      INDEX: '/finance/cashier-sessions',
      CREATE: '/finance/cashier-sessions',
      CURRENT: '/finance/cashier-sessions/current',
      CLOSE: (id: string) => `/finance/cashier-sessions/${id}/close`,
      SUMMARY: (id: string) => `/finance/cashier-sessions/${id}/summary`,
      SHOW: (id: string) => `/finance/cashier-sessions/${id}`,
    },
  },

  // ============================================
  // PURCHASING CONTEXT
  // ============================================
  PURCHASES: {
    // Purchase Invoices
    INVOICES: {
      INDEX: '/purchasing/purchase-invoices',
      SHOW: (id: string) => `/purchasing/purchase-invoices/${id}`,
      CREATE: '/purchasing/purchase-invoices',
      UPDATE: (id: string) => `/purchasing/purchase-invoices/${id}`,
      DELETE: (id: string) => `/purchasing/purchase-invoices/${id}`,
    },

    // Purchase Orders
    ORDERS: {
      INDEX: '/purchasing/purchase-orders',
      SHOW: (id: string) => `/purchasing/purchase-orders/${id}`,
      CREATE: '/purchasing/purchase-orders',
      UPDATE: (id: string) => `/purchasing/purchase-orders/${id}`,
      DELETE: (id: string) => `/purchasing/purchase-orders/${id}`,
      ADD_ITEM: (id: string) => `/purchasing/purchase-orders/${id}/items`,
    },

    // Goods Receipts
    RECEIPTS: {
      INDEX: '/purchasing/goods-receipts',
      SHOW: (id: string) => `/purchasing/goods-receipts/${id}`,
      CREATE: '/purchasing/goods-receipts',
      UPDATE: (id: string) => `/purchasing/goods-receipts/${id}`,
      DELETE: (id: string) => `/purchasing/goods-receipts/${id}`,
    },

    // Purchase Returns
    RETURNS: {
      CREATE: '/purchasing/purchase-returns',
    },

    // Supplier Payments
    PAYMENTS: {
      CREATE: '/purchasing/supplier-payments',
    },

    // Suppliers
    SUPPLIERS: {
      INDEX: '/purchasing/suppliers',
      SHOW: (id: string) => `/purchasing/suppliers/${id}`,
      CREATE: '/purchasing/suppliers',
      UPDATE: (id: string) => `/purchasing/suppliers/${id}`,
      DELETE: (id: string) => `/purchasing/suppliers/${id}`,
    },
  },

  // ============================================
  // CUSTOMER CONTEXT
  // ============================================
  CUSTOMERS: {
    INDEX: '/customers',
    SHOW: (id: string) => `/customers/${id}`,
    CREATE: '/customers',
    UPDATE: (id: string) => `/customers/${id}`,
    DELETE: (id: string) => `/customers/${id}`,
    SEARCH: '/customers/search',
    STATISTICS: '/customers/statistics',
    TRANSACTIONS: (id: string) => `/customers/${id}/transactions`,
  },

  // ============================================
  // RECEIVABLES CONTEXT
  // ============================================
  RECEIVABLES: {
    DASHBOARD: '/receivables/dashboard',
    INDEX: '/receivables',
    OVERDUE: '/receivables/overdue',
    COLLECT: (id: string) => `/receivables/${id}/collect`,
    SEND_REMINDER: (id: string) => `/receivables/${id}/send-reminder`,
    AUTOMATION_SETTINGS: '/receivables/automation/settings',
  },

  // ============================================
  // ACCOUNTING CONTEXT
  // ============================================
  ACCOUNTING: {
    // Chart of Accounts
    CHART_OF_ACCOUNTS: {
      INDEX: '/accounting/chart-of-accounts',
      SHOW: (id: string) => `/accounting/chart-of-accounts/${id}`,
      CREATE: '/accounting/chart-of-accounts',
      UPDATE: (id: string) => `/accounting/chart-of-accounts/${id}`,
      DELETE: (id: string) => `/accounting/chart-of-accounts/${id}`,
    },

    // Journal Entries
    JOURNAL_ENTRIES: {
      INDEX: '/accounting/journal-entries',
      SHOW: (id: string) => `/accounting/journal-entries/${id}`,
      CREATE: '/accounting/journal-entries',
      POST: (id: string) => `/accounting/journal-entries/${id}/post`,
    },

    // Vouchers
    VOUCHERS: {
      INDEX: '/accounting/vouchers',
      SHOW: (id: string) => `/accounting/vouchers/${id}`,
      CREATE: '/accounting/vouchers',
      RECEIPT: '/accounting/vouchers/receipt',
      PAYMENT: '/accounting/vouchers/payment',
    },

    // Financial Reports
    REPORTS: {
      TRIAL_BALANCE: '/accounting/reports/trial-balance',
      INCOME_STATEMENT: '/accounting/reports/income-statement',
      BALANCE_SHEET: '/accounting/reports/balance-sheet',
      CASH_FLOW: '/accounting/reports/cash-flow',
      GENERAL_LEDGER: '/accounting/reports/general-ledger',
    },
  },

  // ============================================
  // TREASURY CONTEXT
  // ============================================
  TREASURY: {
    ACCOUNTS: '/treasury/accounts',
    BALANCE: '/treasury/balance',
    TRANSACTIONS: '/treasury/transactions',
    DEPOSIT: '/treasury/deposit',
    WITHDRAW: '/treasury/withdraw',
    TRANSFER: '/treasury/transfer',
  },

  // ============================================
  // EXPENSES CONTEXT
  // ============================================
  EXPENSES: {
    INDEX: '/expenses',
    SHOW: (id: string) => `/expenses/${id}`,
    CREATE: '/expenses',
    UPDATE: (id: string) => `/expenses/${id}`,
    DELETE: (id: string) => `/expenses/${id}`,
    CATEGORIES: '/expenses/categories',
  },

  // ============================================
  // EMPLOYEES CONTEXT
  // ============================================
  EMPLOYEES: {
    INDEX: '/employees',
    SHOW: (id: string) => `/employees/${id}`,
    CREATE: '/employees',
    UPDATE: (id: string) => `/employees/${id}`,
    DELETE: (id: string) => `/employees/${id}`,
    ACTIVATE: (id: string) => `/employees/${id}/activate`,
    DEACTIVATE: (id: string) => `/employees/${id}/deactivate`,
  },

  // ============================================
  // USERS & ROLES CONTEXT
  // ============================================
  USERS: {
    INDEX: '/humanresources/users',
    SHOW: (id: string) => `/humanresources/users/${id}`,
    CREATE: '/humanresources/users',
    UPDATE: (id: string) => `/humanresources/users/${id}`,
    DELETE: (id: string) => `/humanresources/users/${id}`,
    CHANGE_PASSWORD: (id: string) => `/humanresources/users/${id}/change-password`,
  },

  ROLES: {
    INDEX: '/roles',
    SHOW: (id: string) => `/roles/${id}`,
    CREATE: '/roles',
    UPDATE: (id: string) => `/roles/${id}`,
    DELETE: (id: string) => `/roles/${id}`,
    PERMISSIONS: '/roles/permissions',
  },

  // ============================================
  // PROMOTIONS CONTEXT
  // ============================================
  PROMOTIONS: {
    INDEX: '/promotions',
    SHOW: (id: string) => `/promotions/${id}`,
    CREATE: '/promotions',
    UPDATE: (id: string) => `/promotions/${id}`,
    DELETE: (id: string) => `/promotions/${id}`,
    ACTIVATE: (id: string) => `/promotions/${id}/activate`,
    DEACTIVATE: (id: string) => `/promotions/${id}/deactivate`,
  },

  // ============================================
  // MARKETING CONTEXT
  // ============================================
  MARKETING: {
    CAMPAIGNS: {
      INDEX: '/marketing/campaigns',
      SHOW: (id: string) => `/marketing/campaigns/${id}`,
      CREATE: '/marketing/campaigns',
      SEND: (id: string) => `/marketing/campaigns/${id}/send`,
    },
  },

  // ============================================
  // REPORTING CONTEXT
  // ============================================
  REPORTS: {
    SALES_PROFIT: '/reports/sales-profit',
    INVENTORY: '/reports/inventory',
    END_OF_DAY: '/reports/end-of-day',
    CUSTOMER: '/reports/customer',
    CUSTOM: '/reports/custom',
    EXPORT: '/reports/export',
  },

  // ============================================
  // SETTINGS CONTEXT
  // ============================================
  SETTINGS: {
    SYSTEM: '/settings/system',
    COMPANY: '/settings/company',
    BRANCHES: '/settings/branches',
    WAREHOUSES: '/settings/warehouses',
    TAXES: '/settings/taxes',
    PAYMENT_METHODS: '/settings/payment-methods',
    UPLOAD_LOGO: '/settings/upload-logo',
  },

  // ============================================
  // NOTIFICATIONS CONTEXT
  // ============================================
  NOTIFICATIONS: {
    INDEX: '/notifications',
    UNREAD: '/notifications/unread',
    MARK_READ: (id: string) => `/notifications/${id}/mark-read`,
    MARK_ALL_READ: '/notifications/mark-all-read',
  },

  // ============================================
  // DASHBOARD CONTEXT
  // ============================================
  DASHBOARD: {
    MANAGER: '/dashboard/manager',
    CASHIER: '/dashboard/cashier',
    STATISTICS: '/dashboard/statistics',
  },
} as const;

// Type helper for autocomplete
export type ApiEndpoints = typeof API_ENDPOINTS;
