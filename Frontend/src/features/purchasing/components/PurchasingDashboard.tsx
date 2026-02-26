import { useState, useEffect } from 'react';
import { useNavigate, useLocation } from 'react-router-dom';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/shared/components/ui/tabs';
import { ShoppingCart, FileText, Truck, Plus, TrendingUp, PackageMinus, Wallet } from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { ActionButton } from '@/shared/components/layout/SubHeaderPresets';

// Components
import PurchaseOrders from './PurchaseOrders';
import PurchaseInvoicesList from './PurchaseInvoicesList';
import Suppliers from './Suppliers';

export default function PurchasingDashboard() {
    const navigate = useNavigate();
    const location = useLocation();
    const { setConfig } = useSubHeader();

    // Determine default tab from URL query param or default to 'orders'
    const queryParams = new URLSearchParams(location.search);
    const defaultTab = queryParams.get('tab') || 'orders';
    const [activeTab, setActiveTab] = useState(defaultTab);

    // Update URL when tab changes
    const handleTabChange = (value: string) => {
        setActiveTab(value);
        navigate(`/purchasing?tab=${value}`, { replace: true });
    };

    // SubHeader Configuration
    useEffect(() => {
        setConfig({
            title: 'إدارة المشتريات',
            icon: 'shopping-bag',
            description: 'مركز التحكم في عمليات الشراء والموردين',
            visible: true,
            actions: (
                <ActionButton
                    label="عملية شراء جديدة"
                    onClick={() => navigate('/purchasing/create')}
                    icon="plus"
                    variant="primary"
                />
            ),
        });
    }, [setConfig, navigate]);

    return (
        <div className="space-y-6 p-6" dir="rtl">

            {/* Top Stats Row */}
            <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
                <StatsCard
                    title="إجمالي المشتريات"
                    value="124,500 ر.س"
                    icon={Wallet}
                    color="blue"
                    change="12%"
                    changePositive={true}
                />
                <StatsCard
                    title="أوامر معلقة"
                    value="5"
                    icon={ShoppingCart}
                    color="yellow"
                />
                <StatsCard
                    title="فواتير مستحقة"
                    value="3"
                    icon={FileText}
                    color="red"
                />
                <StatsCard
                    title="الموردين النشطين"
                    value="18"
                    icon={Truck}
                    color="emerald"
                />
            </div>

            {/* Main Content Tabs */}
            <div className="bg-white rounded-xl shadow-sm border border-gray-200 min-h-[600px]">
                <Tabs value={activeTab} onValueChange={handleTabChange} className="w-full">
                    <div className="border-b border-gray-200 px-6 pt-4">
                        <TabsList className="bg-transparent gap-6 p-0 h-auto">
                            <TabsTrigger
                                value="orders"
                                className="data-[state=active]:bg-transparent data-[state=active]:shadow-none data-[state=active]:border-b-2 data-[state=active]:border-indigo-600 data-[state=active]:text-indigo-600 rounded-none px-2 py-3 text-gray-500 hover:text-gray-700 transition-all font-medium text-base flex items-center gap-2"
                            >
                                <ShoppingCart className="w-4 h-4" />
                                أوامر الشراء
                            </TabsTrigger>
                            <TabsTrigger
                                value="invoices"
                                className="data-[state=active]:bg-transparent data-[state=active]:shadow-none data-[state=active]:border-b-2 data-[state=active]:border-indigo-600 data-[state=active]:text-indigo-600 rounded-none px-2 py-3 text-gray-500 hover:text-gray-700 transition-all font-medium text-base flex items-center gap-2"
                            >
                                <FileText className="w-4 h-4" />
                                فواتير المشتريات
                            </TabsTrigger>
                            <TabsTrigger
                                value="suppliers"
                                className="data-[state=active]:bg-transparent data-[state=active]:shadow-none data-[state=active]:border-b-2 data-[state=active]:border-indigo-600 data-[state=active]:text-indigo-600 rounded-none px-2 py-3 text-gray-500 hover:text-gray-700 transition-all font-medium text-base flex items-center gap-2"
                            >
                                <Truck className="w-4 h-4" />
                                الموردين
                            </TabsTrigger>
                        </TabsList>
                    </div>

                    <div className="p-6 bg-gray-50/30 min-h-[500px]">
                        <TabsContent value="orders" className="mt-0">
                            <PurchaseOrders />
                        </TabsContent>

                        <TabsContent value="invoices" className="mt-0">
                            <PurchaseInvoicesList />
                        </TabsContent>

                        <TabsContent value="suppliers" className="mt-0">
                            <Suppliers />
                        </TabsContent>
                    </div>
                </Tabs>
            </div>
        </div>
    );
}
