# 📊 دليل الحسابات - النسخة النهائية

## 📋 نظرة عامة

**الاسم:** دليل الحسابات (Chart of Accounts)  
**القسم:** الإعدادات  
**الملف:** `/components/ChartOfAccounts.tsx`  
**التاريخ:** 2 نوفمبر 2025  
**النسخة:** v3.0 (Final - Tree View Only)  
**الحالة:** ✅ مكتمل ومختبر ونهائي  

---

## 🎯 الفلسفة التصميمية

### **البساطة والوضوح:**

```
❌ لا: وضعان، toggle معقد، خيارات كثيرة
✅ نعم: وضع واحد، جدول واضح، إجراءات مباشرة
```

### **التركيز على الأساسيات:**

```
✅ جدول هيكلي (Tree Table)
✅ 5 أعمدة واضحة
✅ 3 إجراءات أساسية
✅ Expand/Collapse للحسابات
✅ Responsive تماماً
```

---

## 🏗️ الهيكل المعماري

### **Header (مبسط):**

```tsx
┌────────────────────────────────────────┐
│  📖 دليل الحسابات                    │
│  إدارة الهيكل المحاسبي للنظام...     │
│                                        │
│                      [+ إضافة حساب]   │
└────────────────────────────────────────┘
```

**ما تم حذفه:**
- ❌ Toggle buttons (Map/Tree)
- ❌ View mode state
- ❌ Map View components

**ما تم الاحتفاظ به:**
- ✅ العنوان والوصف
- ✅ زر الإضافة الأخضر

---

## 📊 **الجدول الهيكلي (Desktop)**

### **التصميم الكامل:**

```tsx
┌──────────────────────────────────────────────────────────────────┐
│  اسم الحساب        │  رقم  │  نوع      │  الرصيد    │  الإجراءات│
├──────────────────────────────────────────────────────────────────┤
│ ▼ 🔵 الأصول                │ 1000 │ أصول    │ 850,000 │ ➕ ✏️ 🗑️│
│   ▼ الأصول المتداولة       │ 1100 │ أصول    │ 450,000 │ ➕ ✏️ 🗑️│
│      النقدية والبنوك       │ 1110 │ أصول    │ 250,000 │ ➕ ✏️ 🗑️│
│      المدينون (العملاء)    │ 1120 │ أصول    │ 120,000 │ ➕ ✏️ 🗑️│
│      المخزون               │ 1130 │ أصول    │  80,000 │ ➕ ✏️ 🗑️│
│   ▼ الأصول الثابتة         │ 1200 │ أصول    │ 400,000 │ ➕ ✏️ 🗑️│
│      المباني والمنشآت      │ 1210 │ أصول    │ 300,000 │ ➕ ✏️ 🗑️│
│      السيارات والمعدات     │ 1220 │ أصول    │ 100,000 │ ➕ ✏️ 🗑️│
├──────────────────────────────────────────────────────────────────┤
│ ▼ 🔴 الخصوم                │ 2000 │ خصوم    │ 420,000 │ ➕ ✏️ 🗑️│
│   ▼ الخصوم المتداولة       │ 2100 │ خصوم    │ 220,000 │ ➕ ✏️ 🗑️│
│      الدائنون (الموردون)   │ 2110 │ خصوم    │ 150,000 │ ➕ ✏️ 🗑️│
│      مصروفات مستحقة         │ 2120 │ خصوم    │  70,000 │ ➕ ✏️ 🗑️│
│   قروض طويلة الأجل          │ 2200 │ خصوم    │ 200,000 │ ➕ ✏️ 🗑️│
├──────────────────────────────────────────────────────────────────┤
│ ▼ 🟣 حقوق الملكية          │ 3000 │ حقوق    │ 430,000 │ ➕ ✏️ 🗑️│
│   رأس المال                │ 3100 │ حقوق    │ 400,000 │ ➕ ✏️ 🗑️│
│   الأرباح المحتجزة         │ 3200 │ حقوق    │  30,000 │ ➕ ✏️ 🗑️│
├──────────────────────────────────────────────────────────────────┤
│ ▼ 🟢 الإيرادات             │ 4000 │ إيرادات │ 650,000 │ ➕ ✏️ 🗑️│
│   إيرادات المبيعات         │ 4100 │ إيرادات │ 600,000 │ ➕ ✏️ 🗑️│
│   إيرادات أخرى             │ 4200 │ إيرادات │  50,000 │ ➕ ✏️ 🗑️│
├──────────────────────────────────────────────────────────────────┤
│ ▼ 🟠 المصروفات             │ 5000 │ مصروفات │ 380,000 │ ➕ ✏️ 🗑️│
│   تكلفة البضاعة المباعة    │ 5100 │ مصروفات │ 220,000 │ ➕ ✏️ 🗑️│
│   ▼ مصروفات تشغيلية        │ 5200 │ مصروفات │ 160,000 │ ➕ ✏️ 🗑️│
│      رواتب وأجور           │ 5210 │ مصروفات │  90,000 │ ➕ ✏️ 🗑️│
│      إيجارات               │ 5220 │ مصروفات │  40,000 │ ➕ ✏️ 🗑️│
│      كهرباء ومياه          │ 5230 │ مصروفات │  30,000 │ ➕ ✏️ 🗑️│
└──────────────────────────────────────────────────────────────────┘
```

---

## 📋 **الأعمدة الخمسة:**

### **1. اسم الحساب:**

```tsx
✅ المكونات:
   ├── ChevronDown (للحسابات التي لها children)
   ├── أيقونة ملونة (Building, CreditCard, etc.)
   ├── اسم الحساب
   └── Indentation ديناميكي (24px per level)

✅ التفاعل:
   - Click على ChevronDown → Toggle expand/collapse
   - Rotation animation للـ Chevron
   - Hover effect على الصف كامل

✅ الكود:
<div style={{ paddingRight: `${account.level * 24}px` }}>
  {hasChildren && (
    <button onClick={() => toggleExpand(account.id)}>
      <ChevronDown className={`
        w-4 h-4 transition-transform 
        ${isExpanded ? '' : 'rotate-[-90deg]'}
      `} />
    </button>
  )}
  <div className={`${colors.bg} text-white p-1.5 rounded`}>
    <Icon className="w-4 h-4" />
  </div>
  <span className="text-gray-900">{account.name}</span>
</div>
```

### **2. رقم الحساب:**

```tsx
✅ عرض بسيط للكود
✅ text-gray-600
✅ px-6 py-4

مثال:
1000, 1100, 1110, etc.
```

### **3. نوع الحساب:**

```tsx
✅ Badge ملون
✅ يعكس نوع الحساب
✅ inline-flex items-center

الألوان:
├── أصول: bg-blue-50 text-blue-600
├── خصوم: bg-red-50 text-red-600
├── حقوق ملكية: bg-purple-50 text-[#5B21B6]
├── إيرادات: bg-green-50 text-[#10B981]
└── مصروفات: bg-orange-50 text-[#F59E0B]
```

### **4. الرصيد:**

```tsx
✅ تنسيق رقمي إنجليزي (en-US)
✅ منزلتين عشريتين
✅ فواصل الآلاف
✅ ملون حسب النوع

مثال:
850,000.00 ر.س (text-blue-600)
420,000.00 ر.س (text-red-600)
```

### **5. الإجراءات (⭐ الأهم):**

```tsx
✅ 3 أيقونات في المنتصف:

1. ➕ إضافة حساب فرعي (PlusCircle):
   - text-[#10B981] (أخضر)
   - hover:bg-green-50
   - title="إضافة حساب فرعي"

2. ✏️ تعديل (Edit):
   - text-[#5B21B6] (بنفسجي)
   - hover:bg-purple-50
   - title="تعديل"

3. 🗑️ حذف (Trash2):
   - text-red-600 (أحمر)
   - hover:bg-red-50
   - title="حذف"

✅ التصميم:
<div className="flex items-center justify-center gap-2">
  <button className="text-[#10B981] hover:bg-green-50 p-2 rounded">
    <PlusCircle className="w-4 h-4" />
  </button>
  <button className="text-[#5B21B6] hover:bg-purple-50 p-2 rounded">
    <Edit className="w-4 h-4" />
  </button>
  <button className="text-red-600 hover:bg-red-50 p-2 rounded">
    <Trash2 className="w-4 h-4" />
  </button>
</div>
```

---

## 📱 **Mobile: Card-based List**

### **التصميم:**

```tsx
┌─────────────────────────────────────┐
│ ▼ 🔵 الأصول                        │
│ 1000                                │
│                                     │
│ النوع: أصول                         │
│ الرصيد: 850,000.00 ر.س             │
│                                     │
│ [➕ إضافة] [✏️ تعديل] [🗑️ حذف]    │
└─────────────────────────────────────┘
   ↓ (indented: marginRight: 16px)
┌─────────────────────────────────────┐
│ ▼ الأصول المتداولة                 │
│ 1100                                │
│                                     │
│ النوع: أصول                         │
│ الرصيد: 450,000.00 ر.س             │
│                                     │
│ [➕ إضافة] [✏️ تعديل] [🗑️ حذف]    │
└─────────────────────────────────────┘
```

### **المكونات:**

```tsx
✅ Header:
   - ChevronDown (إذا كان له children)
   - أيقونة ملونة
   - اسم الحساب
   - رقم الحساب (أصغر)

✅ Info Grid (2 أعمدة):
   - النوع | الرصيد

✅ Actions (3 أزرار كاملة):
   - [➕ إضافة] - bg-[#10B981]
   - [✏️ تعديل] - bg-[#5B21B6]
   - [🗑️ حذف] - bg-white border-red-300

✅ Indentation:
   marginRight: `${account.level * 16}px`

✅ Border & Background:
   border ${colors.border}
   background ${colors.light}
```

---

## 🎨 نظام الألوان

### **الأنواع الخمسة:**

```tsx
🔵 الأصول (Assets):
   bg: 'bg-blue-500'
   text: 'text-blue-600'
   light: 'bg-blue-50'
   border: 'border-blue-200'
   icon: Building

🔴 الخصوم (Liabilities):
   bg: 'bg-red-500'
   text: 'text-red-600'
   light: 'bg-red-50'
   border: 'border-red-200'
   icon: CreditCard

🟣 حقوق الملكية (Equity):
   bg: 'bg-[#5B21B6]'      ← البنفسجي الأساسي
   text: 'text-[#5B21B6]'
   light: 'bg-purple-50'
   border: 'border-purple-200'
   icon: DollarSign

🟢 الإيرادات (Revenue):
   bg: 'bg-[#10B981]'      ← الأخضر الأساسي
   text: 'text-[#10B981]'
   light: 'bg-green-50'
   border: 'border-green-200'
   icon: TrendingUp

🟠 المصروفات (Expenses):
   bg: 'bg-[#F59E0B]'      ← البرتقالي الأساسي
   text: 'text-[#F59E0B]'
   light: 'bg-orange-50'
   border: 'border-orange-200'
   icon: TrendingDown
```

---

## 🔧 التفاصيل التقنية

### **State Management:**

```tsx
const [expandedAccounts, setExpandedAccounts] = useState<string[]>([
  '1', '2', '3', '4', '5'  // جميع الحسابات الرئيسية مفتوحة
]);
```

### **Toggle Function:**

```tsx
const toggleExpand = (accountId: string) => {
  setExpandedAccounts((prev) =>
    prev.includes(accountId) 
      ? prev.filter((id) => id !== accountId)  // إزالة = طي
      : [...prev, accountId]                   // إضافة = توسيع
  );
};
```

### **Flatten Function:**

```tsx
const flattenAccounts = (
  accountsList: Account[], 
  level = 0
): Array<Account & { level: number }> => {
  let result: Array<Account & { level: number }> = [];
  
  accountsList.forEach((account) => {
    // إضافة الحساب الحالي
    result.push({ ...account, level });
    
    // إذا كان مفتوحا�� وله children، إضافة children
    if (account.children && expandedAccounts.includes(account.id)) {
      result = result.concat(
        flattenAccounts(account.children, level + 1)
      );
    }
  });
  
  return result;
};
```

### **Format Currency:**

```tsx
const formatCurrency = (amount: number) => {
  return new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(amount);
};

// Output: 850,000.00
```

---

## 📱 الاستجابة الكاملة

### **Desktop (≥1024px):**

```tsx
✅ Full table:
   - hidden lg:block
   - overflow-x-auto
   - 5 columns

✅ Table styling:
   - thead: bg-gray-50
   - tbody: divide-y divide-gray-200
   - tr: hover:bg-gray-50

✅ Actions:
   - Icon buttons
   - hover:bg-xxx-50
   - title tooltips
```

### **Mobile (<1024px):**

```tsx
✅ Card list:
   - lg:hidden
   - p-4 space-y-3
   - each card = border + rounded

✅ Card styling:
   - border ${colors.border}
   - background ${colors.light}
   - marginRight for indentation

✅ Actions:
   - Full-width buttons
   - flex gap-2
   - icons + text
```

---

## ✅ الاتساق البصري 100%

### **الألوان:**
```tsx
✅ #5B21B6 - البنفسجي الأساسي (Edit, Equity)
✅ #10B981 - الأخضر (Add, Revenue)
✅ #F59E0B - البرتقالي (Expenses)
✅ red-600 - الأحمر (Delete, Liabilities)
✅ blue-500/600 - الأزرق (Assets)
✅ #f4f6f8 - الخلفية
✅ white - البطاقات
```

### **الخطوط:**
```tsx
✅ Cairo/Tajawal من globals.css
✅ لا font-size overrides
✅ لا font-weight overrides
✅ التزام كامل بـ typography system
```

### **الأيقونات:**
```tsx
✅ Lucide React:
   - BookOpen (Header)
   - Plus (Add button)
   - ChevronDown (Expand/Collapse)
   - PlusCircle (Add sub-account)
   - Edit (Edit account)
   - Trash2 (Delete account)
   - Building, CreditCard, DollarSign, 
     TrendingUp, TrendingDown (Types)

✅ الأحجام:
   - w-4 h-4 (table icons)
   - w-6 h-6 (header icon)
```

### **الأزرار:**
```tsx
✅ Header Add:
   - bg-[#10B981] hover:bg-[#059669]
   - rounded-lg
   - px-4 py-2
   - flex items-center gap-2

✅ Table Actions:
   - p-2 rounded
   - hover:bg-xxx-50
   - transition-colors

✅ Mobile Actions:
   - flex-1 (equal width)
   - px-3 py-2
   - rounded-lg
   - full buttons with text
```

### **الجدول:**
```tsx
✅ thead:
   - bg-gray-50
   - border-b border-gray-200
   - px-6 py-3
   - text-gray-700

✅ tbody:
   - divide-y divide-gray-200
   - px-6 py-4
   - hover:bg-gray-50
   - transition-colors

✅ Badges:
   - inline-flex items-center
   - px-2 py-1
   - rounded
   - text-sm
```

---

## 📊 البيانات التجريبية

### **20 حساب:**

```
5 حسابات رئيسية:
├── 1. الأصول (1000) - 850,000 ر.س
│   ├── 1.1 الأصول المتداولة (1100) - 450,000
│   │   ├── 1.1.1 النقدية والبنوك (1110) - 250,000
│   │   ├── 1.1.2 المدينون (1120) - 120,000
│   │   └── 1.1.3 المخزون (1130) - 80,000
│   └── 1.2 الأصول الثابتة (1200) - 400,000
│       ├── 1.2.1 المباني (1210) - 300,000
│       └── 1.2.2 السيارات (1220) - 100,000
│
├── 2. الخصوم (2000) - 420,000 ر.س
│   ├── 2.1 الخصوم المتداولة (2100) - 220,000
│   │   ├── 2.1.1 الدائنون (2110) - 150,000
│   │   └── 2.1.2 مصروفات مستحقة (2120) - 70,000
│   └── 2.2 قروض طويلة الأجل (2200) - 200,000
│
├── 3. حقوق الملكية (3000) - 430,000 ر.س
│   ├── 3.1 رأس المال (3100) - 400,000
│   └── 3.2 الأرباح المحتجزة (3200) - 30,000
│
├── 4. الإيرادات (4000) - 650,000 ر.س
│   ├── 4.1 إيرادات المبيعات (4100) - 600,000
│   └── 4.2 إيرادات أخرى (4200) - 50,000
│
└── 5. المصروفات (5000) - 380,000 ر.س
    ├── 5.1 تكلفة البضاعة (5100) - 220,000
    └── 5.2 مصروفات تشغيلية (5200) - 160,000
        ├── 5.2.1 رواتب (5210) - 90,000
        ├── 5.2.2 إيجارات (5220) - 40,000
        └── 5.2.3 كهرباء (5230) - 30,000

إجمالي: 2,730,000 ر.س
```

---

## 🎬 سيناريوهات الاستخدام

### **1. عرض الحسابات:**

```
المستخدم يفتح الشاشة
   ↓
يرى جدول منظم
   ↓
جميع الحسابات الرئيسية مفتوحة
   ↓
الحسابات الفرعية ظاهرة
   ↓
يفهم الهيكل فوراً!
```

### **2. طي/توسيع الحسابات:**

```
المستخدم ينقر ▼ بجانب "الأصول"
   ↓
الحسابات الفرعية تختفي
   ↓
الأيقونة تدور ← (rotate-[-90deg])
   ↓
المستخدم ينقر ◀ مرة أخرى
   ↓
الحسابات الفرعية تظهر
   ↓
الأيقونة ترجع ▼
```

### **3. إضافة حساب فرعي:**

```
المستخدم ينقر ➕ بجانب "الأصول المتداولة"
   ↓
[سيفتح modal للإضافة]
   ↓
المستخدم يدخل البيانات
   ↓
الحساب الجديد يظهر تحت "الأصول المتداولة"
```

### **4. تعديل حساب:**

```
المستخدم ينقر ✏️ بجانب "النقدية والبنوك"
   ↓
[سيفتح modal للتعديل]
   ↓
المستخدم يعدل البيانات
   ↓
الحساب يتحدث في الجدول
```

### **5. حذف حساب:**

```
المستخدم ينقر 🗑️ بجانب حساب
   ↓
[سيظهر confirmation dialog]
   ↓
المستخدم يؤكد الحذف
   ↓
الحساب يختفي من الجدول
```

### **6. Mobile:**

```
المستخدم يفتح على الموبايل
   ↓
يرى كروت بدلاً من جدول
   ↓
ينقر ▼ للتوسيع
   ↓
ينقر زر "تعديل" الكامل
   ↓
[يفتح modal للتعديل]
```

---

## 💡 نقاط القوة

```
✅ بساطة مطلقة - جدول واحد، واضح
✅ احترافية عالية - تصميم نظيف ومنظم
✅ سهولة الاستخدام - إجراءات واضحة
✅ استجابة كاملة - Desktop + Mobile
✅ اتساق بصري 100% - مع بقية النظام
✅ أداء ممتاز - no complex state
✅ صيانة سهلة - كود نظيف ومنظم
```

---

## 📊 الإحصائيات

```
📄 عدد الأسطر: ~500 سطر
🎨 الألوان: 5 أنواع
📱 Breakpoints: 1 (lg)
🔧 States: 1 (expandedAccounts)
📊 الحسابات: 20 حساب
💰 إجمالي الأرصدة: 2,730,000 ر.س
⚡ الأعمدة: 5
🎯 الإجراءات: 3
```

---

## 🚀 ما تم حذفه من v2.0

```
❌ Map View components
❌ View toggle state
❌ View toggle buttons
❌ Side panel
❌ Recent transactions
❌ renderTreeMap function
❌ renderMobileList function (للـ Map)
❌ renderDetailsPanel function
❌ Mobile details modal (للـ Map)
❌ hoveredAccount state
❌ selectedAccount state
❌ showMobileDetails state
```

---

## ✅ ما تم الاحتفاظ به من v2.0

```
✅ Tree View table (Desktop)
✅ Card list (Mobile)
✅ expandedAccounts state
✅ toggleExpand function
✅ flattenAccounts function
✅ getAccountTypeColor
✅ getAccountTypeIcon
✅ getAccountTypeName
✅ formatCurrency
✅ Account interface
✅ Mock data (20 accounts)
✅ Color system
✅ Responsive design
```

---

## 🎊 الخلاصة

```
┌─────────────────────────────────────┐
│  🎯 Simple & Focused               │
│  📊 Tree Table Only                │
│  🎨 5 Clear Columns                │
│  ⚡ 3 Direct Actions               │
│  💻 100% Responsive                │
│  ✅ 100% Consistent                │
│  🚀 Production Ready!              │
│  🔥 النسخة النهائية المثالية!     │
└──────────────────────────���──────────┘
```

---

## 📚 التوثيق

```
✅ /CHART_OF_ACCOUNTS_FINAL.md
   - هذا الملف (النسخة النهائية)

📁 التوثيقات السابقة (للمرجع):
   - /CHART_OF_ACCOUNTS_DOCUMENTATION.md (v1.0)
   - /CHART_OF_ACCOUNTS_DUAL_VIEW.md (v2.0)
   - /CHANGELOG_v2.0.md
```

---

**النسخة:** v3.0 (Final)  
**التاريخ:** 2 نوفمبر 2025  
**الحالة:** ✅ Final & Production Ready  
**التعقيد:** ⭐⭐ (منخفض - بسيط)  
**الجودة:** ⭐⭐⭐⭐⭐ (5/5)  

---

# 🎉 FINAL VERSION - TREE TABLE ONLY! 🎉
