<?php

namespace App\Domains\Finance\Services;

use App\Domains\Finance\Models\CustomerPayment;
use App\Domains\Accounting\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Domains\Sales\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\Activity;
use App\Models\User;
use App\Services\JournalEntryService;
use App\Services\Accounting\AccountMap;

class CustomerPaymentService
{
    protected $journalEntryService;
    protected $accountMap;

    public function __construct(JournalEntryService $journalEntryService, AccountMap $accountMap)
    {
        $this->journalEntryService = $journalEntryService;
        $this->accountMap = $accountMap;
    }

    public function processPayment(array $data, int $userId): CustomerPayment
    {
        Gate::authorize('process-customer-payment');

        $validatedData = validator($data, [
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'cash_account_id' => 'required|exists:chart_of_accounts,id',
            'notes' => 'nullable|string',
        ])->validate();

        $customer = Customer::findOrFail($validatedData['customer_id']);

        if (!$customer->chartOfAccount) {
            throw new \Exception('Customer does not have an associated chart of account. Please assign a sub-account for accounts receivable.');
        }

        $outstandingBalance = $this->getCustomerOutstandingBalance($customer->id);
        if ($validatedData['amount'] > $outstandingBalance) {
            throw new \Exception("Payment amount ({$validatedData['amount']}) exceeds outstanding balance ({$outstandingBalance}).");
        }

        return DB::transaction(function () use ($validatedData, $customer, $userId) {
            $referenceNumber = 'CP-' . date('Y') . '-' . str_pad(CustomerPayment::count() + 1, 4, '0', STR_PAD_LEFT);

            $customerPayment = CustomerPayment::create([
                'reference_number' => $referenceNumber,
                'customer_id' => $validatedData['customer_id'],
                'amount' => $validatedData['amount'],
                'payment_date' => $validatedData['payment_date'],
                'cash_account_id' => $validatedData['cash_account_id'],
                'notes' => $validatedData['notes'] ?? null,
            ]);

            $journalEntry = $this->createPaymentJournalEntry($customerPayment, $customer);
            $customerPayment->update(['journal_entry_id' => $journalEntry->id]);

            Activity::performedOn($customerPayment)
                ->causedBy(User::find($userId))
                ->log("Customer payment of {$validatedData['amount']} received from Customer {$customer->name}");

            return $customerPayment->load(['customer', 'cashAccount', 'journalEntry']);
        });
    }

    private function createPaymentJournalEntry(CustomerPayment $payment, Customer $customer): JournalEntry
    {
        $cashAccount = ChartOfAccount::findOrFail($payment->cash_account_id);

        $journalLines = [
            [
                'account_id' => $cashAccount->id,
                'debit_amount' => $payment->amount,
                'credit_amount' => 0,
                'description' => "Customer payment - {$payment->reference_number}",
            ],
            [
                'account_id' => $customer->chart_of_account_id,
                'debit_amount' => 0,
                'credit_amount' => $payment->amount,
                'description' => "Customer payment received - {$payment->reference_number}",
            ],
        ];

        return $this->journalEntryService->createJournalEntry([
            'entry_number' => 'PAY-' . $payment->id,
            'entry_date' => $payment->payment_date,
            'description' => "Customer Payment {$payment->reference_number} - {$customer->name}",
            'source_type' => 'customer_payment',
            'source_id' => $payment->id,
            'status' => 'posted',
            'lines' => $journalLines,
        ]);
    }

    public function getCustomerOutstandingBalance(int $customerId): float
    {
        Log::info("Starting balance calculation for customer ID: {$customerId}");

        $customer = Customer::findOrFail($customerId);
        Log::info("Customer chart_of_account_id: {$customer->chart_of_account_id}");

        // Get the customer's specific A/R account ID
        $arAccountId = $customer->chart_of_account_id;
        if (!$arAccountId) {
            Log::error("Customer does not have chart_of_account_id assigned.");
            return 0.0;
        }

        // Get all sales invoices for this customer
        $invoiceIds = \App\Domains\Sales\Models\SalesInvoice::where('customer_id', $customerId)->pluck('id')->toArray();
        Log::info("Found Invoice IDs for customer: " . json_encode($invoiceIds));

        // Get all customer payments for this customer
        $paymentIds = CustomerPayment::where('customer_id', $customerId)->pluck('id')->toArray();
        Log::info("Found Payment IDs for customer: " . json_encode($paymentIds));

        // Get all journal entries related to this customer's invoices and payments
        $invoiceJournalIds = [];
        $paymentJournalIds = [];

        if (!empty($invoiceIds)) {
            $invoiceJournalIds = JournalEntry::where('source_type', 'sales_invoice')
                ->whereIn('source_id', $invoiceIds)
                ->pluck('id')->toArray();
        }

        if (!empty($paymentIds)) {
            $paymentJournalIds = JournalEntry::where('source_type', 'customer_payment')
                ->whereIn('source_id', $paymentIds)
                ->pluck('id')->toArray();
        }

        Log::info("Invoice Journal Entry IDs: " . json_encode($invoiceJournalIds));
        Log::info("Payment Journal Entry IDs: " . json_encode($paymentJournalIds));

        $allJournalIds = array_merge($invoiceJournalIds, $paymentJournalIds);

        if (empty($allJournalIds)) {
            Log::info("No journal entries found for customer.");
            return 0.0;
        }

        // Calculate balance from journal entry lines
        $totalDebits = JournalEntryLine::where('account_id', $arAccountId)
            ->whereIn('entry_id', $allJournalIds)
            ->sum('debit_amount');

        $totalCredits = JournalEntryLine::where('account_id', $arAccountId)
            ->whereIn('entry_id', $allJournalIds)
            ->sum('credit_amount');

        Log::info("Total Debits: {$totalDebits}");
        Log::info("Total Credits: {$totalCredits}");

        $balance = $totalDebits - $totalCredits;
        Log::info("Final Calculated Balance: {$balance}");

        return max(0.00, (float) $balance);
    }

    public function getInvoiceBalance(int $invoiceId): float
    {
        return 0;
    }
}