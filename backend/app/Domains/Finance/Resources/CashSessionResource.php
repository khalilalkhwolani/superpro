<?php

namespace App\Domains\Finance\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CashSessionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'cash_register_id' => $this->cash_register_id,
            'user_id' => $this->user_id,
            'opening_balance' => $this->opening_balance,
            'closing_balance' => $this->closing_balance,
            'system_calculated_cash' => $this->system_calculated_cash,
            'difference' => $this->difference,
            'status' => $this->status,
            'session_start' => $this->session_start,
            'session_end' => $this->session_end,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'cash_register' => $this->whenLoaded('cashRegister'),
            'user' => $this->whenLoaded('user'),
            'sales_invoices' => $this->whenLoaded('salesInvoices'),
        ];
    }
}