<?php

namespace App\Domains\Purchasing\Queries;

use App\Domains\Purchasing\Models\Supplier;
use Illuminate\Support\Collection;

class SupplierQuery
{
    public function getSuppliersReport(array $filters = []): Collection
    {
        $query = Supplier::with([
            'supplierContacts',
            'purchaseOrders.purchaseOrderItems',
            'supplierProducts.product'
        ]);

        // Apply filters
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['country'])) {
            $query->where('country', $filters['country']);
        }

        return $query->get()->map(function ($supplier) {
            $purchaseOrders = $supplier->purchaseOrders;
            $totalPurchases = $purchaseOrders->sum(function ($po) {
                return $po->purchaseOrderItems->sum(function ($item) {
                    return $item->quantity * $item->unit_price;
                });
            });

            $totalOrders = $purchaseOrders->count();
            $completedOrders = $purchaseOrders->where('status', 'fully_received')->count();
            $pendingOrders = $purchaseOrders->whereIn('status', ['pending', 'partially_received'])->count();

            $lastOrderDate = $purchaseOrders->max('order_date');
            $firstOrderDate = $purchaseOrders->min('order_date');

            return [
                'id' => $supplier->id,
                'code' => $supplier->code,
                'name' => $supplier->name,
                'category' => $supplier->category,
                'status' => $supplier->status,
                'contact_info' => [
                    'email' => $supplier->email,
                    'phone' => $supplier->phone,
                    'address' => $supplier->address,
                    'city' => $supplier->city,
                    'country' => $supplier->country,
                ],
                'performance_metrics' => [
                    'total_purchases' => $totalPurchases,
                    'total_orders' => $totalOrders,
                    'completed_orders' => $completedOrders,
                    'pending_orders' => $pendingOrders,
                    'completion_rate' => $totalOrders > 0 ? round(($completedOrders / $totalOrders) * 100, 2) : 0,
                    'average_order_value' => $totalOrders > 0 ? round($totalPurchases / $totalOrders, 2) : 0,
                ],
                'dates' => [
                    'first_order_date' => $firstOrderDate ? $firstOrderDate->format('Y-m-d') : null,
                    'last_order_date' => $lastOrderDate ? $lastOrderDate->format('Y-m-d') : null,
                ],
                'products_supplied' => $supplier->supplierProducts->map(function ($sp) {
                    return [
                        'product_id' => $sp->product_id,
                        'product_name' => $sp->product->name,
                        'sku' => $sp->product->sku,
                    ];
                }),
                'contacts' => $supplier->supplierContacts->map(function ($contact) {
                    return [
                        'name' => $contact->name,
                        'position' => $contact->position,
                        'email' => $contact->email,
                        'phone' => $contact->phone,
                    ];
                }),
            ];
        });
    }

    public function getTopSuppliersByPurchaseVolume(int $limit = 10, array $filters = []): Collection
    {
        $query = Supplier::with(['purchaseOrders.purchaseOrderItems']);

        // Apply date filters
        if (isset($filters['date_from'])) {
            $query->whereHas('purchaseOrders', function ($poQuery) use ($filters) {
                $poQuery->where('order_date', '>=', $filters['date_from']);
            });
        }

        if (isset($filters['date_to'])) {
            $query->whereHas('purchaseOrders', function ($poQuery) use ($filters) {
                $poQuery->where('order_date', '<=', $filters['date_to']);
            });
        }

        return $query->get()
            ->map(function ($supplier) {
                $totalPurchases = $supplier->purchaseOrders->sum(function ($po) {
                    return $po->purchaseOrderItems->sum(function ($item) {
                        return $item->quantity * $item->unit_price;
                    });
                });

                return [
                    'supplier' => $supplier,
                    'total_purchases' => $totalPurchases,
                    'order_count' => $supplier->purchaseOrders->count(),
                ];
            })
            ->filter(function ($data) {
                return $data['total_purchases'] > 0;
            })
            ->sortByDesc('total_purchases')
            ->take($limit);
    }

    public function getSupplierPerformanceMetrics(): array
    {
        $suppliers = Supplier::with(['purchaseOrders'])->get();

        $metrics = [
            'total_suppliers' => $suppliers->count(),
            'active_suppliers' => $suppliers->where('status', 'active')->count(),
            'inactive_suppliers' => $suppliers->where('status', 'inactive')->count(),
            'suppliers_by_category' => $suppliers->groupBy('category')->map->count(),
            'suppliers_by_country' => $suppliers->groupBy('country')->map->count(),
            'performance_distribution' => [
                'excellent' => 0, // >95% completion rate
                'good' => 0,      // 80-95% completion rate
                'average' => 0,   // 60-79% completion rate
                'poor' => 0,      // <60% completion rate
            ],
        ];

        foreach ($suppliers as $supplier) {
            $purchaseOrders = $supplier->purchaseOrders;
            $totalOrders = $purchaseOrders->count();
            $completedOrders = $purchaseOrders->where('status', 'fully_received')->count();

            if ($totalOrders > 0) {
                $completionRate = ($completedOrders / $totalOrders) * 100;

                if ($completionRate > 95) {
                    $metrics['performance_distribution']['excellent']++;
                } elseif ($completionRate > 80) {
                    $metrics['performance_distribution']['good']++;
                } elseif ($completionRate > 60) {
                    $metrics['performance_distribution']['average']++;
                } else {
                    $metrics['performance_distribution']['poor']++;
                }
            }
        }

        return $metrics;
    }
}