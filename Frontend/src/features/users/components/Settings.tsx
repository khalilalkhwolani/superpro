import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Textarea } from '@/shared/components/ui/textarea';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/shared/components/ui/tabs';
import { Upload, Building2, FileText, MapPin, Users } from 'lucide-react';

export default function Settings() {
  const [activeTab, setActiveTab] = useState('company');
  const [logoPreview, setLogoPreview] = useState<string>('');
  
  const [companyData, setCompanyData] = useState({
    name: 'سوبر ماركت الأمل',
    registrationNumber: '1234567890',
    phone: '0501234567',
    address: 'الرياض، حي النخيل، شارع الملك فهد',
  });

  const handleLogoUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      const reader = new FileReader();
      reader.onloadend = () => {
        setLogoPreview(reader.result as string);
      };
      reader.readAsDataURL(file);
    }
  };

  const handleSaveChanges = () => {
    console.log('Saving company data:', companyData);
    alert('تم حفظ التغييرات بنجاح');
  };

  return (
    <div className="px-[10px] py-[32px]">
      {/* Header */}
      <div className="mb-8">
        <h1 className="text-[#5B21B6] mb-2">إعدادات النظام</h1>
        <p className="text-gray-600">إدارة وتخصيص إعدادات النظام والشركة</p>
      </div>

      {/* Tabbed Content */}
      <Tabs value={activeTab} onValueChange={setActiveTab} className="w-full" dir="rtl">
        <TabsList className="w-full justify-start bg-white border-b rounded-none h-auto p-0 mb-6">
          <TabsTrigger
            value="company"
            className="data-[state=active]:border-b-2 data-[state=active]:border-[#5B21B6] data-[state=active]:text-[#5B21B6] rounded-none px-6 py-3 text-gray-600"
          >
            <Building2 className="w-5 h-5 ml-2" />
            معلومات الشركة
          </TabsTrigger>
          <TabsTrigger
            value="tax"
            className="data-[state=active]:border-b-2 data-[state=active]:border-[#5B21B6] data-[state=active]:text-[#5B21B6] rounded-none px-6 py-3 text-gray-600"
          >
            <FileText className="w-5 h-5 ml-2" />
            إعدادات الضرائب والفواتير
          </TabsTrigger>
          <TabsTrigger
            value="branches"
            className="data-[state=active]:border-b-2 data-[state=active]:border-[#5B21B6] data-[state=active]:text-[#5B21B6] rounded-none px-6 py-3 text-gray-600"
          >
            <MapPin className="w-5 h-5 ml-2" />
            الفروع والمخازن
          </TabsTrigger>
          <TabsTrigger
            value="users"
            className="data-[state=active]:border-b-2 data-[state=active]:border-[#5B21B6] data-[state=active]:text-[#5B21B6] rounded-none px-6 py-3 text-gray-600"
          >
            <Users className="w-5 h-5 ml-2" />
            إعدادات المستخدمين
          </TabsTrigger>
        </TabsList>

        {/* Tab Content: Company Information */}
        <TabsContent value="company" className="mt-0">
          <Card className="border-none shadow-md">
            <CardHeader className="bg-[#f4f6f8]">
              <CardTitle className="text-[#5B21B6]">بيانات الشركة</CardTitle>
            </CardHeader>
            <CardContent className="p-6">
              <div className="space-y-8">
                {/* Logo Upload Section */}
                <div className="space-y-3">
                  <Label className="text-gray-700">شعار الشركة</Label>
                  <div className="flex items-start gap-6">
                    {/* Logo Preview */}
                    <div className="w-32 h-32 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50 overflow-hidden">
                      {logoPreview ? (
                        <img
                          src={logoPreview}
                          alt="Company Logo"
                          className="w-full h-full object-contain"
                        />
                      ) : (
                        <div className="text-center">
                          <Building2 className="w-12 h-12 text-gray-300 mx-auto mb-2" />
                          <p className="text-xs text-gray-400">الشعار</p>
                        </div>
                      )}
                    </div>

                    {/* Upload Button */}
                    <div className="flex-1 space-y-3">
                      <div>
                        <input
                          type="file"
                          id="logo-upload"
                          accept="image/*"
                          onChange={handleLogoUpload}
                          className="hidden"
                        />
                        <Button
                          type="button"
                          variant="outline"
                          onClick={() => document.getElementById('logo-upload')?.click()}
                          className="border-gray-300"
                        >
                          <Upload className="w-4 h-4 ml-2" />
                          رفع الشعار
                        </Button>
                      </div>
                      <p className="text-sm text-gray-500">
                        الصيغ المدعومة: JPG, PNG, SVG (الحد الأقصى 2MB)
                      </p>
                      <p className="text-sm text-gray-500">
                        الحجم الموصى به: 200x200 بكسل
                      </p>
                    </div>
                  </div>
                </div>

                {/* Company Name */}
                <div className="space-y-2">
                  <Label htmlFor="companyName" className="text-gray-700">
                    اسم السوبر ماركت <span className="text-red-500">*</span>
                  </Label>
                  <Input
                    id="companyName"
                    value={companyData.name}
                    onChange={(e) => setCompanyData({ ...companyData, name: e.target.value })}
                    placeholder="سوبر ماركت الأمل"
                    className="bg-white border-gray-300"
                  />
                </div>

                {/* Registration Number */}
                <div className="space-y-2">
                  <Label htmlFor="registrationNumber" className="text-gray-700">
                    رقم السجل التجاري <span className="text-red-500">*</span>
                  </Label>
                  <Input
                    id="registrationNumber"
                    value={companyData.registrationNumber}
                    onChange={(e) => setCompanyData({ ...companyData, registrationNumber: e.target.value })}
                    placeholder="1234567890"
                    className="bg-white border-gray-300"
                    dir="ltr"
                  />
                </div>

                {/* Phone Number */}
                <div className="space-y-2">
                  <Label htmlFor="phone" className="text-gray-700">
                    رقم الهاتف <span className="text-red-500">*</span>
                  </Label>
                  <Input
                    id="phone"
                    type="tel"
                    value={companyData.phone}
                    onChange={(e) => setCompanyData({ ...companyData, phone: e.target.value })}
                    placeholder="05XXXXXXXX"
                    className="bg-white border-gray-300"
                    dir="ltr"
                  />
                </div>

                {/* Address */}
                <div className="space-y-2">
                  <Label htmlFor="address" className="text-gray-700">
                    العنوان <span className="text-red-500">*</span>
                  </Label>
                  <Textarea
                    id="address"
                    value={companyData.address}
                    onChange={(e) => setCompanyData({ ...companyData, address: e.target.value })}
                    placeholder="الرياض، حي النخيل، شارع الملك فهد..."
                    className="bg-white border-gray-300 min-h-[100px] resize-none"
                    rows={4}
                  />
                </div>

                {/* Save Button */}
                <div className="flex justify-end pt-4 border-t">
                  <Button
                    onClick={handleSaveChanges}
                    className="bg-[#10B981] hover:bg-[#059669] text-white px-8"
                  >
                    حفظ التغييرات
                  </Button>
                </div>
              </div>
            </CardContent>
          </Card>
        </TabsContent>

        {/* Tab Content: Tax & Invoice Settings */}
        <TabsContent value="tax" className="mt-0">
          <Card className="border-none shadow-md">
            <CardContent className="p-12">
              <div className="text-center text-gray-500">
                <FileText className="w-16 h-16 text-gray-300 mx-auto mb-4" />
                <p className="text-lg">سيتم تصميم محتوى هذا القسم لاحقاً</p>
                <p className="text-sm mt-2">إعدادات الضرائب والفواتير ستكون متاحة قريباً</p>
              </div>
            </CardContent>
          </Card>
        </TabsContent>

        {/* Tab Content: Branches & Warehouses */}
        <TabsContent value="branches" className="mt-0">
          <Card className="border-none shadow-md">
            <CardContent className="p-12">
              <div className="text-center text-gray-500">
                <MapPin className="w-16 h-16 text-gray-300 mx-auto mb-4" />
                <p className="text-lg">سيتم تصميم محتوى هذا القسم لاحقاً</p>
                <p className="text-sm mt-2">إدارة الفروع والمخازن ستكون متاحة قريباً</p>
              </div>
            </CardContent>
          </Card>
        </TabsContent>

        {/* Tab Content: User Settings */}
        <TabsContent value="users" className="mt-0">
          <Card className="border-none shadow-md">
            <CardContent className="p-12">
              <div className="text-center text-gray-500">
                <Users className="w-16 h-16 text-gray-300 mx-auto mb-4" />
                <p className="text-lg">سيتم تصميم محتوى هذا القسم لاحقاً</p>
                <p className="text-sm mt-2">إعدادات المستخدمين والصلاحيا�� ستكون متاحة قريباً</p>
              </div>
            </CardContent>
          </Card>
        </TabsContent>
      </Tabs>
    </div>
  );
}

