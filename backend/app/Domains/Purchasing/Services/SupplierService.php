<?php

namespace App\Domains\Purchasing\Services;

use App\Domains\Purchasing\Models\Supplier;
use App\Models\ChartOfAccount;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierService
{
    /**
     * Get all suppliers with filtering, sorting, and search.
     */
    public function getAllSuppliers(Request $request): LengthAwarePaginator
    {
        $query = Supplier::with(['creator']);

        // Apply filters
        if ($request->has('status') && $request->status !== null) {
            $query->where('status', $request->boolean('status'));
        }

        if ($request->has('search') && !empty($request->search)) {
            $query->search($request->search);
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'name');
        $sortDirection = $request->get('sort_direction', 'asc');

        if (in_array($sortBy, ['name', 'supplier_code', 'account_balance', 'created_at'])) {
            $query->orderBy($sortBy, $sortDirection);
        }

        return $query->paginate(15);
    }

    /**
     * Create a new supplier.
     */
    public function createSupplier(array $data, int $userId): Supplier
    {
        return DB::transaction(function () use ($data, $userId) {
            // Validate uniqueness
            if (isset($data['email']) && Supplier::where('email', $data['email'])->exists()) {
                throw new \Exception('Supplier with this email already exists.');
            }

            if (isset($data['tax_number']) && Supplier::where('tax_number', $data['tax_number'])->exists()) {
                throw new \Exception('Supplier with this tax number already exists.');
            }

            // Find the main "Suppliers" parent account
            $suppliersParentAccount = ChartOfAccount::where('account_code', '2101')->first();
            if (!$suppliersParentAccount) {
                throw new \Exception('Suppliers parent account not found in chart of accounts.');
            }

            // Create a new account for the supplier
            $supplierAccount = ChartOfAccount::create([
                'account_code' => $this->generateSupplierAccountCode(),
                'name' => $data['name'],
                'account_type' => 'liability', // Suppliers are liabilities
                'parent_id' => $suppliersParentAccount->id,
                'is_active' => true,
            ]);

            // Create the supplier
            $data['created_by'] = $userId;
            $data['chart_of_account_id'] = $supplierAccount->id;

            return Supplier::create($data);
        });
    }

    /**
     * Generate a unique account code for the supplier.
     */
    private function generateSupplierAccountCode(): string
    {
        $lastAccount = ChartOfAccount::where('account_code', 'like', '2101%')
            ->orderBy('account_code', 'desc')
            ->first();

        if ($lastAccount) {
            $lastCode = (int) substr($lastAccount->account_code, 4);
            $newCode = $lastCode + 1;
        } else {
            $newCode = 1;
        }

        return '2101' . str_pad($newCode, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Update an existing supplier.
     */
    public function updateSupplier(Supplier $supplier, array $data): Supplier
    {
        // Check for active transactions
        if ($supplier->purchaseOrders()->where('status', '!=', 'completed')->exists()) {
            throw new \Exception('Cannot update supplier with active purchase orders.');
        }

        // Validate uniqueness excluding current supplier
        if (isset($data['email']) && Supplier::where('email', $data['email'])->where('id', '!=', $supplier->id)->exists()) {
            throw new \Exception('Supplier with this email already exists.');
        }

        if (isset($data['tax_number']) && Supplier::where('tax_number', $data['tax_number'])->where('id', '!=', $supplier->id)->exists()) {
            throw new \Exception('Supplier with this tax number already exists.');
        }

        $supplier->update($data);
        return $supplier->fresh();
    }

    /**
     * Soft delete a supplier.
     */
    public function deleteSupplier(Supplier $supplier): bool
    {
        // Check for active transactions
        if ($supplier->purchaseOrders()->where('status', '!=', 'completed')->exists()) {
            throw new \Exception('Cannot delete supplier with active purchase orders.');
        }

        // Note: Balance is tracked in chart of accounts, so we don't check it here

        return $supplier->delete();
    }

}