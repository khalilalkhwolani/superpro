<?php

namespace App\Domains\Accounting\Events;

use App\Domains\Accounting\Models\ChartOfAccount;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChartOfAccountCreated
{
    use Dispatchable, SerializesModels;

    public ChartOfAccount $chartOfAccount;

    public function __construct(ChartOfAccount $chartOfAccount)
    {
        $this->chartOfAccount = $chartOfAccount;
    }
}