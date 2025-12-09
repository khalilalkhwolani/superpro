<?php

namespace App\Domains\Sales\Policies;

use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\HumanResources\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalesPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any sales invoices.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-sales-invoices');
    }

    /**
     * Determine whether the user can view the sales invoice.
     */
    public function view(User $user, SalesInvoice $invoice): bool
    {
        return $user->hasPermissionTo('view-sales-invoices') ||
               $invoice->created_by === $user->id;
    }

    /**
     * Determine whether the user can create sales invoices.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-sales-invoices');
    }

    /**
     * Determine whether the user can update the sales invoice.
     */
    public function update(User $user, SalesInvoice $invoice): bool
    {
        return $user->hasPermissionTo('update-sales-invoices') &&
               $invoice->status === 'draft';
    }

    /**
     * Determine whether the user can delete the sales invoice.
     */
    public function delete(User $user, SalesInvoice $invoice): bool
    {
        return $user->hasPermissionTo('delete-sales-invoices') &&
               $invoice->status === 'draft';
    }

    /**
     * Determine whether the user can approve the sales invoice.
     */
    public function approve(User $user, SalesInvoice $invoice): bool
    {
        return $user->hasPermissionTo('approve-sales-invoices') &&
               $invoice->status === 'pending';
    }

    /**
     * Determine whether the user can cancel the sales invoice.
     */
    public function cancel(User $user, SalesInvoice $invoice): bool
    {
        return $user->hasPermissionTo('cancel-sales-invoices') &&
               in_array($invoice->status, ['pending', 'approved']);
    }

    /**
     * Determine whether the user can view sales reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->hasPermissionTo('view-sales-reports');
    }

    /**
     * Determine whether the user can process returns.
     */
    public function processReturns(User $user): bool
    {
        return $user->hasPermissionTo('process-sales-returns');
    }
}