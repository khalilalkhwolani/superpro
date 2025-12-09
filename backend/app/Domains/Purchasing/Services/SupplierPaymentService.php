<?php

namespace App\Domains\Purchasing\Services;

use App\Domains\Purchasing\Models\SupplierPayment;
use App\Domains\Purchasing\Models\Supplier;
use App\Models\ChartOfAccount;
use App\Services\JournalEntryService;
use Illuminate\Support\Facades\DB;

class SupplierPaymentService
{
    protected $journalEntryService;

    public function __construct(JournalEntryService $journalEntryService)
    {
        $this->journalEntryService = $journalEntryService;
    }

    public function processPayment(array $data, int $userId): SupplierPayment
    {
        return DB::transaction(function () use ($data, $userId) {
            // Validate supplier exists
            $supplier = Supplier::findOrFail($data['supplier_id']);

            // Validate payment method account exists and is appropriate
            $paymentAccount = ChartOfAccount::findOrFail($data['payment_method_account_id']);

            // Generate unique reference number
            $referenceNumber = 'SP-' . date('Y') . '-' . str_pad(SupplierPayment::count() + 1, 6, '0', STR_PAD_LEFT);

            // Create the supplier payment record
            $supplierPayment = SupplierPayment::create([
                'reference_number' => $referenceNumber,
                'supplier_id' => $data['supplier_id'],
                'user_id' => $userId,
                'payment_method_account_id' => $data['payment_method_account_id'],
                'amount' => $data['amount'],
                'payment_date' => $data['payment_date'] ?? now()->toDateString(),
                'notes' => $data['notes'] ?? null,
            ]);

            // Prepare journal entry data
            $journalEntryData = [
                'entry_date' => $supplierPayment->payment_date,
                'description' => "Supplier payment to {$supplier->name} - Reference: {$referenceNumber}",
                'lines' => [
                    [
                        'account_id' => $this->getAccountsPayableAccountId(),
                        'debit_amount' => $data['amount'],
                        'description' => 'Reduce accounts payable liability',
                    ],
                    [
                        'account_id' => $data['payment_method_account_id'],
                        'credit_amount' => $data['amount'],
                        'description' => 'Payment made via ' . $paymentAccount->account_name,
                    ],
                ],
            ];

            try {
                // Create the journal entry
                $journalEntry = $this->journalEntryService->createJournalEntry($journalEntryData);

                // Link the journal entry to the supplier payment
                $supplierPayment->update(['journal_entry_id' => $journalEntry->id]);

            } catch (\Exception $e) {
                // If journal entry creation fails, rollback the entire transaction
                throw new \Exception('Failed to create accounting entry: ' . $e->getMessage());
            }

            return $supplierPayment->load(['supplier', 'user', 'paymentMethodAccount', 'journalEntry']);
        });
    }

    private function getAccountsPayableAccountId(): int
    {
        // In a real application, this would be configurable
        // For now, assume accounts payable account ID is 2 (Liability account)
        return 2;
    }
}