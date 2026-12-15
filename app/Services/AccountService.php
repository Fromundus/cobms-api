<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AnnualBudget;
use Illuminate\Support\Facades\DB;

class AccountService
{
    /**
     * Create a new class instance.
     */

    // public static function calculateBudget(Account $account): float
    // {
    //     if ($account->budget_mode === 'manual') {
    //         // return $this->getBudgetFromTables($account);
    //         return 0;
    //     }

    //     return $account->children->sum(
    //         fn (Account $child) => $this->calculateBudget($child)
    //     );
    // }

    public static function calculateBudget(
        Account $account,
        AnnualBudget $annualBudget
    ): string {
        if ($account->budget_mode === 'manual') {
            $total = self::getManualBudget($account, $annualBudget);
        } else {
            $total = '0.00';

            foreach ($account->descendants as $descendant) {
                $descendantTotal = self::calculateBudget(
                    $descendant,
                    $annualBudget
                );

                $total = bcadd($total, $descendantTotal, 2);
            }
        }

        $account->setAttribute('budget_amount', $total);

        return $total;
    }


    private static function getManualBudget(
        Account $account,
        AnnualBudget $annualBudget
    ): string {
        $total = DB::table('account_budget_lines')
            ->join(
                'account_budgets',
                'account_budget_lines.account_budget_id',
                '=',
                'account_budgets.id'
            )
            ->where('account_budgets.account_id', $account->id)
            ->where('account_budgets.annual_budget_id', $annualBudget->id)
            ->sum('account_budget_lines.amount');

        return bcadd((string) $total, '0.00', 2);
    }
}
