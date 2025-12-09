# 🏪 نظام إدارة السوبرماركت

نظام شامل واحترافي لإدارة السوبرماركت والمحلات التجارية، مبني بأحدث التقنيات وأفضل الممارسات البرمجية.

![Version](https://img.shields.io/badge/version-1.0.0-blue)
![React](https://img.shields.io/badge/React-18.3-61DAFB?logo=react)
![TypeScript](https://img.shields.io/badge/TypeScript-5.3-3178C6?logo=typescript)
![TailwindCSS](https://img.shields.io/badge/Tailwind-4.0-38B2AC?logo=tailwind-css)

---

## ✨ المميزات

### 📊 إدارة شاملة
- ✅ نقاط البيع (POS) - نظام كاشير متطور
- ✅ إدارة المخزون - تتبع دقيق للمنتجات
- ✅ المبيعات والمشتريات
- ✅ إدارة العملاء والموردين
- ✅ الذمم والديون - متابعة تلقائية
- ✅ المحاسبة - شجرة الحسابات والقيود
- ✅ الخزينة وإدارة النقد
- ✅ التقارير والتحليلات

### 🎨 تصميم عصري
- ✅ دعم RTL كامل للعربية
- ✅ Responsive على جميع الأجهزة
- ✅ نظام ألوان موحد واحترافي
- ✅ UX/UI متقدم

### 🔐 الأمان والصلاحيات
- ✅ نظام صلاحيات متعدد المستويات
- ✅ تشفير البيانات
- ✅ سجل نشاطات كامل

---

## 🏗️ التقنيات المستخدمة

### Frontend Stack
```
⚛️  React 18.3          - UI Framework
🔷  TypeScript 5.3      - Type Safety
🎨  Tailwind CSS 4.0    - Styling
🔄  React Query         - Server State Management
🐻  Zustand             - Client State Management
📡  Axios               - HTTP Client
🎭  Radix UI            - UI Components (shadcn/ui)
📊  Recharts            - Charts & Graphs
```

### Backend Integration
```
🐘  Laravel 10+         - Backend Framework
🏛️  DDD Architecture    - Domain-Driven Design
🧱  Clean Architecture  - Separation of Concerns
📦  RESTful API         - API Communication
```

### Development Tools
```
⚡  Vite                - Build Tool
📝  ESLint              - Code Linting
💅  Prettier            - Code Formatting
🧪  Vitest              - Unit Testing
🎭  Playwright          - E2E Testing
```

---

## 📁 الهيكلة

```
/
├── /src
│   ├── /app                    # Application Layer
│   │   ├── App.tsx
│   │   └── providers.tsx
│   │
│   ├── /features               # Feature Modules (DDD)
│   │   ├── /pos
│   │   ├── /inventory
│   │   ├── /sales
│   │   ├── /purchases
│   │   ├── /customers
│   │   ├── /receivables
│   │   ├── /accounting
│   │   └── ...
│   │
│   ├── /shared                 # Shared Resources
│   │   ├── /components
│   │   ├── /hooks
│   │   ├── /lib
│   │   ├── /types
│   │   ├── /utils
│   │   └── /config
│   │
│   └── /styles
│
├── /components                 # Legacy components (to be migrated)
├── /public
├── /docs                       # 📚 Documentation Hub
├── .env.example
├── tsconfig.json
├── vite.config.ts
└── package.json
```

📖 **للتفاصيل الكاملة:** اذهب إلى [📚 مركز التوثيق](/docs/README.md)

---

## 🚀 البدء السريع

### المتطلبات
```bash
Node.js >= 18.0.0
npm >= 9.0.0
```

### 1️⃣ التثبيت

```bash
# Clone the repository
git clone https://github.com/your-repo/supermarket-system.git

# Navigate to project
cd supermarket-system

# Install dependencies
npm install
```

### 2️⃣ الإعدادات

```bash
# Copy environment file
cp .env.example .env

# Edit .env and set your API URL
VITE_API_BASE_URL=http://localhost:8000/api
```

### 3️⃣ التشغيل

```bash
# Development mode
npm run dev

# Build for production
npm run build

# Preview production build
npm run preview
```

---

## 📦 الـ Dependencies الأساسية

### Core Dependencies
```json
{
  "react": "^18.3.1",
  "react-dom": "^18.3.1",
  "typescript": "^5.3.3",
  "@tanstack/react-query": "^5.17.19",
  "zustand": "^4.5.0",
  "axios": "^1.6.5",
  "react-hook-form": "^7.55.0",
  "zod": "^3.22.4"
}
```

### UI Components
```json
{
  "@radix-ui/react-*": "Latest",
  "lucide-react": "^0.316.0",
  "recharts": "^2.12.0",
  "tailwindcss": "^4.0.0",
  "sonner": "^1.3.1"
}
```

---

## 🎯 الميزات المتقدمة

### React Query Integration
```typescript
// Example: Fetching products
import { useQuery } from '@tanstack/react-query';

const { data, isLoading, error } = useQuery({
  queryKey: ['products'],
  queryFn: fetchProducts,
});
```

### Zustand Store
```typescript
// Example: Cart management
import { useCartStore } from '@/features/pos/stores/cartStore';

const { items, addItem, removeItem } = useCartStore();
```

### Type-Safe API Calls
```typescript
// Example: Creating a sale
import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';

const createSale = async (data: CreateSaleDTO) => {
  const response = await api.post(API_ENDPOINTS.SALES.CREATE, data);
  return response.data;
};
```

---

## 🔧 Scripts المتاحة

```bash
# Development
npm run dev              # Start dev server (port 3000)

# Build
npm run build            # Build for production
npm run preview          # Preview production build

# Code Quality
npm run lint             # Run ESLint
npm run format           # Format code with Prettier
npm run type-check       # TypeScript type checking

# Testing
npm run test             # Run unit tests
npm run test:e2e         # Run E2E tests
npm run test:coverage    # Generate coverage report
```

---

## 📊 معايير الكود

### TypeScript
```typescript
// ✅ Always use explicit types
interface Product {
  id: string;
  name: string;
  price: number;
}

// ✅ Use const assertions
const CONFIG = {
  API_URL: 'https://api.example.com',
} as const;
```

### React Components
```typescript
// ✅ Use functional components with TypeScript
interface Props {
  title: string;
  onSubmit: () => void;
}

const MyComponent: React.FC<Props> = ({ title, onSubmit }) => {
  // Component logic
  return <div>{title}</div>;
};
```

### Naming Conventions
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

---

## 🌍 التدويل (i18n)

النظام يدعم اللغة العربية بشكل كامل مع:
- ✅ RTL Layout
- ✅ الأرقام بتنسيق en-US (1,234.56)
- ✅ التواريخ بالتقويم الهجري
- ✅ العملات (ريال، درهم، دينار، إلخ)

---

## 🔐 الأمان

- ✅ JWT Token Authentication
- ✅ Auto Token Refresh
- ✅ CSRF Protection
- ✅ XSS Prevention
- ✅ Input Validation (Zod)
- ✅ Error Boundary

---

## 📈 الأداء

### Optimizations
- ✅ Code Splitting
- ✅ Lazy Loading
- ✅ React Query Caching
- ✅ Memoization
- ✅ Bundle Size Optimization

### Lighthouse Scores (Target)
- 🟢 Performance: 90+
- 🟢 Accessibility: 95+
- 🟢 Best Practices: 95+
- 🟢 SEO: 90+

---

## 🗺️ Roadmap

### Phase 1 (Current)
- ✅ Core POS functionality
- ✅ Inventory management
- ✅ Sales & Purchases
- ✅ Basic accounting
- ✅ Reports

### Phase 2 (Q1 2026)
- ⏳ Advanced reporting
- ⏳ Barcode printing
- ⏳ Multi-branch support
- ⏳ Mobile app

### Phase 3 (Q2 2026)
- ⏳ Manufacturing module
- ⏳ Advanced HR
- ⏳ Project management
- ⏳ ERP features

---

## 🤝 المساهمة

نرحب بالمساهمات! يرجى اتباع:

1. Fork المشروع
2. إنشاء feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit التغييرات (`git commit -m 'Add some AmazingFeature'`)
4. Push للـ branch (`git push origin feature/AmazingFeature`)
5. فتح Pull Request

---

## 📝 الترخيص

هذا المشروع مرخص تحت [MIT License](LICENSE)

---

## 📞 الدعم والتواصل

- 📧 Email: support@example.com
- 💬 Discord: [Join our community](#)
- 📚 Documentation: [docs.example.com](#)
- 🐛 Issues: [GitHub Issues](#)

---

## 🙏 شكر خاص

- shadcn/ui for amazing UI components
- TanStack Query for excellent state management
- Radix UI for accessible components
- The React community

---

**بُني بـ ❤️ للمحلات التجارية في الشرق الأوسط**

© 2025 جميع الحقوق محفوظة