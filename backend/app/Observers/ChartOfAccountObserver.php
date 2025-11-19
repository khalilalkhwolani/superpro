<?php

namespace App\Observers;

use App\Models\ChartOfAccount;

class ChartOfAccountObserver
{
    /**
     * Handle the ChartOfAccount "creating" event.
     */
    public function creating(ChartOfAccount $chartOfAccount): void
    {
        $this->setDepth($chartOfAccount);
    }

    /**
     * Handle the ChartOfAccount "created" event.
     */
    public function created(ChartOfAccount $chartOfAccount): void
    {
        $this->setPath($chartOfAccount);
    }

    /**
     * Handle the ChartOfAccount "updating" event.
     */
    public function updating(ChartOfAccount $chartOfAccount): void
    {
        if ($chartOfAccount->isDirty('parent_id')) {
            $this->setDepth($chartOfAccount);
        }
    }

    /**
     * Handle the ChartOfAccount "updated" event.
     */
    public function updated(ChartOfAccount $chartOfAccount): void
    {
        if ($chartOfAccount->wasChanged('parent_id')) {
            $this->setPath($chartOfAccount);
            $this->updateDescendants($chartOfAccount);
        }
    }

    /**
     * Set the depth for the account.
     */
    private function setDepth(ChartOfAccount $chartOfAccount): void
    {
        if ($chartOfAccount->parent_id) {
            $parent = ChartOfAccount::find($chartOfAccount->parent_id);
            $chartOfAccount->depth = $parent ? $parent->depth + 1 : 0;
        } else {
            $chartOfAccount->depth = 0;
        }
    }

    /**
     * Set the path for the account.
     */
    private function setPath(ChartOfAccount $chartOfAccount): void
    {
        if ($chartOfAccount->parent_id) {
            $parent = ChartOfAccount::find($chartOfAccount->parent_id);
            $chartOfAccount->path = $parent ? $parent->path . '/' . $chartOfAccount->id : '/' . $chartOfAccount->id;
        } else {
            $chartOfAccount->path = '/' . $chartOfAccount->id;
        }
        $chartOfAccount->save();
    }

    /**
     * Update paths for all descendants.
     */
    private function updateDescendants(ChartOfAccount $chartOfAccount): void
    {
        $descendants = ChartOfAccount::where('path', 'like', $chartOfAccount->getOriginal('path') . '/%')
            ->orderBy('depth')
            ->get();

        foreach ($descendants as $descendant) {
            $this->setPath($descendant);
        }
    }
}
