<?php

namespace App\Domains\Finance\Services;

use App\Domains\Finance\Models\CashSession;
use App\Domains\Sales\Models\SalesInvoice;
use Illuminate\Support\Facades\DB;

class CashierSessionService
{
    public function openSession(int $cashierId, float $openingBalance): CashSession
    {
        return DB::transaction(function () use ($cashierId, $openingBalance) {
            // Check if there's an open session for this cashier
            $existingSession = CashSession::where('user_id', $cashierId)
                ->where('status', 'open')
                ->first();

            if ($existingSession) {
                abort(422, 'Cashier already has an open session');
            }

            return CashSession::create([
                'user_id' => $cashierId,
                'opening_balance' => $openingBalance,
                'status' => 'open',
                'session_start' => now(),
            ]);
        });
    }

    public function closeSession(int $sessionId, float $closingBalance): array
    {
        return DB::transaction(function () use ($sessionId, $closingBalance) {
            $session = CashSession::findOrFail($sessionId);

            if ($session->status !== 'open') {
                abort(422, 'Session is not open');
            }

            // Calculate expected cash: opening + cash sales - cash returns during session
            $cashSales = SalesInvoice::where('cash_register_session_id', $sessionId)
                ->where('status', 'confirmed')
                ->sum('paid_amount');

            // For returns, we need to calculate cash returned
            // Assuming returns are recorded separately, for now assume 0
            $cashReturns = 0; // TODO: Implement return tracking

            $expectedCash = $session->opening_balance + $cashSales - $cashReturns;

            $variance = $closingBalance - $expectedCash;

            $session->update([
                'closing_balance' => $closingBalance,
                'system_calculated_cash' => $expectedCash,
                'status' => 'closed',
                'session_end' => now(),
            ]);

            return [
                'expected_cash' => $expectedCash,
                'actual_cash' => $closingBalance,
                'variance' => $variance,
                'shortage' => $variance < 0 ? abs($variance) : 0,
                'surplus' => $variance > 0 ? $variance : 0,
            ];
        });
    }
}