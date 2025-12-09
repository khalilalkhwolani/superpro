<?php

namespace App\Domains\Accounting\DTOs;

class AccountingPeriodData
{
    public string $period_name;
    public string $start_date;
    public string $end_date;
    public int $fiscal_year;
    public bool $is_open;
    public ?int $closed_by;

    public function __construct(array $data)
    {
        $this->period_name = $data['period_name'];
        $this->start_date = $data['start_date'];
        $this->end_date = $data['end_date'];
        $this->fiscal_year = $data['fiscal_year'];
        $this->is_open = $data['is_open'] ?? true;
        $this->closed_by = $data['closed_by'] ?? null;
    }
}