# 🏗️ هيكلة النظام المعمارية

## 📐 نظرة عامة

هذا المشروع يتبع **Clean Architecture** و **Feature-Based Architecture** لضمان:
- ✅ قابلية التوسع (Scalability)
- ✅ سهولة الصيانة (Maintainability)
- ✅ إعادة الاستخدام (Reusability)
- ✅ اختبار سهل (Testability)
- ✅ فصل الاهتمامات (Separation of Concerns)

---

## 📁 الهيكل العام

```
/src
├── /app                    # Application Layer
│   ├── App.tsx            # Main application component
│   ├── providers.tsx      # Global providers setup
│   └── router.tsx         # (Future) React Router configuration
│
├── /features              # ⭐ Feature Modules (Bounded Contexts)
│   ├── /auth
│   ├── /pos
│   ├── /inventory
│   ├── /sales
│   ├── /purchases
│   ├── /customers
│   ├── /receivables
│   ├── /accounting
│   ├── /treasury
│   ├── /employees
│   └── ...
│
├── /shared                # Shared/Core Layer
│   ├── /components        # Reusable UI components
│   ├── /hooks             # Global custom hooks
│   ├── /lib               # Core libraries
│   ├── /types             # Global TypeScript types
│   ├── /utils             # Utility functions
│   └── /config            # Configuration files
│
└── /styles                # Global styles
```

---

## 🎯 Feature Module Structure

كل Feature Module يتبع نفس البنية:

```
/features/[feature-name]
├── /api                   # API calls
│   └── [feature].api.ts
│
├── /components            # Feature-specific components
│   ├── ComponentA.tsx
│   └── ComponentB.tsx
│
├── /hooks                 # Feature-specific hooks
│   ├── use[Feature].ts
│   └── use[Feature]Mutation.ts
│
├── /stores                # State management (Zustand)
│   └── [feature]Store.ts
│
├── /types                 # Feature-specific types
│   └── index.ts
│
└── /utils                 # Feature-specific utilities
    └── helpers.ts
```

### مثال: POS Module

```
/features/pos
├── /api
│   └── pos.api.ts              # getPOSProducts, createSale, printReceipt
│
├── /components
│   ├── CashierPOS.tsx          # Main POS screen
│   ├── ProductGrid.tsx         # Product selection grid
│   ├── CartSidebar.tsx         # Shopping cart
│   └── PaymentDialog.tsx       # Payment modal
│
├��─ /hooks
│   ├── usePOSProducts.ts       # Query hook for products
│   ├── useCreateSale.ts        # Mutation hook for creating sale
│   └── useBarcode.ts           # Barcode scanner integration
│
├── /stores
│   └── cartStore.ts            # Cart state management
│
└── /types
    └── index.ts                # POS-specific types
```

---

## 🔄 Clean Architecture Layers

### 1️⃣ Presentation Layer
**المكان:** `/features/*/components` & `/shared/components`
- React Components
- UI Logic
- User Interactions

### 2️⃣ Application Layer
**المكان:** `/features/*/hooks` & `/features/*/stores`
- Business Logic
- Use Cases
- State Management

### 3️⃣ Domain Layer
**المكان:** `/features/*/types` & `/shared/types`
- Business Models
- Entities
- Validation Rules

### 4️⃣ Infrastructure Layer
**المكان:** `/features/*/api` & `/shared/lib`
- API Calls
- External Services
- Storage
- Utilities

---

## 🔌 API Integration (Laravel DDD)

### Endpoints Configuration
**الملف:** `/src/shared/lib/api/endpoints.ts`

```typescript
export const API_ENDPOINTS = {
  INVENTORY: {
    PRODUCTS: {
      INDEX: '/inventory/products',
      CREATE: '/inventory/products',
      // ...
    },
  },
  // ...
};
```

### API Client
**الملف:** `/src/shared/lib/api/client.ts`

يحتوي على:
- ✅ Axios instance configured
- ✅ Request/Response interceptors
- ✅ Token management
- ✅ Error handling
- ✅ Auto token refresh

### استخدام API في Feature

```typescript
// 1. Define API call
// /features/inventory/api/products.api.ts
export const getProducts = async () => {
  const { data } = await api.get(API_ENDPOINTS.INVENTORY.PRODUCTS.INDEX);
  return data;
};

// 2. Create React Query hook
// /features/inventory/hooks/useProducts.ts
export const useProducts = () => {
  return useQuery({
    queryKey: queryKeys.inventory.products.lists(),
    queryFn: getProducts,
  });
};

// 3. Use in component
// /features/inventory/components/ProductList.tsx
const { data, isLoading } = useProducts();
```

---

## 📊 State Management Strategy

### Server State: React Query
**للبيانات من API**

```typescript
import { useQuery, useMutation } from '@tanstack/react-query';

// GET data
const { data, isLoading, error } = useQuery({
  queryKey: ['products'],
  queryFn: fetchProducts,
});

// Mutate data
const mutation = useMutation({
  mutationFn: createProduct,
  onSuccess: () => {
    queryClient.invalidateQueries(['products']);
  },
});
```

### Client State: Zustand
**للحالة المحلية (Cart, UI state)**

```typescript
import { create } from 'zustand';

export const useCartStore = create((set) => ({
  items: [],
  addItem: (item) => set((state) => ({
    items: [...state.items, item]
  })),
}));
```

---

## 🎨 Shared Components

### UI Components
**المكان:** `/src/shared/components/ui`
- shadcn/ui components (button, card, dialog, etc.)

### Layout Components
**المكان:** `/src/shared/components/layout`
- Sidebar, Header, Footer, MainLayout

### Data Display
**المكان:** `/src/shared/components/data-display`
- DataTable, StatCard, Chart, Badge

### Feedback
**المكان:** `/src/shared/components/feedback`
- LoadingSpinner, EmptyState, ErrorBoundary, Toast

---

## 🔧 Utilities & Helpers

### Formatters
**الملف:** `/src/shared/utils/formatters.ts`
- `formatNumber()` - تنسيق الأرقام (en-US)
- `formatCurrency()` - تنسيق العملة
- `formatDate()` - تنسيق التاريخ
- `formatPhone()` - تنسيق الهاتف

### Calculations
**الملف:** `/src/shared/utils/calculations.ts`
- `calculateTotal()`
- `calculateTax()`
- `calculateDiscount()`
- `calculateProfit()`

### Helpers
**الملف:** `/src/shared/utils/helpers.ts`
- `debounce()`
- `throttle()`
- `copyToClipboard()`
- `downloadFile()`

---

## 📝 TypeScript Types

### Common Types
**الملف:** `/src/shared/types/common.types.ts`
- `PaginatedResponse`
- `ApiResponse`
- `FilterOptions`
- `DateRange`

### Domain Models
**الملف:** `/src/shared/types/models.types.ts`
- `Product`
- `Customer`
- `Sale`
- `Purchase`
- etc.

---

## 🚀 قابلية التوسع لـ ERP

### الهيكلة الحالية تدعم:

```
/features
  /core                 # الوحدات الأساسية (السوبرماركت)
    /pos
    /inventory
    /sales
    /accounting
    
  /modules              # الوحدات القابلة للإضافة (ERP)
    /manufacturing      # التصنيع (مستقبلي)
    /hr-advanced        # الموارد البشرية
    /project-mgmt       # إدارة المشاريع
    /asset-mgmt         # إدارة الأصول
    /crm-advanced       # CRM متقدم
```

لإضافة وحدة جديدة:
1. أنشئ folder في `/features/modules/[module-name]`
2. اتبع نفس البنية: `/api`, `/components`, `/hooks`, `/stores`, `/types`
3. سجل الـ routes في router
4. أضف permissions في النظام

---

## 🔐 Best Practices

### 1. Naming Conventions
```typescript
// Files: kebab-case
product-list.tsx
use-products.ts

// Components: PascalCase
ProductList
CreateProductModal

// Functions: camelCase
getProducts()
handleSubmit()

// Constants: UPPER_SNAKE_CASE
API_ENDPOINTS
APP_CONFIG
```

### 2. Import Paths
```typescript
// ✅ Use path aliases
import { api } from '@/shared/lib/api/client';
import { Product } from '@/shared/types/models.types';

// ❌ Avoid relative paths
import { api } from '../../../shared/lib/api/client';
```

### 3. Component Structure
```typescript
// Standard order:
1. Imports
2. Types/Interfaces
3. Component definition
4. State
5. API calls / Hooks
6. Event handlers
7. Effects
8. Render
9. Export
```

### 4. Comments
```typescript
// ============================================
// SECTION TITLE
// ============================================

/**
 * Function description
 * @param param1 - Description
 * @returns Description
 */
```

---

## 📚 Resources

- [React Query Docs](https://tanstack.com/query)
- [Zustand Docs](https://docs.pmnd.rs/zustand)
- [Clean Architecture](https://blog.cleancoder.com/uncle-bob/2012/08/13/the-clean-architecture.html)
- [Feature-Sliced Design](https://feature-sliced.design/)

---

**تم إنشاؤه بواسطة:** فريق التطوير  
**التاريخ:** ديسمبر 2025  
**الإصدار:** 1.0.0
