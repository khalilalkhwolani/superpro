// ============================================
// APPLICATION CONFIGURATION
// ============================================

export const APP_CONFIG = {
  // App Info
  name: 'نظام إدارة السوبرماركت',
  nameEn: 'Supermarket Management System',
  version: '1.0.0',
  description: 'نظام شامل لإدارة السوبرماركت والمحلات التجارية',
  
  // Company Info (defaults)
  company: {
    name: 'سوبرماركت الأمل',
    nameEn: 'Al-Amal Supermarket',
    defaultCurrency: 'SAR',
    defaultTimezone: 'Asia/Riyadh',
    defaultLocale: 'ar',
  },
  
  // API
  api: {
    baseUrl: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api/v1',
    timeout: 30000,
  },
  
  // Pagination
  pagination: {
    defaultPageSize: 10,
    pageSizeOptions: [10, 25, 50, 100],
  },
  
  // Date & Time
  dateFormats: {
    display: 'DD/MM/YYYY',
    displayWithTime: 'DD/MM/YYYY HH:mm',
    input: 'YYYY-MM-DD',
    api: 'YYYY-MM-DD',
  },
  
  // Number Formatting
  numberFormat: {
    locale: 'en-US', // ⚠️ CRITICAL: Always use en-US for numbers
    decimals: 2,
  },
  
  // Currency
  currencies: [
    { code: 'SAR', symbol: 'ر.س', name: 'ريال سعودي' },
    { code: 'AED', symbol: 'د.إ', name: 'درهم إماراتي' },
    { code: 'KWD', symbol: 'د.ك', name: 'دينار كويتي' },
    { code: 'EGP', symbol: 'ج.م', name: 'جنيه مصري' },
    { code: 'USD', symbol: '$', name: 'دولار أمريكي' },
    { code: 'EUR', symbol: '€', name: 'يورو' },
  ],
  
  // Tax
  defaultTaxRate: 15, // 15% VAT (Saudi Arabia)
  
  // Storage Keys
  storageKeys: {
    accessToken: 'access_token',
    refreshToken: 'refresh_token',
    currentBranch: 'current_branch_id',
    userPreferences: 'user_preferences',
    locale: 'locale',
    theme: 'theme',
  },
  
  // Features Flags
  features: {
    multiCurrency: false,
    multiCompany: false,
    multiWarehouse: true,
    barcodePrinting: true,
    loyaltyProgram: true,
    promotions: true,
    crm: true,
    accounting: true,
    reporting: true,
    mobileApp: false,
  },
  
  // File Upload
  upload: {
    maxFileSize: 5 * 1024 * 1024, // 5MB
    allowedImageTypes: ['image/jpeg', 'image/png', 'image/webp'],
    allowedDocumentTypes: [
      'application/pdf',
      'application/msword',
      'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ],
  },
  
  // Session
  session: {
    timeout: 30 * 60 * 1000, // 30 minutes
    warningTime: 5 * 60 * 1000, // 5 minutes before timeout
  },
} as const;

export type AppConfig = typeof APP_CONFIG;
