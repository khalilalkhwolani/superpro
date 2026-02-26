import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { DollarSign, Clock, User, Banknote, CreditCard, ArrowUpCircle, ArrowDownCircle, CheckCircle } from 'lucide-react';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/shared/components/ui/dialog';

import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

// API Hooks
import { useSessions, useCurrentSession, useOpenSession, useCloseSession } from '../hooks/useShifts';

export default function ShiftManagement() {
    const { setConfig, resetConfig } = useSubHeader();
    const [isOpenShiftModal, setIsOpenShiftModal] = useState(false);
    const [isCloseShiftModal, setIsCloseShiftModal] = useState(false);
    const [openingCash, setOpeningCash] = useState('0');
    const [actualCash, setActualCash] = useState('0');

    // API Hooks
    const { data: sessionsData, isLoading: isLoadingSessions } = useSessions({ per_page: 10 });
    const { data: currentSession, isLoading: isLoadingCurrentSession } = useCurrentSession();
    const openSessionMutation = useOpenSession();
    const closeSessionMutation = useCloseSession();

    const sessions = sessionsData?.data || [];

    useEffect(() => {
        setConfig({
            title: 'إدارة الورديات',
            icon: '💼',
            description: currentSession ? `وردية مفتوحة - ${currentSession.user?.name}` : 'لا توجد وردية مفتوحة',
            visible: true,
            actions: (
                <>
                    {currentSession ? (
                        <ActionButton label="إغلاق الوردية" onClick={() => setIsCloseShiftModal(true)} icon="download" variant="danger" />
                    ) : (
                        <ActionButton label="فتح وردية جديدة" onClick={() => setIsOpenShiftModal(true)} icon="plus" variant="success" />
                    )}
                </>
            ),
        });
        return () => resetConfig();
    }, [currentSession, setConfig, resetConfig]);

    const handleOpenShift = () => {
        const amount = parseFloat(openingCash);
        if (isNaN(amount) || amount < 0) {
            alert('الرجاء إدخال مبلغ صحيح');
            return;
        }

        openSessionMutation.mutate({
            cash_register_id: 1, // Assuming default register for now
            opening_balance: amount
        }, {
            onSuccess: () => {
                setIsOpenShiftModal(false);
                setOpeningCash('0');
            }
        });
    };

    const handleCloseShift = () => {
        if (currentSession) {
            const amount = parseFloat(actualCash);
            if (isNaN(amount) || amount < 0) {
                alert('الرجاء إدخال مبلغ صحيح');
                return;
            }

            closeSessionMutation.mutate({
                id: currentSession.id,
                data: { closing_balance: amount }
            }, {
                onSuccess: () => {
                    setIsCloseShiftModal(false);
                    setActualCash('0');
                }
            });
        }
    };

    // Calculate expected cash (Opening + Sales) - Simplified logic
    // In a real app, you'd fetch sales total for the session
    const expectedCash = currentSession ? (currentSession.opening_balance + (currentSession.system_calculated_cash || 0)) : 0;
    const difference = currentSession && actualCash ? (parseFloat(actualCash) - expectedCash) : 0;

    if (isLoadingSessions || isLoadingCurrentSession) return <div>جاري تحميل البيانات...</div>;

    return (
        <div dir="rtl">
            {/* Stats */}
            <div className="flex flex-wrap gap-4 mb-6">
                <StatsCard title="حالة الوردية" value={currentSession ? 'مفتوحة' : 'مغلقة'} icon={Clock} color={currentSession ? 'emerald' : 'red'} />
                <StatsCard title="إجمالي المبيعات" value={`${(currentSession?.system_calculated_cash || 0).toLocaleString()} ر.س`} icon={DollarSign} color="indigo" />
                <StatsCard title="الرصيد الافتتاحي" value={`${(currentSession?.opening_balance || 0).toLocaleString()} ر.س`} icon={Banknote} color="blue" />
                <StatsCard title="الرصيد المتوقع" value={`${expectedCash.toLocaleString()} ر.س`} icon={CreditCard} color="purple" />
            </div>

            {/* Current Shift Card */}
            {currentSession && (
                <Card className="mb-6 border-2 border-emerald-200 bg-emerald-50">
                    <CardHeader className="bg-emerald-100">
                        <CardTitle className="flex items-center gap-2 text-emerald-700">
                            <CheckCircle className="w-5 h-5" /> الوردية الحالية
                        </CardTitle>
                    </CardHeader>
                    <CardContent className="p-6">
                        <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div className="text-center p-4 bg-white rounded-lg">
                                <User className="w-6 h-6 mx-auto text-gray-600 mb-2" />
                                <p className="text-sm text-gray-500">الكاشير</p>
                                <p className="font-bold text-gray-900">{currentSession.user?.name}</p>
                            </div>
                            <div className="text-center p-4 bg-white rounded-lg">
                                <Clock className="w-6 h-6 mx-auto text-gray-600 mb-2" />
                                <p className="text-sm text-gray-500">وقت البدء</p>
                                <p className="font-bold text-gray-900">{new Date(currentSession.session_start).toLocaleTimeString('ar-SA')}</p>
                            </div>
                            <div className="text-center p-4 bg-white rounded-lg">
                                <ArrowUpCircle className="w-6 h-6 mx-auto text-emerald-600 mb-2" />
                                <p className="text-sm text-gray-500">الرصيد الافتتاحي</p>
                                <p className="font-bold text-emerald-600">{currentSession.opening_balance.toLocaleString()} ر.س</p>
                            </div>
                            <div className="text-center p-4 bg-white rounded-lg">
                                <DollarSign className="w-6 h-6 mx-auto text-indigo-600 mb-2" />
                                <p className="text-sm text-gray-500">المبيعات</p>
                                <p className="font-bold text-indigo-600">{(currentSession.system_calculated_cash || 0).toLocaleString()} ر.س</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            )}

            {/* Shift History */}
            <Card>
                <CardHeader><CardTitle className="text-[#5B21B6]">سجل الورديات</CardTitle></CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow className="bg-gray-50">
                                <TableHead className="text-right">الكاشير</TableHead>
                                <TableHead className="text-center">تاريخ البدء</TableHead>
                                <TableHead className="text-center">تاريخ الإغلاق</TableHead>
                                <TableHead className="text-center">الرصيد الافتتاحي</TableHead>
                                <TableHead className="text-center">الرصيد الختامي</TableHead>
                                <TableHead className="text-center">الفرق</TableHead>
                                <TableHead className="text-center">الحالة</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {sessions.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={7}>
                                        <EmptyState icon="clock" title="لا توجد ورديات سابقة" message="قم بفتح وردية جديدة للبدء" />
                                    </TableCell>
                                </TableRow>
                            ) : (
                                sessions.map((shift) => (
                                    <TableRow key={shift.id}>
                                        <TableCell className="font-medium">{shift.user?.name}</TableCell>
                                        <TableCell className="text-center">{new Date(shift.session_start).toLocaleString('ar-SA')}</TableCell>
                                        <TableCell className="text-center">{shift.session_end ? new Date(shift.session_end).toLocaleString('ar-SA') : '-'}</TableCell>
                                        <TableCell className="text-center font-semibold">{shift.opening_balance.toLocaleString()} ر.س</TableCell>
                                        <TableCell className="text-center font-semibold">{shift.closing_balance ? `${shift.closing_balance.toLocaleString()} ر.س` : '-'}</TableCell>
                                        <TableCell className="text-center">
                                            {shift.difference !== null ? (
                                                <span className={`font-bold ${shift.difference > 0 ? 'text-emerald-600' : shift.difference < 0 ? 'text-red-600' : 'text-gray-600'}`}>
                                                    {shift.difference >= 0 ? '+' : ''}{shift.difference} ر.س
                                                </span>
                                            ) : '-'}
                                        </TableCell>
                                        <TableCell className="text-center">
                                            <Badge className={shift.status === 'open' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700'}>
                                                {shift.status === 'open' ? 'مفتوحة' : 'مغلقة'}
                                            </Badge>
                                        </TableCell>
                                    </TableRow>
                                ))
                            )}
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            {/* Open Shift Modal */}
            <Dialog open={isOpenShiftModal} onOpenChange={setIsOpenShiftModal}>
                <DialogContent dir="rtl">
                    <DialogHeader>
                        <DialogTitle className="text-[#5B21B6] flex items-center gap-2"><ArrowUpCircle className="w-5 h-5" /> فتح وردية جديدة</DialogTitle>
                        <DialogDescription>أدخل الرصيد الافتتاحي للصندوق</DialogDescription>
                    </DialogHeader>
                    <div className="space-y-4 py-4">
                        <div className="space-y-2">
                            <Label>الرصيد الافتتاحي (ر.س)</Label>
                            <Input type="number" value={openingCash} onChange={(e) => setOpeningCash(e.target.value)} placeholder="500" className="text-2xl h-14 text-center" />
                        </div>
                        <div className="p-4 bg-gray-50 rounded-lg">
                            <p className="text-sm text-gray-600">الوقت: <strong>{new Date().toLocaleString('ar-SA')}</strong></p>
                        </div>
                    </div>
                    <DialogFooter className="gap-2">
                        <Button variant="outline" onClick={() => setIsOpenShiftModal(false)}>إلغاء</Button>
                        <Button onClick={handleOpenShift} disabled={openSessionMutation.isPending} className="bg-emerald-600 hover:bg-emerald-700 text-white">
                            {openSessionMutation.isPending ? 'جاري الفتح...' : '✅ فتح الوردية'}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>

            {/* Close Shift Modal */}
            <Dialog open={isCloseShiftModal} onOpenChange={setIsCloseShiftModal}>
                <DialogContent dir="rtl">
                    <DialogHeader>
                        <DialogTitle className="text-red-600 flex items-center gap-2"><ArrowDownCircle className="w-5 h-5" /> إغلاق الوردية</DialogTitle>
                        <DialogDescription>أدخل الرصيد الفعلي في الصندوق</DialogDescription>
                    </DialogHeader>
                    <div className="space-y-4 py-4">
                        <div className="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                            <div><p className="text-sm text-gray-500">الرصيد الافتتاحي</p><p className="font-bold">{currentSession?.opening_balance.toLocaleString()} ر.س</p></div>
                            <div><p className="text-sm text-gray-500">المبيعات النقدية</p><p className="font-bold text-emerald-600">+{currentSession?.system_calculated_cash?.toLocaleString() || 0} ر.س</p></div>
                            <div><p className="text-sm text-gray-500">الرصيد المتوقع</p><p className="font-bold text-indigo-600">{expectedCash.toLocaleString()} ر.س</p></div>
                        </div>
                        <div className="space-y-2">
                            <Label>الرصيد الفعلي (ر.س)</Label>
                            <Input type="number" value={actualCash} onChange={(e) => setActualCash(e.target.value)} placeholder={expectedCash.toString()} className="text-2xl h-14 text-center" />
                        </div>
                        {actualCash && currentSession && (
                            <div className={`p-4 rounded-lg ${difference >= 0 ? 'bg-emerald-50' : 'bg-red-50'}`}>
                                <p className="text-center">
                                    <span className="text-sm text-gray-600">الفرق: </span>
                                    <span className={`text-xl font-bold ${difference >= 0 ? 'text-emerald-600' : 'text-red-600'}`}>
                                        {difference >= 0 ? '+' : ''}{difference.toFixed(2)} ر.س
                                    </span>
                                </p>
                            </div>
                        )}
                    </div>
                    <DialogFooter className="gap-2">
                        <Button variant="outline" onClick={() => setIsCloseShiftModal(false)}>إلغاء</Button>
                        <Button onClick={handleCloseShift} disabled={closeSessionMutation.isPending} className="bg-red-600 hover:bg-red-700 text-white">
                            {closeSessionMutation.isPending ? 'جاري الإغلاق...' : '🔒 إغلاق الوردية'}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    );
}
