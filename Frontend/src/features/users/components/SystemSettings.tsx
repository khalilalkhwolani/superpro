import React, { useState, useEffect } from 'react';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Upload, Save, Building2 } from 'lucide-react';
import { Label } from '@/shared/components/ui/label';
import { Input } from '@/shared/components/ui/input';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';

interface Settings {
  companyName: string;
  companyLogo: string;
  address: string;
  phone: string;
  email: string;
  taxNumber: string;
  currency: string;
  timezone: string;
  dateFormat: string;
}

const SystemSettings: React.FC = () => {
  // ============================================
  // STATE MANAGEMENT
  // ============================================
  const [settings, setSettings] = useState<Settings>({
    companyName: 'سوبرماركت الأمل',
    companyLogo: '',
    address: 'شارع الملك فهد، الرياض 12345',
    phone: '+966 11 123 4567',
    email: 'info@alamal-supermarket.com',
    taxNumber: '300123456789003',
    currency: 'SAR',
    timezone: 'Asia/Riyadh',
    dateFormat: 'DD/MM/YYYY',
  });

  const [isLoading, setIsLoading] = useState<boolean>(true);
  const [isSaving, setIsSaving] = useState<boolean>(false);
  const [logoPreview, setLogoPreview] = useState<string>('');

  // ============================================
  // API FUNCTIONS
  // ============================================
  const fetchSettings = async () => {
    try {
      // API call to GET /api/settings goes here
      // Example: const response = await fetch('/api/settings');
      // const data = await response.json();
      // setSettings(data);

      // MOCK DATA - Using initial state values
      // Simulate API delay
      await new Promise((resolve) => setTimeout(resolve, 500));

      // Settings already initialized in state
      console.log('Settings loaded successfully');
    } catch (error) {
      // TODO: Handle API error (e.g., show notification)
      console.error('Error fetching settings:', error);
    } finally {
      setIsLoading(false);
    }
  };

  const saveSettings = async () => {
    setIsSaving(true);
    try {
      // API call to PUT /api/settings goes here
      // Example: const response = await fetch('/api/settings', {
      //   method: 'PUT',
      //   headers: { 'Content-Type': 'application/json' },
      //   body: JSON.stringify(settings),
      // });
      // const data = await response.json();

      // MOCK - Simulate API delay
      await new Promise((resolve) => setTimeout(resolve, 1000));

      console.log('Settings saved successfully:', settings);
      // TODO: Show success notification
      alert('تم حفظ الإعدادات بنجاح!');
    } catch (error) {
      // TODO: Handle API error (e.g., show error notification)
      console.error('Error saving settings:', error);
      alert('حدث خطأ أثناء حفظ الإعدادات');
    } finally {
      setIsSaving(false);
    }
  };

  // ============================================
  // COMPONENT LIFECYCLE
  // ============================================
  useEffect(() => {
    fetchSettings();
  }, []);

  // ============================================
  // EVENT HANDLERS
  // ============================================
  const handleChange = (field: keyof Settings, value: string) => {
    setSettings((prev) => ({
      ...prev,
      [field]: value,
    }));
  };

  const handleImageUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    // TODO: Implement image upload logic
    // Example: Upload to server, get URL, update settings.companyLogo
    const file = e.target.files?.[0];
    if (file) {
      console.log('Image file selected:', file.name);

      // Create preview
      const reader = new FileReader();
      reader.onloadend = () => {
        setLogoPreview(reader.result as string);
        setSettings((prev) => ({
          ...prev,
          companyLogo: reader.result as string,
        }));
      };
      reader.readAsDataURL(file);

      // TODO: Upload to server
      // const formData = new FormData();
      // formData.append('logo', file);
      // await fetch('/api/upload/logo', { method: 'POST', body: formData });
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    saveSettings();
  };

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen">
      {/* Header - CLONED FROM PREVIOUS SCREENS */}
      <div className="mb-8">
        <h1 className="text-[#5B21B6] mb-2 text-right">⚙️ إعدادات النظام</h1>
        <p className="text-gray-600">إدارة الإعدادات العامة للنظام ومعلومات الشركة</p>
      </div>

      {/* Loading State */}
      {isLoading && (
        <div className="text-center py-12">
          <div className="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-[#5B21B6]"></div>
          <p className="text-gray-600 mt-4">جاري التحميل...</p>
        </div>
      )}

      {/* Main Content Card - CLONED CONTAINER STYLE */}
      {!isLoading && (
        <Card>
          <CardContent className="p-6">
            <form onSubmit={handleSubmit}>
              {/* Section 1: Company Information */}
              <div className="mb-8">
                <h3 className="text-gray-900 mb-6 pb-3 border-b border-gray-200 flex items-center gap-2">
                  <Building2 className="w-5 h-5 text-[#5B21B6]" />
                  <span>معلومات الشركة</span>
                </h3>

                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                  {/* Company Name */}
                  <div>
                    <Label htmlFor="companyName" className="text-gray-700 mb-2 block">
                      اسم الشركة / السوبرماركت
                    </Label>
                    <Input
                      id="companyName"
                      type="text"
                      value={settings.companyName}
                      onChange={(e) => handleChange('companyName', e.target.value)}
                      className="w-full"
                      placeholder="أدخل اسم الشركة"
                    />
                  </div>

                  {/* Tax Number */}
                  <div>
                    <Label htmlFor="taxNumber" className="text-gray-700 mb-2 block">
                      الرقم الضريبي
                    </Label>
                    <Input
                      id="taxNumber"
                      type="text"
                      value={settings.taxNumber}
                      onChange={(e) => handleChange('taxNumber', e.target.value)}
                      className="w-full"
                      placeholder="أدخل الرقم الضريبي"
                      dir="ltr"
                    />
                  </div>

                  {/* Address */}
                  <div>
                    <Label htmlFor="address" className="text-gray-700 mb-2 block">
                      العنوان
                    </Label>
                    <Input
                      id="address"
                      type="text"
                      value={settings.address}
                      onChange={(e) => handleChange('address', e.target.value)}
                      className="w-full"
                      placeholder="أدخل عنوان الشركة"
                    />
                  </div>

                  {/* Phone */}
                  <div>
                    <Label htmlFor="phone" className="text-gray-700 mb-2 block">
                      رقم الهاتف
                    </Label>
                    <Input
                      id="phone"
                      type="tel"
                      value={settings.phone}
                      onChange={(e) => handleChange('phone', e.target.value)}
                      className="w-full"
                      placeholder="أدخل رقم الهاتف"
                      dir="ltr"
                    />
                  </div>

                  {/* Email */}
                  <div>
                    <Label htmlFor="email" className="text-gray-700 mb-2 block">
                      البريد الإلكتروني
                    </Label>
                    <Input
                      id="email"
                      type="email"
                      value={settings.email}
                      onChange={(e) => handleChange('email', e.target.value)}
                      className="w-full"
                      placeholder="أدخل البريد الإلكتروني"
                      dir="ltr"
                    />
                  </div>

                  {/* Company Logo Upload */}
                  <div>
                    <Label htmlFor="companyLogo" className="text-gray-700 mb-2 block">
                      شعار الشركة
                    </Label>
                    <div className="flex items-center gap-4">
                      {/* Logo Preview */}
                      {(logoPreview || settings.companyLogo) && (
                        <div className="w-16 h-16 border-2 border-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                          <img
                            src={logoPreview || settings.companyLogo}
                            alt="Company Logo"
                            className="w-full h-full object-cover"
                          />
                        </div>
                      )}

                      {/* Upload Button */}
                      <label
                        htmlFor="companyLogo"
                        className="flex-1 cursor-pointer bg-white border-2 border-dashed border-gray-300 hover:border-[#5B21B6] rounded-lg p-4 transition-colors"
                      >
                        <div className="flex items-center justify-center gap-2 text-gray-600">
                          <Upload className="w-5 h-5" />
                          <span className="text-sm">
                            {logoPreview || settings.companyLogo
                              ? 'تغيير الشعار'
                              : 'رفع شعار الشركة'}
                          </span>
                        </div>
                        <input
                          id="companyLogo"
                          type="file"
                          accept="image/*"
                          onChange={handleImageUpload}
                          className="hidden"
                        />
                      </label>
                    </div>
                    <p className="text-xs text-gray-500 mt-2">
                      يفضل استخدام صورة بأبعاد 200x200 بكسل (PNG, JPG)
                    </p>
                  </div>
                </div>
              </div>

              {/* Section 2: Regional Settings */}
              <div className="mb-8">
                <h3 className="text-gray-900 mb-6 pb-3 border-b border-gray-200">
                  الإعدادات الإقليمية
                </h3>

                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                  {/* Currency */}
                  <div>
                    <Label htmlFor="currency" className="text-gray-700 mb-2 block">
                      العملة الرئيسية
                    </Label>
                    <Select
                      value={settings.currency}
                      onValueChange={(value) => handleChange('currency', value)}
                    >
                      <SelectTrigger id="currency" className="w-full">
                        <SelectValue placeholder="اختر العملة" />
                      </SelectTrigger>
                      <SelectContent>
                        <SelectItem value="SAR">ريال سعودي (ر.س)</SelectItem>
                        <SelectItem value="AED">درهم إماراتي (د.إ)</SelectItem>
                        <SelectItem value="KWD">دينار كويتي (د.ك)</SelectItem>
                        <SelectItem value="EGP">جنيه مصري (ج.م)</SelectItem>
                        <SelectItem value="USD">دولار أمريكي ($)</SelectItem>
                        <SelectItem value="EUR">يورو (€)</SelectItem>
                      </SelectContent>
                    </Select>
                  </div>

                  {/* Timezone */}
                  <div>
                    <Label htmlFor="timezone" className="text-gray-700 mb-2 block">
                      المنطقة الزمنية
                    </Label>
                    <Select
                      value={settings.timezone}
                      onValueChange={(value) => handleChange('timezone', value)}
                    >
                      <SelectTrigger id="timezone" className="w-full">
                        <SelectValue placeholder="اختر المنطقة الزمنية" />
                      </SelectTrigger>
                      <SelectContent>
                        <SelectItem value="Asia/Riyadh">الرياض (GMT+3)</SelectItem>
                        <SelectItem value="Asia/Dubai">دبي (GMT+4)</SelectItem>
                        <SelectItem value="Asia/Kuwait">الكويت (GMT+3)</SelectItem>
                        <SelectItem value="Africa/Cairo">القاهرة (GMT+2)</SelectItem>
                        <SelectItem value="Europe/London">لندن (GMT+0)</SelectItem>
                        <SelectItem value="America/New_York">نيويورك (GMT-5)</SelectItem>
                      </SelectContent>
                    </Select>
                  </div>

                  {/* Date Format */}
                  <div>
                    <Label htmlFor="dateFormat" className="text-gray-700 mb-2 block">
                      تنسيق التاريخ
                    </Label>
                    <Select
                      value={settings.dateFormat}
                      onValueChange={(value) => handleChange('dateFormat', value)}
                    >
                      <SelectTrigger id="dateFormat" className="w-full">
                        <SelectValue placeholder="اختر تنسيق التاريخ" />
                      </SelectTrigger>
                      <SelectContent>
                        <SelectItem value="DD/MM/YYYY">DD/MM/YYYY (31/12/2025)</SelectItem>
                        <SelectItem value="MM/DD/YYYY">MM/DD/YYYY (12/31/2025)</SelectItem>
                        <SelectItem value="YYYY-MM-DD">YYYY-MM-DD (2025-12-31)</SelectItem>
                        <SelectItem value="DD-MM-YYYY">DD-MM-YYYY (31-12-2025)</SelectItem>
                      </SelectContent>
                    </Select>
                  </div>
                </div>
              </div>

              {/* Save Button - CLONED GREEN BUTTON STYLE, ALIGNED LEFT (RTL = RIGHT) */}
              <div className="flex justify-start pt-6 border-t border-gray-200">
                <button
                  type="submit"
                  disabled={isSaving}
                  className="bg-[#10B981] hover:bg-[#059669] text-white px-6 py-3 rounded-lg flex items-center gap-2 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
                >
                  <Save className="w-5 h-5" />
                  <span>{isSaving ? 'جاري الحفظ...' : 'حفظ التغييرات'}</span>
                </button>
              </div>
            </form>
          </CardContent>
        </Card>
      )}
    </div>
  );
};

export default SystemSettings;

