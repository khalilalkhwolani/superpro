<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ExpenseCategory;
use App\Models\ChartOfAccount;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find the parent expense accounts first
        $adminExpensesAccount = ChartOfAccount::where('account_code', '1320')->first(); // مصروفات إدارية وعمومية
        $costOfGoodsAccount = ChartOfAccount::where('account_code', '1310')->first(); // تكلفة المبيعات

        $coreExpenseCategories = [
            ['name' => 'إيجار', 'account_id' => $adminExpensesAccount?->id],
            ['name' => 'كهرباء ومياه', 'account_id' => $adminExpensesAccount?->id],
            ['name' => 'رواتب وأجور', 'account_id' => $adminExpensesAccount?->id],
            ['name' => 'صيانة', 'account_id' => $adminExpensesAccount?->id],
            ['name' => 'هاتف وانترنت', 'account_id' => $adminExpensesAccount?->id],
            ['name' => 'مصاريف نقل', 'account_id' => $adminExpensesAccount?->id],
            ['name' => 'ضيافة وبوفيه', 'account_id' => $adminExpensesAccount?->id],
            ['name' => 'شحن مشتريات', 'account_id' => $costOfGoodsAccount?->id],
            ['name' => 'خصم مسموح به', 'account_id' => $costOfGoodsAccount?->id],
        ];

        foreach ($coreExpenseCategories as $expCategory) {
            // Only create if the account was found
            if ($expCategory['account_id']) {
                ExpenseCategory::firstOrCreate(['name' => $expCategory['name']], $expCategory);
            }
        }
    }
}