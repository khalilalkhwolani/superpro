<?php

namespace App\Domains\Purchasing\Policies;

use App\Models\User;
use App\Domains\Purchasing\Models\PurchaseOrder;
use Illuminate\Auth\Access\HandlesAuthorization;

class PurchaseOrderPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any purchase orders.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_purchase_orders');
    }

    /**
     * Determine whether the user can view the purchase order.
     */
    public function view(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->hasPermissionTo('view_purchase_orders') &&
               $this->checkBranchAccess($user, $purchaseOrder);
    }

    /**
     * Determine whether the user can create purchase orders.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_purchase_orders');
    }

    /**
     * Determine whether the user can update the purchase order.
     */
    public function update(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->hasPermissionTo('update_purchase_orders') &&
               $this->checkBranchAccess($user, $purchaseOrder) &&
               !in_array($purchaseOrder->status, ['cancelled', 'fully_received']);
    }

    /**
     * Determine whether the user can delete the purchase order.
     */
    public function delete(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->hasPermissionTo('delete_purchase_orders') &&
               $this->checkBranchAccess($user, $purchaseOrder) &&
               $purchaseOrder->status === 'draft';
    }

    /**
     * Determine whether the user can approve the purchase order.
     */
    public function approve(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->hasPermissionTo('approve_purchase_orders') &&
               $this->checkBranchAccess($user, $purchaseOrder) &&
               $purchaseOrder->status === 'pending_approval';
    }

    /**
     * Determine whether the user can cancel the purchase order.
     */
    public function cancel(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->hasPermissionTo('cancel_purchase_orders') &&
               $this->checkBranchAccess($user, $purchaseOrder) &&
               in_array($purchaseOrder->status, ['pending_approval', 'approved']);
    }

    /**
     * Determine whether the user can receive goods for the purchase order.
     */
    public function receiveGoods(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->hasPermissionTo('receive_goods') &&
               $this->checkBranchAccess($user, $purchaseOrder) &&
               in_array($purchaseOrder->status, ['approved', 'partially_received']);
    }

    /**
     * Determine whether the user can view purchase order reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->hasPermissionTo('view_purchase_reports');
    }

    /**
     * Determine whether the user can export purchase order data.
     */
    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export_purchase_orders');
    }

    /**
     * Determine whether the user can manage purchase order items.
     */
    public function manageItems(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->hasPermissionTo('manage_purchase_order_items') &&
               $this->checkBranchAccess($user, $purchaseOrder) &&
               in_array($purchaseOrder->status, ['draft', 'pending_approval']);
    }

    /**
     * Check if user has access to the branch.
     */
    private function checkBranchAccess(User $user, PurchaseOrder $purchaseOrder): bool
    {
        // If user has global access, allow
        if ($user->hasPermissionTo('access_all_branches')) {
            return true;
        }

        // Check if user has access to the specific branch
        return $user->branches()->where('id', $purchaseOrder->branch_id)->exists();
    }
}