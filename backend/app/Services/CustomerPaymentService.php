<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\AccountBalance;
use App\Models\ChartOfAccount;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Facades\Activity;
use App\Models\User;

class CustomerPaymentService
{
    public function recordPayment(array $data, int $userId): void
    {
        DB::transaction(function () use ($data, $userId) {
            $customer = Customer::findOrFail($data['customer_id']);

            // Decrease customer accounts receivable
            $customer->decrement('current_balance', $data['amount']);

            // Increase cash/bank account balance
            $accountBalance = AccountBalance::where('account_id', $data['account_id'])
                ->where('currency_id', $data['currency_id'])
                ->firstOrFail();

            $accountBalance->increment('balance', $data['amount']);

            // Log activity
            Activity::performedOn($customer)
                ->causedBy(User::find($userId))
                ->log("Payment of {$data['amount']} received from Customer {$customer->name}");
        });
    }
}