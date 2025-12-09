<?php

namespace App\Domains\Purchasing\Policies;

use App\Models\User;
use App\Domains\Purchasing\Models\PurchaseInvoice;
use Illuminate\Auth\Access\HandlesAuthorization;

class PurchaseInvoicePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any purchase invoices.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_purchase_invoices');
    }

    /**
     * Determine whether the user can view the purchase invoice.
     */
    public function view(User $user, PurchaseInvoice $purchaseInvoice): bool
    {
        return $user->hasPermissionTo('view_purchase_invoices') &&
               $this->checkBranchAccess($user, $purchaseInvoice);
    }

    /**
     * Determine whether the user can create purchase invoices.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_purchase_invoices');
    }

    /**
     * Determine whether the user can update the purchase invoice.
     */
    public function update(User $user, PurchaseInvoice $purchaseInvoice): bool
    {
        return $user->hasPermissionTo('update_purchase_invoices') &&
               $this->checkBranchAccess($user, $purchaseInvoice) &&
               $purchaseInvoice->status === 'draft';
    }

    /**
     * Determine whether the user can delete the purchase invoice.
     */
    public function delete(User $user, PurchaseInvoice $purchaseInvoice): bool
    {
        return $user->hasPermissionTo('delete_purchase_invoices') &&
               $this->checkBranchAccess($user, $purchaseInvoice) &&
               $purchaseInvoice->status === 'draft';
    }

    /**
     * Determine whether the user can approve the purchase invoice.
     */
    public function approve(User $user, PurchaseInvoice $purchaseInvoice): bool
    {
        return $user->hasPermissionTo('approve_purchase_invoices') &&
               $this->checkBranchAccess($user, $purchaseInvoice) &&
               $purchaseInvoice->status === 'pending_approval';
    }

    /**
     * Determine whether the user can process payment for the purchase invoice.
     */
    public function processPayment(User $user, PurchaseInvoice $purchaseInvoice): bool
    {
        return $user->hasPermissionTo('process_purchase_payments') &&
               $this->checkBranchAccess($user, $purchaseInvoice) &&
               in_array($purchaseInvoice->status, ['approved', 'partially_paid']);
    }

    /**
     * Determine whether the user can void the purchase invoice.
     */
    public function void(User $user, PurchaseInvoice $purchaseInvoice): bool
    {
        return $user->hasPermissionTo('void_purchase_invoices') &&
               $this->checkBranchAccess($user, $purchaseInvoice) &&
               in_array($purchaseInvoice->status, ['approved', 'partially_paid']);
    }

    /**
     * Determine whether the user can view purchase invoice reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->hasPermissionTo('view_purchase_invoice_reports');
    }

    /**
     * Determine whether the user can export purchase invoice data.
     */
    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export_purchase_invoices');
    }

    /**
     * Determine whether the user can manage purchase invoice items.
     */
    public function manageItems(User $user, PurchaseInvoice $purchaseInvoice): bool
    {
        return $user->hasPermissionTo('manage_purchase_invoice_items') &&
               $this->checkBranchAccess($user, $purchaseInvoice) &&
               $purchaseInvoice->status === 'draft';
    }

    /**
     * Determine whether the user can view overdue purchase invoices.
     */
    public function viewOverdue(User $user): bool
    {
        return $user->hasPermissionTo('view_overdue_purchase_invoices');
    }

    /**
     * Check if user has access to the branch.
     */
    private function checkBranchAccess(User $user, PurchaseInvoice $purchaseInvoice): bool
    {
        // If user has global access, allow
        if ($user->hasPermissionTo('access_all_branches')) {
            return true;
        }

        // Check if user has access to the specific branch
        return $user->branches()->where('id', $purchaseInvoice->branch_id)->exists();
    }
}