<?php

namespace App\Domains\Purchasing\Queries;

use App\Domains\Purchasing\Models\PurchaseOrder;
use Illuminate\Support\Collection;

class PurchaseOrderQuery
{
    public function getPurchaseOrdersReport(array $filters = []): Collection
    {
        $query = PurchaseOrder::with([
            'supplier',
            'purchaseOrderItems.product',
            'goodsReceipts',
            'user'
        ]);

        // Apply filters
        if (isset($filters['supplier_id'])) {
            $query->where('supplier_id', $filters['supplier_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['date_from'])) {
            $query->where('order_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('order_date', '<=', $filters['date_to']);
        }

        if (isset($filters['branch_id'])) {
            $query->where('branch_id', $filters['branch_id']);
        }

        return $query->get()->map(function ($po) {
            $totalOrdered = $po->purchaseOrderItems->sum(function ($item) {
                return $item->quantity * $item->unit_price;
            });

            $totalReceived = $po->purchaseOrderItems->sum(function ($item) {
                return $item->received_quantity * $item->unit_price;
            });

            $totalReceivedQuantity = $po->purchaseOrderItems->sum('received_quantity');
            $totalOrderedQuantity = $po->purchaseOrderItems->sum('quantity');

            return [
                'id' => $po->id,
                'order_number' => $po->order_number,
                'order_date' => $po->order_date->format('Y-m-d'),
                'status' => $po->status,
                'supplier' => $po->supplier ? [
                    'id' => $po->supplier->id,
                    'name' => $po->supplier->name,
                    'code' => $po->supplier->code,
                ] : null,
                'branch_id' => $po->branch_id,
                'total_ordered_amount' => $totalOrdered,
                'total_received_amount' => $totalReceived,
                'total_pending_amount' => $totalOrdered - $totalReceived,
                'total_ordered_quantity' => $totalOrderedQuantity,
                'total_received_quantity' => $totalReceivedQuantity,
                'total_pending_quantity' => $totalOrderedQuantity - $totalReceivedQuantity,
                'completion_percentage' => $totalOrderedQuantity > 0 ?
                    round(($totalReceivedQuantity / $totalOrderedQuantity) * 100, 2) : 0,
                'items_count' => $po->purchaseOrderItems->count(),
                'receipts_count' => $po->goodsReceipts->count(),
                'created_by' => $po->user ? $po->user->name : null,
            ];
        });
    }

    public function getOverduePurchaseOrders(): Collection
    {
        return PurchaseOrder::whereIn('status', ['pending', 'partially_received'])
            ->where('expected_delivery_date', '<', now())
            ->with(['supplier', 'purchaseOrderItems.product'])
            ->get()
            ->map(function ($po) {
                $daysOverdue = now()->diffInDays($po->expected_delivery_date);

                return [
                    'id' => $po->id,
                    'order_number' => $po->order_number,
                    'supplier_name' => $po->supplier->name,
                    'order_date' => $po->order_date->format('Y-m-d'),
                    'expected_delivery_date' => $po->expected_delivery_date->format('Y-m-d'),
                    'days_overdue' => $daysOverdue,
                    'status' => $po->status,
                    'pending_items' => $po->purchaseOrderItems->sum(function ($item) {
                        return $item->quantity - $item->received_quantity;
                    }),
                ];
            })
            ->sortByDesc('days_overdue');
    }

    public function getPurchaseOrderSummary(array $filters = []): array
    {
        $query = PurchaseOrder::query();

        // Apply date filters
        if (isset($filters['date_from'])) {
            $query->where('order_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('order_date', '<=', $filters['date_to']);
        }

        $purchaseOrders = $query->with('purchaseOrderItems')->get();

        $summary = [
            'total_orders' => $purchaseOrders->count(),
            'total_value' => $purchaseOrders->sum(function ($po) {
                return $po->purchaseOrderItems->sum(function ($item) {
                    return $item->quantity * $item->unit_price;
                });
            }),
            'status_breakdown' => $purchaseOrders->groupBy('status')->map->count(),
            'monthly_trend' => $purchaseOrders->groupBy(function ($po) {
                return $po->order_date->format('Y-m');
            })->map(function ($monthOrders) {
                return [
                    'month' => $monthOrders->first()->order_date->format('M Y'),
                    'count' => $monthOrders->count(),
                    'value' => $monthOrders->sum(function ($po) {
                        return $po->purchaseOrderItems->sum(function ($item) {
                            return $item->quantity * $item->unit_price;
                        });
                    }),
                ];
            })->values(),
        ];

        return $summary;
    }
}