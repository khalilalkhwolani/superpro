<?php

namespace App\Domains\Finance\Controllers;

use App\Domains\Finance\Models\CashSession;
use App\Domains\Finance\Models\CustomerPayment;
use App\Domains\Finance\Models\Receivable;
use App\Domains\Finance\Models\EndOfDayReport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    /**
     * Generate cashier session report
     */
    public function cashierSessions(Request $request): JsonResponse
    {
        Gate::authorize('view-cashier-reports');

        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'user_id' => 'nullable|exists:users,id',
            'status' => 'nullable|in:open,closed,pending_verification',
        ]);

        $query = CashSession::with(['cashRegister', 'user']);

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('session_start', [$request->start_date, $request->end_date]);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $sessions = $query->get();

        $report = [
            'summary' => [
                'total_sessions' => $sessions->count(),
                'open_sessions' => $sessions->where('status', 'open')->count(),
                'closed_sessions' => $sessions->where('status', 'closed')->count(),
                'total_opening_balance' => $sessions->sum('opening_balance'),
                'total_closing_balance' => $sessions->sum('closing_balance'),
                'total_difference' => $sessions->sum('difference'),
            ],
            'sessions' => $sessions
        ];

        return response()->json($report);
    }

    /**
     * Generate customer payment report
     */
    public function customerPayments(Request $request): JsonResponse
    {
        Gate::authorize('view-payment-reports');

        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'customer_id' => 'nullable|exists:customers,id',
            'amount_min' => 'nullable|numeric|min:0',
            'amount_max' => 'nullable|numeric|min:0',
        ]);

        $query = CustomerPayment::with(['customer', 'cashAccount']);

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('payment_date', [$request->start_date, $request->end_date]);
        }

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->amount_min) {
            $query->where('amount', '>=', $request->amount_min);
        }

        if ($request->amount_max) {
            $query->where('amount', '<=', $request->amount_max);
        }

        $payments = $query->get();

        $report = [
            'summary' => [
                'total_payments' => $payments->count(),
                'total_amount' => $payments->sum('amount'),
                'average_payment' => $payments->avg('amount'),
                'unique_customers' => $payments->pluck('customer_id')->unique()->count(),
            ],
            'payments' => $payments
        ];

        return response()->json($report);
    }

    /**
     * Generate receivables aging report
     */
    public function receivablesAging(Request $request): JsonResponse
    {
        Gate::authorize('view-receivable-reports');

        $request->validate([
            'as_of_date' => 'nullable|date',
        ]);

        $asOfDate = $request->as_of_date ? $request->date('as_of_date') : now();

        $receivables = Receivable::with(['customer', 'salesInvoice'])
            ->where('status', '!=', 'paid')
            ->get();

        $aging = [
            'current' => [], // 0-30 days
            'thirty_days' => [], // 31-60 days
            'sixty_days' => [], // 61-90 days
            'ninety_days' => [], // 91+ days
        ];

        foreach ($receivables as $receivable) {
            $daysOverdue = $asOfDate->diffInDays($receivable->due_date);

            if ($daysOverdue <= 30) {
                $aging['current'][] = $receivable;
            } elseif ($daysOverdue <= 60) {
                $aging['thirty_days'][] = $receivable;
            } elseif ($daysOverdue <= 90) {
                $aging['sixty_days'][] = $receivable;
            } else {
                $aging['ninety_days'][] = $receivable;
            }
        }

        $report = [
            'as_of_date' => $asOfDate->format('Y-m-d'),
            'summary' => [
                'current_amount' => collect($aging['current'])->sum('due_amount'),
                'thirty_days_amount' => collect($aging['thirty_days'])->sum('due_amount'),
                'sixty_days_amount' => collect($aging['sixty_days'])->sum('due_amount'),
                'ninety_days_amount' => collect($aging['ninety_days'])->sum('due_amount'),
                'total_overdue' => collect($aging['thirty_days'])->sum('due_amount') +
                                 collect($aging['sixty_days'])->sum('due_amount') +
                                 collect($aging['ninety_days'])->sum('due_amount'),
            ],
            'aging' => $aging
        ];

        return response()->json($report);
    }

    /**
     * Generate end of day reports
     */
    public function endOfDayReports(Request $request): JsonResponse
    {
        Gate::authorize('view-end-of-day-reports');

        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        $query = EndOfDayReport::with(['branch', 'creator']);

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('report_date', [$request->start_date, $request->end_date]);
        }

        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        $reports = $query->get();

        $report = [
            'summary' => [
                'total_reports' => $reports->count(),
                'total_sales' => $reports->sum('sales_amount'),
                'total_cash_sales' => $reports->sum('cash_sales'),
                'total_card_sales' => $reports->sum('card_sales'),
                'total_credit_sales' => $reports->sum('credit_sales'),
                'total_returns' => $reports->sum('returns_amount'),
                'total_expenses' => $reports->sum('expenses_amount'),
                'average_daily_sales' => $reports->avg('sales_amount'),
            ],
            'reports' => $reports
        ];

        return response()->json($report);
    }

    /**
     * Generate cash flow summary
     */
    public function cashFlowSummary(Request $request): JsonResponse
    {
        Gate::authorize('view-cash-flow-reports');

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Cash receipts from customer payments
        $cashReceipts = CustomerPayment::whereBetween('payment_date', [$request->start_date, $request->end_date])
            ->sum('amount');

        // Cash payments (this would need to be expanded based on actual payment vouchers)
        $cashPayments = 0; // Placeholder - would need PaymentVoucher integration

        // Cash sales from sessions
        $cashSales = CashSession::whereBetween('session_start', [$request->start_date, $request->end_date])
            ->where('status', 'closed')
            ->sum('closing_balance');

        $report = [
            'period' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ],
            'cash_flow' => [
                'opening_balance' => 0, // Would need to calculate from previous period
                'cash_receipts' => $cashReceipts,
                'cash_sales' => $cashSales,
                'total_cash_in' => $cashReceipts + $cashSales,
                'cash_payments' => $cashPayments,
                'net_cash_flow' => ($cashReceipts + $cashSales) - $cashPayments,
                'closing_balance' => 0, // Would need to calculate
            ]
        ];

        return response()->json($report);
    }

    /**
     * Generate collection efficiency report
     */
    public function collectionEfficiency(Request $request): JsonResponse
    {
        Gate::authorize('view-collection-reports');

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // This is a simplified version - would need more complex logic for actual efficiency calculation
        $invoices = \App\Domains\Sales\Models\SalesInvoice::whereBetween('invoice_date', [$request->start_date, $request->end_date])->get();
        $payments = CustomerPayment::whereBetween('payment_date', [$request->start_date, $request->end_date])->get();

        $totalInvoiced = $invoices->sum('total_amount');
        $totalCollected = $payments->sum('amount');

        $collectionRate = $totalInvoiced > 0 ? ($totalCollected / $totalInvoiced) * 100 : 0;

        $report = [
            'period' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ],
            'efficiency' => [
                'total_invoiced' => $totalInvoiced,
                'total_collected' => $totalCollected,
                'outstanding_amount' => $totalInvoiced - $totalCollected,
                'collection_rate_percentage' => round($collectionRate, 2),
                'average_collection_days' => 0, // Would need more complex calculation
            ]
        ];

        return response()->json($report);
    }
}