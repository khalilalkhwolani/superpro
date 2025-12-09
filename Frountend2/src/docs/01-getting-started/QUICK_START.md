# ⚡ دليل البدء السريع

## 🎯 الهدف
تشغيل النظام بأسرع وقت ممكن للمطورين الجدد.

---

## ✅ المتطلبات الأساسية

```bash
Node.js >= 18.0.0
npm >= 9.0.0
Git
```

تحقق من النسخ:
```bash
node --version    # يجب أن يكون >= v18.0.0
npm --version     # يجب أن يكون >= 9.0.0
```

---

## 🚀 الخطوات (5 دقائق)

### 1️⃣ Clone المشروع
```bash
git clone https://github.com/your-repo/supermarket-system.git
cd supermarket-system
```

### 2️⃣ تثبيت Dependencies
```bash
npm install
```

هذه الخطوة ستأخذ 2-3 دقائق...

### 3️⃣ إعداد Environment Variables
```bash
# انسخ ملف .env.example
cp .env.example .env

# افتح .env وعدّل:
VITE_API_BASE_URL=http://localhost:8000/api
```

إذا لم يكن لديك Laravel backend جاهز, استخدم:
```env
VITE_USE_MOCK_API=true
```

### 4️⃣ تشغيل النظام
```bash
npm run dev
```

سيفتح المتصفح تلقائياً على: `http://localhost:3000`

### 5️⃣ تسجيل الدخول
```
Username: admin
Password: admin123
```

---

## 📦 Commands الأساسية

```bash
# Development
npm run dev              # تشغيل dev server

# Build
npm run build            # بناء للإنتاج
npm run preview          # معاينة البناء

# Code Quality
npm run lint             # فحص الكود
npm run format           # تنسيق الكود
npm run type-check       # فحص TypeScript

# Testing (قريباً)
npm run test             # تشغيل الاختبارات
```

---

## 🗂️ الملفات المهمة

```
/
├── src/
│   ├── app/
│   │   └── App.tsx           ← نقطة البداية
│   │
│   ├── features/             ← الوحدات (POS, Inventory, etc.)
│   │   └── pos/
│   │       ├── api/          ← API calls
│   │       ├── hooks/        ← React Query hooks
│   │       ├── stores/       ← Zustand stores
│   │       └── components/   ← React components
│   │
│   └── shared/               ← الموارد المشتركة
│       ├── lib/
│       │   ├── api/client.ts        ← API client
│       │   └── api/endpoints.ts     ← All endpoints
│       ├── utils/
│       │   └── formatters.ts        ← Number/Date formatters
│       └── types/
│           └── models.types.ts      ← TypeScript types
│
├── .env.example          ← نموذج المتغيرات
├── README.md             ← التوثيق الرئيسي
└── docs/                 ← مركز التوثيق
```

---

## 🎓 الخطوات التالية

### للمطورين الجدد:
1. اقرأ [README.md](../../README.md) للنظرة العامة
2. اقرأ [ARCHITECTURE.md](../02-architecture/ARCHITECTURE.md) لفهم الهيكلة
3. اطلع على `/src/features/pos` كمثال عملي

### للمساهمة:
1. اقرأ [MIGRATION_GUIDE.md](../03-development/MIGRATION_GUIDE.md)
2. اختر component من قائمة "To Be Migrated"
3. اتبع الـ pattern في `/src/features/pos`

---

## 🐛 حل المشاكل الشائعة

### المشكلة: `npm install` فشل
```bash
# احذف node_modules وأعد المحاولة
rm -rf node_modules package-lock.json
npm install
```

### المشكلة: Port 3000 مستخدم
```bash
# غيّر الـ port في vite.config.ts
server: {
  port: 3001,  # استخدم port آخر
}
```

### المشكلة: API errors
```bash
# تأكد من:
1. Laravel backend يعمل على http://localhost:8000
2. VITE_API_BASE_URL في .env صحيح
3. أو استخدم VITE_USE_MOCK_API=true
```

### المشكلة: TypeScript errors
```bash
# أعد تشغيل TypeScript server في VSCode
Cmd/Ctrl + Shift + P → "TypeScript: Restart TS Server"
```

---

## 📚 الموارد المفيدة

### Documentation
- [React Query](https://tanstack.com/query/latest) - Server state
- [Zustand](https://docs.pmnd.rs/zustand) - Client state
- [Tailwind CSS](https://tailwindcss.com) - Styling
- [shadcn/ui](https://ui.shadcn.com) - UI components

### المشروع
- [Issues](https://github.com/your-repo/issues) - للمشاكل والاقتراحات
- [Discussions](https://github.com/your-repo/discussions) - للنقاش
- [Wiki](https://github.com/your-repo/wiki) - المزيد من التوثيق

---

## 💡 نصائح سريعة

### استخدم Path Aliases
```typescript
// ✅ جيد
import { api } from '@/shared/lib/api/client';

// ❌ سيء
import { api } from '../../../shared/lib/api/client';
```

### استخدم React Query للـ API
```typescript
// ✅ جيد
const { data } = useProducts();

// ❌ سيء
const [data, setData] = useState([]);
useEffect(() => { fetch(...) }, []);
```

### استخدم Formatters
```typescript
// ✅ جيد
import { formatCurrency } from '@/shared/utils/formatters';
formatCurrency(1234.56); // "1,234.56 ر.س"

// ❌ سيء
`${price.toFixed(2)} ر.س`;
```

---

## 🎯 الخطوة التالية

### اختر واحدة:

#### للتعلم:
👉 اذهب إلى [ARCHITECTURE.md](../02-architecture/ARCHITECTURE.md)

#### للمساهمة:
👉 اذهب إلى [MIGRATION_GUIDE.md](../03-development/MIGRATION_GUIDE.md)

#### للاستخدام:
👉 اذهب إلى المتصفح: http://localhost:3000

---

**مبروك! 🎉 النظام يعمل الآن**

إذا واجهت أي مشاكل، افتح [Issue](https://github.com/your-repo/issues) أو اسأل في [Discussions](https://github.com/your-repo/discussions).
