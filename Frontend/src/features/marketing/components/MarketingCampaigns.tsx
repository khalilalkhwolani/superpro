import { useState } from 'react';
import { 
  Plus, 
  Send, 
  TrendingUp, 
  Trophy,
  Eye,
  Edit,
  Trash2,
  MessageSquare,
  Mail,
  Calendar,
  Users,
  Filter,
  Search,
  Rocket,
  Clock
} from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Input } from '@/shared/components/ui/input';
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/shared/components/ui/table';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
  DialogFooter,
} from '@/shared/components/ui/dialog';
import { Label } from '@/shared/components/ui/label';
import { Textarea } from '@/shared/components/ui/textarea';
import { Badge } from '@/shared/components/ui/badge';
import { RadioGroup, RadioGroupItem } from '@/shared/components/ui/radio-group';

interface Campaign {
  id: string;
  name: string;
  channel: 'SMS' | 'WhatsApp';
  status: 'completed' | 'active' | 'scheduled';
  statusLabel: string;
  sendDate: string;
  recipients: number;
  messagesSent: number;
}

export default function MarketingCampaigns() {
  const [searchQuery, setSearchQuery] = useState('');
  const [statusFilter, setStatusFilter] = useState('all');
  const [channelFilter, setChannelFilter] = useState('all');
  const [isCreateModalOpen, setIsCreateModalOpen] = useState(false);
  
  // Form states
  const [campaignName, setCampaignName] = useState('');
  const [campaignChannel, setCampaignChannel] = useState<'SMS' | 'WhatsApp'>('SMS');
  const [audienceType, setAudienceType] = useState('all');
  const [campaignMessage, setCampaignMessage] = useState('');
  const [scheduleType, setScheduleType] = useState('now');
  const [campaignDate, setCampaignDate] = useState('');
  const [campaignTime, setCampaignTime] = useState('');

  // Sample Campaigns Data
  const campaigns: Campaign[] = [
    {
      id: '1',
      name: 'عرض الجمعة البيضاء 2025',
      channel: 'WhatsApp',
      status: 'completed',
      statusLabel: 'مكتملة',
      sendDate: '29/11/2025',
      recipients: 1250,
      messagesSent: 1250,
    },
    {
      id: '2',
      name: 'تنبيه منتجات طازجة',
      channel: 'SMS',
      status: 'active',
      statusLabel: 'نشطة',
      sendDate: '01/11/2025',
      recipients: 850,
      messagesSent: 850,
    },
    {
      id: '3',
      name: 'عروض رمضان 2026',
      channel: 'WhatsApp',
      status: 'scheduled',
      statusLabel: 'مجدولة',
      sendDate: '15/03/2026',
      recipients: 2100,
      messagesSent: 0,
    },
    {
      id: '4',
      name: 'خصومات العيد الوطني',
      channel: 'SMS',
      status: 'completed',
      statusLabel: 'مكتملة',
      sendDate: '23/09/2025',
      recipients: 1580,
      messagesSent: 1580,
    },
    {
      id: '5',
      name: 'منتجات الشتاء الجديدة',
      channel: 'WhatsApp',
      status: 'active',
      statusLabel: 'نشطة',
      sendDate: '05/11/2025',
      recipients: 950,
      messagesSent: 890,
    },
    {
      id: '6',
      name: 'تذكير بطاقة الولاء',
      channel: 'SMS',
      status: 'scheduled',
      statusLabel: 'مجدولة',
      sendDate: '10/12/2025',
      recipients: 3200,
      messagesSent: 0,
    },
  ];

  // Calculate KPI Data
  const totalCampaigns = campaigns.length;
  const messagesSentLast30Days = campaigns
    .filter(c => {
      const sendDate = new Date(c.sendDate.split('/').reverse().join('-'));
      const thirtyDaysAgo = new Date();
      thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
      return sendDate >= thirtyDaysAgo && c.status !== 'scheduled';
    })
    .reduce((sum, c) => sum + c.messagesSent, 0);

  const topCampaign = campaigns
    .filter(c => c.status === 'completed')
    .sort((a, b) => b.messagesSent - a.messagesSent)[0]?.name || 'لا يوجد';

  // Filter campaigns
  const filteredCampaigns = campaigns.filter(campaign => {
    const matchesSearch = campaign.name.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesStatus = statusFilter === 'all' || campaign.status === statusFilter;
    const matchesChannel = channelFilter === 'all' || campaign.channel === channelFilter;
    return matchesSearch && matchesStatus && matchesChannel;
  });

  // Get status color
  const getStatusColor = (status: string) => {
    switch (status) {
      case 'completed':
        return 'bg-green-100 text-green-800 border-green-300';
      case 'active':
        return 'bg-blue-100 text-blue-800 border-blue-300';
      case 'scheduled':
        return 'bg-orange-100 text-orange-800 border-orange-300';
      default:
        return 'bg-gray-100 text-gray-800 border-gray-300';
    }
  };

  // Get channel icon
  const getChannelIcon = (channel: string) => {
    return channel === 'WhatsApp' ? (
      <MessageSquare className="w-4 h-4" />
    ) : (
      <Mail className="w-4 h-4" />
    );
  };

  // Handle Create Campaign
  const handleCreateCampaign = () => {
    // Validation
    if (!campaignName || !campaignMessage) {
      alert('⚠️ الرجاء ملء جميع الحقول المطلوبة');
      return;
    }
    
    if (scheduleType === 'later' && (!campaignDate || !campaignTime)) {
      alert('⚠️ الرجاء تحديد تاريخ ووقت الإرسال');
      return;
    }

    const audienceLabel = audienceType === 'all' 
      ? 'كل العملاء' 
      : audienceType === 'specific'
      ? 'عملاء محددون'
      : 'عملاء لم يشتروا منذ 30 يوم';

    const scheduleText = scheduleType === 'now' 
      ? 'سيتم الإرسال فوراً' 
      : `مجدولة لـ ${campaignDate} الساعة ${campaignTime}`;
    
    alert(`✅ تم إنشاء الحملة بنجاح!\nالاسم: ${campaignName}\nالقناة: ${campaignChannel}\nالجمهور: ${audienceLabel}\n${scheduleText}`);
    
    // Reset form
    setIsCreateModalOpen(false);
    setCampaignName('');
    setCampaignChannel('SMS');
    setAudienceType('all');
    setCampaignMessage('');
    setScheduleType('now');
    setCampaignDate('');
    setCampaignTime('');
  };

  return (
    <div className="p-4 md:p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="flex items-start justify-between mb-8">
        <div>
          <h1 className="text-[#5B21B6] mb-2 text-right">🎯 الحملات التسويقية</h1>
          <p className="text-gray-600">
            إنشاء وإدارة حملات الرسائل النصية والواتساب للعملاء
          </p>
        </div>
        <Button 
          onClick={() => setIsCreateModalOpen(true)}
          className="bg-[#10B981] hover:bg-[#059669] text-white"
        >
          <Plus className="w-4 h-4 ml-2" />
          إنشاء حملة جديدة
        </Button>
      </div>

      {/* KPI Cards Row */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        {/* Card 1: Total Campaigns - Purple */}
        <Card className="bg-gradient-to-br from-indigo-400 to-indigo-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي الحملات</p>
                <h3 className="mb-1">{totalCampaigns}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Send className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 2: Messages Sent - Blue */}
        <Card className="bg-gradient-to-br from-blue-400 to-blue-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">الرسائل المرسلة (آخر 30 يوم)</p>
                <h3 className="mb-1">{messagesSentLast30Days.toLocaleString('en-US')}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <TrendingUp className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 3: Top Campaign - Orange */}
        <Card className="bg-gradient-to-br from-orange-400 to-orange-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">أعلى حملة أداءً</p>
                <h3 className="mb-1 text-lg">{topCampaign}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Trophy className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Filter & Search Bar */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <div className="flex flex-col lg:flex-row gap-3">
          {/* Search Input */}
          <div className="flex-1 relative">
            <Search className="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
            <Input
              type="text"
              placeholder="🔍 ابحث باسم الحملة..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pr-10"
            />
          </div>

          {/* Channel Filter */}
          <div className="w-full lg:w-48">
            <Select value={channelFilter} onValueChange={setChannelFilter}>
              <SelectTrigger>
                <div className="flex items-center gap-2">
                  <Filter className="w-4 h-4" />
                  <SelectValue placeholder="نوع القناة" />
                </div>
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع القنوات</SelectItem>
                <SelectItem value="SMS">SMS</SelectItem>
                <SelectItem value="WhatsApp">WhatsApp</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Status Filter */}
          <div className="w-full lg:w-48">
            <Select value={statusFilter} onValueChange={setStatusFilter}>
              <SelectTrigger>
                <div className="flex items-center gap-2">
                  <Filter className="w-4 h-4" />
                  <SelectValue placeholder="حالة الحملة" />
                </div>
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع الحالات</SelectItem>
                <SelectItem value="completed">مكتملة</SelectItem>
                <SelectItem value="active">نشطة</SelectItem>
                <SelectItem value="scheduled">مجدولة</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </div>
      </div>

      {/* Desktop Table View */}
      <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div className="overflow-x-auto">
          <Table>
            <TableHeader>
              <TableRow className="bg-gradient-to-r from-purple-50 to-blue-50 border-b border-gray-200">
                <TableHead className="text-right text-gray-700 font-semibold">اسم الحملة</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">نوع القناة</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">حالة الحملة</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">تاريخ الإرسال</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">عدد المستلمين</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">الإجراءات</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {filteredCampaigns.length === 0 ? (
                <TableRow>
                  <TableCell colSpan={6} className="text-center py-8 text-gray-500">
                    لا توجد حملات مطابقة للبحث
                  </TableCell>
                </TableRow>
              ) : (
                filteredCampaigns.map((campaign) => (
                  <TableRow 
                    key={campaign.id}
                    className="hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                  >
                    <TableCell>
                      <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white">
                          <Send className="w-5 h-5" />
                        </div>
                        <span className="font-medium text-gray-900">{campaign.name}</span>
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2">
                        {getChannelIcon(campaign.channel)}
                        <span className="text-gray-700">{campaign.channel}</span>
                      </div>
                    </TableCell>
                    <TableCell>
                      <Badge className={`${getStatusColor(campaign.status)} border`}>
                        {campaign.statusLabel}
                      </Badge>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2 text-gray-700">
                        <Calendar className="w-4 h-4 text-gray-400" />
                        {campaign.sendDate}
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2 text-gray-700">
                        <Users className="w-4 h-4 text-gray-400" />
                        {campaign.recipients.toLocaleString('en-US')}
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2">
                        <Button
                          variant="ghost"
                          size="sm"
                          className="h-8 w-8 p-0 hover:bg-blue-50 hover:text-blue-600"
                          onClick={() => alert(`📊 عرض تفاصيل: ${campaign.name}`)}
                        >
                          <Eye className="w-4 h-4" />
                        </Button>
                        <Button
                          variant="ghost"
                          size="sm"
                          className="h-8 w-8 p-0 hover:bg-green-50 hover:text-green-600"
                          onClick={() => alert(`✏️ تعديل: ${campaign.name}`)}
                        >
                          <Edit className="w-4 h-4" />
                        </Button>
                        <Button
                          variant="ghost"
                          size="sm"
                          className="h-8 w-8 p-0 hover:bg-red-50 hover:text-red-600"
                          onClick={() => {
                            if (confirm(`هل أنت متأكد من حذف الحملة: ${campaign.name}؟`)) {
                              alert(`🗑️ تم حذف: ${campaign.name}`);
                            }
                          }}
                        >
                          <Trash2 className="w-4 h-4" />
                        </Button>
                      </div>
                    </TableCell>
                  </TableRow>
                ))
              )}
            </TableBody>
          </Table>
        </div>
      </div>

      {/* Mobile Card View */}
      <div className="md:hidden space-y-4">
        {filteredCampaigns.length === 0 ? (
          <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center text-gray-500">
            لا توجد حملات مطابقة للبحث
          </div>
        ) : (
          filteredCampaigns.map((campaign) => (
            <div
              key={campaign.id}
              className="bg-white rounded-xl shadow-sm border border-gray-200 p-4"
            >
              {/* Campaign Header */}
              <div className="flex items-start justify-between mb-3">
                <div className="flex items-center gap-3 flex-1">
                  <div className="w-12 h-12 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center flex-shrink-0">
                    <Send className="w-5 h-5 text-white" />
                  </div>
                  <div className="flex-1 min-w-0">
                    <p className="font-semibold text-gray-900 truncate">{campaign.name}</p>
                    <div className="flex items-center gap-2 mt-1">
                      {getChannelIcon(campaign.channel)}
                      <span className="text-sm text-gray-600">{campaign.channel}</span>
                    </div>
                  </div>
                </div>
              </div>

              {/* Campaign Details */}
              <div className="space-y-2 mb-3">
                <div className="flex items-center justify-between text-sm">
                  <span className="text-gray-500">الحالة:</span>
                  <Badge className={`${getStatusColor(campaign.status)} border text-xs`}>
                    {campaign.statusLabel}
                  </Badge>
                </div>
                <div className="flex items-center justify-between text-sm">
                  <span className="text-gray-500">تاريخ الإرسال:</span>
                  <div className="flex items-center gap-1 text-gray-700">
                    <Calendar className="w-4 h-4 text-gray-400" />
                    <span>{campaign.sendDate}</span>
                  </div>
                </div>
                <div className="flex items-center justify-between text-sm">
                  <span className="text-gray-500">المستلمين:</span>
                  <div className="flex items-center gap-1 text-gray-700">
                    <Users className="w-4 h-4 text-gray-400" />
                    <span>{campaign.recipients.toLocaleString('en-US')}</span>
                  </div>
                </div>
              </div>

              {/* Actions */}
              <div className="flex items-center gap-2 pt-3 border-t border-gray-100">
                <Button
                  variant="outline"
                  size="sm"
                  className="flex-1 text-blue-600 border-blue-300 hover:bg-blue-50"
                  onClick={() => alert(`📊 عرض تفاصيل: ${campaign.name}`)}
                >
                  <Eye className="w-4 h-4 ml-2" />
                  عرض
                </Button>
                <Button
                  variant="outline"
                  size="sm"
                  className="flex-1 text-green-600 border-green-300 hover:bg-green-50"
                  onClick={() => alert(`✏️ تعديل: ${campaign.name}`)}
                >
                  <Edit className="w-4 h-4 ml-2" />
                  تعديل
                </Button>
                <Button
                  variant="outline"
                  size="sm"
                  className="flex-1 text-red-600 border-red-300 hover:bg-red-50"
                  onClick={() => {
                    if (confirm(`هل أنت متأكد من حذف الحملة: ${campaign.name}؟`)) {
                      alert(`🗑️ تم حذف: ${campaign.name}`);
                    }
                  }}
                >
                  <Trash2 className="w-4 h-4 ml-2" />
                  حذف
                </Button>
              </div>
            </div>
          ))
        )}
      </div>

      {/* Create Campaign Modal - ENHANCED VERSION */}
      <Dialog open={isCreateModalOpen} onOpenChange={setIsCreateModalOpen}>
        <DialogContent className="sm:max-w-[600px] max-h-[90vh] overflow-y-auto" dir="rtl">
          <DialogHeader>
            <DialogTitle className="text-[#5B21B6] text-right flex items-center gap-2">
              <Rocket className="w-5 h-5" />
              إنشاء حملة تسويقية جديدة
            </DialogTitle>
            <DialogDescription className="text-right">
              قم بإنشاء حملة رسائل نصية أو واتساب للوصول إلى عملائك
            </DialogDescription>
          </DialogHeader>

          <div className="space-y-6 py-4">
            {/* 1. Campaign Name */}
            <div className="space-y-2">
              <Label htmlFor="campaign-name" className="text-right block font-medium">
                اسم الحملة <span className="text-red-500">*</span>
              </Label>
              <Input
                id="campaign-name"
                placeholder="مثال: عروض نهاية الأسبوع"
                value={campaignName}
                onChange={(e) => setCampaignName(e.target.value)}
                className="text-right"
              />
            </div>

            {/* 2. Channel Type - Segmented Control */}
            <div className="space-y-2">
              <Label className="text-right block font-medium">
                نوع القناة <span className="text-red-500">*</span>
              </Label>
              <div className="grid grid-cols-2 gap-3">
                <button
                  type="button"
                  onClick={() => setCampaignChannel('SMS')}
                  className={`
                    p-4 rounded-lg border-2 transition-all text-center
                    ${campaignChannel === 'SMS' 
                      ? 'border-[#5B21B6] bg-purple-50 shadow-md' 
                      : 'border-gray-200 bg-white hover:border-gray-300'
                    }
                  `}
                >
                  <Mail className={`w-6 h-6 mx-auto mb-2 ${campaignChannel === 'SMS' ? 'text-[#5B21B6]' : 'text-gray-400'}`} />
                  <span className={`font-medium ${campaignChannel === 'SMS' ? 'text-[#5B21B6]' : 'text-gray-600'}`}>
                    SMS
                  </span>
                </button>
                <button
                  type="button"
                  onClick={() => setCampaignChannel('WhatsApp')}
                  className={`
                    p-4 rounded-lg border-2 transition-all text-center
                    ${campaignChannel === 'WhatsApp' 
                      ? 'border-[#5B21B6] bg-purple-50 shadow-md' 
                      : 'border-gray-200 bg-white hover:border-gray-300'
                    }
                  `}
                >
                  <MessageSquare className={`w-6 h-6 mx-auto mb-2 ${campaignChannel === 'WhatsApp' ? 'text-[#5B21B6]' : 'text-gray-400'}`} />
                  <span className={`font-medium ${campaignChannel === 'WhatsApp' ? 'text-[#5B21B6]' : 'text-gray-600'}`}>
                    WhatsApp
                  </span>
                </button>
              </div>
            </div>

            {/* 3. Audience Selection */}
            <div className="space-y-2">
              <Label htmlFor="audience-type" className="text-right block font-medium">
                تحديد الجمهور <span className="text-red-500">*</span>
              </Label>
              <Select value={audienceType} onValueChange={setAudienceType}>
                <SelectTrigger id="audience-type">
                  <div className="flex items-center gap-2">
                    <Users className="w-4 h-4" />
                    <SelectValue />
                  </div>
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="all">كل العملاء</SelectItem>
                  <SelectItem value="specific">عملاء محددون</SelectItem>
                  <SelectItem value="inactive-30">عملاء لم يشتروا منذ 30 يوم</SelectItem>
                </SelectContent>
              </Select>
              {audienceType === 'specific' && (
                <p className="text-xs text-gray-500 mt-2 text-right">
                  💡 سيتم فتح نافذة لاختيار العملاء المحددين بعد حفظ الحملة
                </p>
              )}
            </div>

            {/* 4. Message Content */}
            <div className="space-y-2">
              <Label htmlFor="campaign-message" className="text-right block font-medium">
                محتوى الرسالة <span className="text-red-500">*</span>
              </Label>
              <Textarea
                id="campaign-message"
                placeholder="اكتب نص الرسالة هنا..."
                value={campaignMessage}
                onChange={(e) => setCampaignMessage(e.target.value)}
                rows={5}
                className="text-right resize-none"
                maxLength={160}
              />
              <div className="flex items-center justify-between text-xs">
                <span className={`${campaignMessage.length > 140 ? 'text-orange-600' : 'text-gray-500'}`}>
                  {campaignMessage.length} / 160 حرف
                </span>
                {campaignMessage.length > 140 && (
                  <span className="text-orange-600">⚠️ قريب من الحد الأقصى</span>
                )}
              </div>
            </div>

            {/* 5. Schedule Options */}
            <div className="space-y-3">
              <Label className="text-right block font-medium">
                جدولة الإرسال <span className="text-red-500">*</span>
              </Label>
              <RadioGroup value={scheduleType} onValueChange={setScheduleType}>
                {/* Send Now */}
                <div className="flex items-center space-x-2 space-x-reverse">
                  <RadioGroupItem value="now" id="schedule-now" />
                  <Label htmlFor="schedule-now" className="cursor-pointer flex items-center gap-2">
                    <Rocket className="w-4 h-4 text-[#10B981]" />
                    إرسال الآن
                  </Label>
                </div>
                
                {/* Schedule for Later */}
                <div className="flex items-center space-x-2 space-x-reverse">
                  <RadioGroupItem value="later" id="schedule-later" />
                  <Label htmlFor="schedule-later" className="cursor-pointer flex items-center gap-2">
                    <Clock className="w-4 h-4 text-[#F59E0B]" />
                    جدولة لوقت لاحق
                  </Label>
                </div>
              </RadioGroup>

              {/* Date and Time Pickers - Show when "later" is selected */}
              {scheduleType === 'later' && (
                <div className="grid grid-cols-2 gap-3 mr-6 mt-3 p-4 bg-orange-50 rounded-lg border border-orange-200">
                  <div className="space-y-2">
                    <Label htmlFor="campaign-date" className="text-sm text-gray-700">التاريخ</Label>
                    <Input
                      id="campaign-date"
                      type="date"
                      value={campaignDate}
                      onChange={(e) => setCampaignDate(e.target.value)}
                      className="text-right"
                    />
                  </div>
                  <div className="space-y-2">
                    <Label htmlFor="campaign-time" className="text-sm text-gray-700">الوقت</Label>
                    <Input
                      id="campaign-time"
                      type="time"
                      value={campaignTime}
                      onChange={(e) => setCampaignTime(e.target.value)}
                      className="text-right"
                    />
                  </div>
                </div>
              )}
            </div>
          </div>

          <DialogFooter className="flex gap-2 sm:gap-2">
            <Button
              variant="outline"
              onClick={() => {
                setIsCreateModalOpen(false);
                // Reset form
                setCampaignName('');
                setCampaignChannel('SMS');
                setAudienceType('all');
                setCampaignMessage('');
                setScheduleType('now');
                setCampaignDate('');
                setCampaignTime('');
              }}
              className="flex-1 sm:flex-initial"
            >
              إلغاء
            </Button>
            <Button
              onClick={handleCreateCampaign}
              className="bg-[#10B981] hover:bg-[#059669] text-white flex-1 sm:flex-initial"
            >
              <Rocket className="w-4 h-4 ml-2" />
              🚀 إطلاق الحملة
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}

