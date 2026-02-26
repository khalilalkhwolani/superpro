import { useState } from 'react';
import { 
  Bell,
  Calendar,
  MessageSquare,
  AlertCircle,
  CheckCircle2,
  XCircle,
  Plus,
  Settings,
  Clock,
  Mail,
  Edit,
  Zap,
  Power
} from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Switch } from '@/shared/components/ui/switch';
import { Checkbox } from '@/shared/components/ui/checkbox';
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
} from '@/shared/components/ui/dialog';
import { Textarea } from '@/shared/components/ui/textarea';

interface AutomationRule {
  id: string;
  title: string;
  description: string;
  icon: React.ReactNode;
  color: string;
  bgColor: string;
  borderColor: string;
  daysInput?: number;
  enabled: boolean;
  template?: string;
}

export default function CollectionAutomation() {
  const [isAutomationEnabled, setIsAutomationEnabled] = useState(true);
  const [isTemplateModalOpen, setIsTemplateModalOpen] = useState(false);
  const [currentEditingRule, setCurrentEditingRule] = useState<AutomationRule | null>(null);
  const [messageTemplate, setMessageTemplate] = useState('');
  
  // Global settings
  const [stopOutsideWorkHours, setStopOutsideWorkHours] = useState(true);
  const [skipHolidays, setSkipHolidays] = useState(true);
  const [sendDailySummary, setSendDailySummary] = useState(false);

  // Automation Rules
  const [rules, setRules] = useState<AutomationRule[]>([
    {
      id: '1',
      title: 'التذكير الأول (رسالة ودية)',
      description: 'أرسل رسالة عندما يكون الاستحقاق بعد',
      icon: <MessageSquare className="w-5 h-5" />,
      color: 'text-blue-600',
      bgColor: 'bg-blue-50',
      borderColor: 'border-blue-200',
      daysInput: 3,
      enabled: true,
      template: 'عزيزنا العميل،\nنود تذكيركم بأن لديكم فاتورة مستحقة بعد {days} أيام بمبلغ {amount} ريال.\nشكراً لتعاونكم.',
    },
    {
      id: '2',
      title: 'تذكير يوم الاستحقاق',
      description: 'أرسل رسالة في نفس يوم استحقاق الفاتورة',
      icon: <Calendar className="w-5 h-5" />,
      color: 'text-green-600',
      bgColor: 'bg-green-50',
      borderColor: 'border-green-200',
      enabled: true,
      template: 'عزيزنا العميل،\nنود إعلامكم بأن فاتورتكم مستحقة اليوم بمبلغ {amount} ريال.\nيرجى السداد في أقرب وقت.',
    },
    {
      id: '3',
      title: 'التصعيد الأول (تأخر بسيط)',
      description: 'أرسل رسالة متابعة بعد',
      icon: <Bell className="w-5 h-5" />,
      color: 'text-orange-600',
      bgColor: 'bg-orange-50',
      borderColor: 'border-orange-200',
      daysInput: 7,
      enabled: true,
      template: 'عزيزنا العميل،\nلديكم فاتورة متأخرة منذ {days} أيام بمبلغ {amount} ريال.\nنرجو منكم التواصل معنا لترتيب السداد.',
    },
    {
      id: '4',
      title: 'التصعيد النهائي (تأخر حرج)',
      description: 'أرسل إشعاراً داخلياً للمدير بعد',
      icon: <AlertCircle className="w-5 h-5" />,
      color: 'text-red-600',
      bgColor: 'bg-red-50',
      borderColor: 'border-red-200',
      daysInput: 30,
      enabled: false,
      template: 'تنبيه: العميل {customer} لديه فاتورة متأخرة منذ {days} يوم بمبلغ {amount} ريال.\nيتطلب تدخل إداري عاجل.',
    },
  ]);

  // Update rule enabled state
  const toggleRule = (ruleId: string) => {
    setRules(rules.map(rule => 
      rule.id === ruleId ? { ...rule, enabled: !rule.enabled } : rule
    ));
  };

  // Update rule days input
  const updateRuleDays = (ruleId: string, days: number) => {
    setRules(rules.map(rule => 
      rule.id === ruleId ? { ...rule, daysInput: days } : rule
    ));
  };

  // Open template editor
  const openTemplateEditor = (rule: AutomationRule) => {
    setCurrentEditingRule(rule);
    setMessageTemplate(rule.template || '');
    setIsTemplateModalOpen(true);
  };

  // Save template
  const saveTemplate = () => {
    if (currentEditingRule) {
      setRules(rules.map(rule => 
        rule.id === currentEditingRule.id 
          ? { ...rule, template: messageTemplate } 
          : rule
      ));
      setIsTemplateModalOpen(false);
      setCurrentEditingRule(null);
      setMessageTemplate('');
    }
  };

  // Add new rule
  const addNewRule = () => {
    alert('🎯 إضافة قاعدة جديدة\n\nسيتم فتح معالج إنشاء قاعدة مخصصة...');
  };

  return (
    <div className="p-4 md:p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="mb-6">
        <h1 className="text-[#5B21B6] mb-2 flex items-center gap-2">
          <Zap className="w-8 h-8" />
          أتمتة التحصيل
        </h1>
        <p className="text-gray-600 text-sm md:text-base">
          إعداد قواعد ومسارات التصعيد لإرسال تذكيرات الديون بشكل آلي
        </p>
      </div>

      {/* Master Control Switch */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div className="flex items-center gap-4">
            <div className={`w-14 h-14 rounded-full flex items-center justify-center ${
              isAutomationEnabled 
                ? 'bg-gradient-to-br from-[#10B981] to-[#059669]' 
                : 'bg-gradient-to-br from-gray-400 to-gray-500'
            }`}>
              <Power className="w-7 h-7 text-white" />
            </div>
            <div>
              <h3 className="font-semibold text-gray-900 mb-1">
                تفعيل محرك التذكير الآلي بالديون
              </h3>
              <div className="flex items-center gap-2">
                {isAutomationEnabled ? (
                  <>
                    <CheckCircle2 className="w-4 h-4 text-green-600" />
                    <span className="text-sm font-medium text-green-600">النظام نشط</span>
                  </>
                ) : (
                  <>
                    <XCircle className="w-4 h-4 text-red-600" />
                    <span className="text-sm font-medium text-red-600">النظام متوقف</span>
                  </>
                )}
              </div>
            </div>
          </div>
          <div className="flex items-center gap-3">
            <Switch
              checked={isAutomationEnabled}
              onCheckedChange={setIsAutomationEnabled}
              className="data-[state=checked]:bg-[#10B981]"
            />
          </div>
        </div>

        {!isAutomationEnabled && (
          <div className="mt-4 p-3 bg-orange-50 border border-orange-200 rounded-lg">
            <p className="text-sm text-orange-800 flex items-center gap-2">
              <AlertCircle className="w-4 h-4" />
              تنبيه: جميع التذكيرات التلقائية متوقفة حالياً. قم بتفعيل النظام لبدء العمل.
            </p>
          </div>
        )}
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
        {/* Main Content: Rules Engine */}
        <div className="lg:col-span-2 space-y-4">
          <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-3 md:p-6">
            <h2 className="font-semibold text-gray-900 mb-4 flex items-center gap-2">
              <Settings className="w-5 h-5 text-[#5B21B6]" />
              قواعد ومسارات التصعيد
            </h2>

            <div className="space-y-4">
              {rules.map((rule, index) => (
                <div
                  key={rule.id}
                  className={`relative border-2 rounded-xl p-3 md:p-4 transition-all ${
                    rule.enabled 
                      ? `${rule.borderColor} bg-gradient-to-r ${rule.bgColor} to-white` 
                      : 'border-gray-200 bg-gray-50 opacity-60'
                  }`}
                >
                  {/* Rule Number Badge */}
                  <div className={`absolute -top-2 md:-top-3 -right-2 md:-right-3 w-6 h-6 md:w-8 md:h-8 rounded-full flex items-center justify-center text-white text-xs md:text-sm font-bold ${
                    rule.enabled 
                      ? 'bg-gradient-to-br from-[#5B21B6] to-[#7C3AED]'
                      : 'bg-gray-400'
                  }`}>
                    {index + 1}
                  </div>

                  <div className="flex items-start justify-between gap-2 md:gap-4 mb-3">
                    <div className="flex items-center gap-2 md:gap-3 flex-1 min-w-0">
                      <div className={`w-8 h-8 md:w-10 md:h-10 rounded-lg flex items-center justify-center flex-shrink-0 ${rule.enabled ? rule.bgColor : 'bg-gray-200'}`}>
                        <span className={rule.enabled ? rule.color : 'text-gray-500'}>
                          {rule.icon}
                        </span>
                      </div>
                      <div className="flex-1 min-w-0">
                        <h3 className={`font-semibold mb-1 text-sm md:text-base ${rule.enabled ? 'text-gray-900' : 'text-gray-500'}`}>
                          {rule.title}
                        </h3>
                        <div className="flex flex-col sm:flex-row sm:items-center gap-2">
                          <p className={`text-xs md:text-sm ${rule.enabled ? 'text-gray-700' : 'text-gray-500'}`}>
                            {rule.description}
                          </p>
                          {rule.daysInput !== undefined && (
                            <div className="flex items-center gap-1 md:gap-2">
                              <Input
                                type="number"
                                value={rule.daysInput}
                                onChange={(e) => updateRuleDays(rule.id, parseInt(e.target.value) || 0)}
                                disabled={!rule.enabled}
                                className="w-12 md:w-16 text-center h-7 md:h-8 text-sm"
                                min="1"
                              />
                              <span className={`text-xs md:text-sm whitespace-nowrap ${rule.enabled ? 'text-gray-700' : 'text-gray-500'}`}>
                                {rule.id === '1' ? 'أيام' : 'أيام من التأخير'}
                              </span>
                            </div>
                          )}
                        </div>
                      </div>
                    </div>

                    {/* Enable/Disable Switch */}
                    <div className="flex-shrink-0">
                      <Switch
                        checked={rule.enabled}
                        onCheckedChange={() => toggleRule(rule.id)}
                        className="data-[state=checked]:bg-[#10B981]"
                      />
                    </div>
                  </div>

                  {/* Action Button */}
                  {rule.enabled && (
                    <div className="flex justify-end mt-3 pt-3 border-t border-gray-200">
                      <Button
                        size="sm"
                        variant="outline"
                        onClick={() => openTemplateEditor(rule)}
                        className={`${rule.color} hover:${rule.bgColor} hover:border-current text-xs md:text-sm`}
                      >
                        <Edit className="w-3 h-3 md:w-4 md:h-4 ml-2" />
                        {rule.id === '4' ? 'تعديل الإشعار' : 'تعديل قالب الرسالة'}
                      </Button>
                    </div>
                  )}
                </div>
              ))}

              {/* Add New Rule Button */}
              <Button
                variant="outline"
                onClick={addNewRule}
                className="w-full border-2 border-dashed border-[#5B21B6] text-[#5B21B6] hover:bg-purple-50 py-4 md:py-6 text-sm md:text-base"
              >
                <Plus className="w-4 h-4 md:w-5 md:h-5 ml-2" />
                إضافة قاعدة جديدة
              </Button>
            </div>
          </div>
        </div>

        {/* Global Settings Sidebar */}
        <div className="lg:col-span-1">
          <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-3 md:p-6 sticky top-6">
            <h2 className="font-semibold text-gray-900 mb-4 flex items-center gap-2">
              <Settings className="w-5 h-5 text-[#5B21B6]" />
              إعدادات عامة
            </h2>

            <div className="space-y-4">
              {/* Setting 1: Work Hours */}
              <div className="flex items-start gap-3 p-3 rounded-lg border border-gray-200 hover:border-purple-300 transition-colors">
                <Checkbox
                  id="work-hours"
                  checked={stopOutsideWorkHours}
                  onCheckedChange={(checked) => setStopOutsideWorkHours(checked as boolean)}
                  className="mt-1"
                />
                <div className="flex-1">
                  <Label
                    htmlFor="work-hours"
                    className="text-sm font-medium text-gray-900 cursor-pointer flex items-center gap-2"
                  >
                    <Clock className="w-4 h-4 text-blue-500" />
                    إيقاف الإرسال خارج أوقات العمل
                  </Label>
                  <p className="text-xs text-gray-600 mt-1">
                    (9 صباحاً - 5 مساءً)
                  </p>
                </div>
              </div>

              {/* Setting 2: Holidays */}
              <div className="flex items-start gap-3 p-3 rounded-lg border border-gray-200 hover:border-purple-300 transition-colors">
                <Checkbox
                  id="holidays"
                  checked={skipHolidays}
                  onCheckedChange={(checked) => setSkipHolidays(checked as boolean)}
                  className="mt-1"
                />
                <div className="flex-1">
                  <Label
                    htmlFor="holidays"
                    className="text-sm font-medium text-gray-900 cursor-pointer flex items-center gap-2"
                  >
                    <Calendar className="w-4 h-4 text-green-500" />
                    لا ترسل رسائل في أيام العطل
                  </Label>
                  <p className="text-xs text-gray-600 mt-1">
                    العطل الرسمية فقط
                  </p>
                </div>
              </div>

              {/* Setting 3: Daily Summary */}
              <div className="flex items-start gap-3 p-3 rounded-lg border border-gray-200 hover:border-purple-300 transition-colors">
                <Checkbox
                  id="daily-summary"
                  checked={sendDailySummary}
                  onCheckedChange={(checked) => setSendDailySummary(checked as boolean)}
                  className="mt-1"
                />
                <div className="flex-1">
                  <Label
                    htmlFor="daily-summary"
                    className="text-sm font-medium text-gray-900 cursor-pointer flex items-center gap-2"
                  >
                    <Mail className="w-4 h-4 text-purple-500" />
                    أرسل ملخصاً يومياً للمدير
                  </Label>
                  <p className="text-xs text-gray-600 mt-1">
                    بالرسائل المرسلة عبر البريد
                  </p>
                </div>
              </div>

              {/* Statistics Summary */}
              <div className="mt-6 pt-6 border-t border-gray-200">
                <h3 className="text-sm font-semibold text-gray-700 mb-3">إحصائيات سريعة</h3>
                <div className="space-y-2">
                  <div className="flex justify-between items-center">
                    <span className="text-xs text-gray-600">قواعد نشطة</span>
                    <span className="text-sm font-bold text-green-600">
                      {rules.filter(r => r.enabled).length} / {rules.length}
                    </span>
                  </div>
                  <div className="flex justify-between items-center">
                    <span className="text-xs text-gray-600">رسائل مرسلة اليوم</span>
                    <span className="text-sm font-bold text-blue-600">127</span>
                  </div>
                  <div className="flex justify-between items-center">
                    <span className="text-xs text-gray-600">معدل الاستجابة</span>
                    <span className="text-sm font-bold text-purple-600">68%</span>
                  </div>
                </div>
              </div>

              {/* Save Button */}
              <Button 
                className="w-full bg-[#5B21B6] hover:bg-[#4C1D95] text-white mt-4"
                onClick={() => alert('✅ تم حفظ الإعدادات بنجاح!')}
              >
                <CheckCircle2 className="w-4 h-4 ml-2" />
                حفظ جميع الإعدادات
              </Button>
            </div>
          </div>
        </div>
      </div>

      {/* Template Editor Modal */}
      <Dialog open={isTemplateModalOpen} onOpenChange={setIsTemplateModalOpen}>
        <DialogContent className="max-w-2xl" dir="rtl">
          <DialogHeader>
            <DialogTitle className="text-xl text-[#5B21B6] flex items-center gap-2">
              <Edit className="w-6 h-6" />
              تعديل {currentEditingRule?.id === '4' ? 'الإشعار' : 'قالب الرسالة'}
            </DialogTitle>
            <DialogDescription>
              {currentEditingRule?.title}
            </DialogDescription>
          </DialogHeader>

          <div className="space-y-4 mt-4">
            {/* Template Editor */}
            <div className="space-y-2">
              <Label htmlFor="message-template">نص {currentEditingRule?.id === '4' ? 'الإشعار' : 'الرسالة'}</Label>
              <Textarea
                id="message-template"
                value={messageTemplate}
                onChange={(e) => setMessageTemplate(e.target.value)}
                rows={8}
                placeholder="اكتب نص الرسالة هنا..."
                className="resize-none"
              />
            </div>

            {/* Template Variables Helper */}
            <div className="bg-blue-50 border border-blue-200 rounded-lg p-4">
              <h4 className="text-sm font-semibold text-blue-900 mb-2">المتغيرات المتاحة:</h4>
              <div className="grid grid-cols-2 gap-2 text-xs">
                <div className="flex items-center gap-2">
                  <code className="bg-white px-2 py-1 rounded border border-blue-300 text-blue-700">
                    {'{customer}'}
                  </code>
                  <span className="text-blue-700">اسم العميل</span>
                </div>
                <div className="flex items-center gap-2">
                  <code className="bg-white px-2 py-1 rounded border border-blue-300 text-blue-700">
                    {'{amount}'}
                  </code>
                  <span className="text-blue-700">المبلغ المستحق</span>
                </div>
                <div className="flex items-center gap-2">
                  <code className="bg-white px-2 py-1 rounded border border-blue-300 text-blue-700">
                    {'{days}'}
                  </code>
                  <span className="text-blue-700">عدد الأيام</span>
                </div>
                <div className="flex items-center gap-2">
                  <code className="bg-white px-2 py-1 rounded border border-blue-300 text-blue-700">
                    {'{invoice}'}
                  </code>
                  <span className="text-blue-700">رقم الفاتورة</span>
                </div>
              </div>
            </div>

            {/* Preview */}
            {messageTemplate && (
              <div className="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <h4 className="text-sm font-semibold text-gray-700 mb-2">معاينة:</h4>
                <p className="text-sm text-gray-800 whitespace-pre-wrap">
                  {messageTemplate
                    .replace('{customer}', 'شركة المواد الغذائية')
                    .replace('{amount}', '5,000.00')
                    .replace('{days}', currentEditingRule?.daysInput?.toString() || '3')
                    .replace('{invoice}', 'INV-2025-0145')
                  }
                </p>
              </div>
            )}

            {/* Action Buttons */}
            <div className="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
              <Button 
                variant="outline"
                onClick={() => {
                  setIsTemplateModalOpen(false);
                  setCurrentEditingRule(null);
                  setMessageTemplate('');
                }}
              >
                إلغاء
              </Button>
              <Button 
                className="bg-[#10B981] hover:bg-[#059669] text-white"
                onClick={saveTemplate}
                disabled={!messageTemplate.trim()}
              >
                <CheckCircle2 className="w-4 h-4 ml-2" />
                حفظ القالب
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  );
}

