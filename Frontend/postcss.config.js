// postcss.config.js - الشكل الجديد (الصحيح)
import tailwindcss from '@tailwindcss/postcss'; // <--- استيراد الحزمة الجديدة
import autoprefixer from 'autoprefixer';

export default {
  plugins: [
    tailwindcss, // <--- استخدامها بهذا الشكل
    autoprefixer,
  ],
};
