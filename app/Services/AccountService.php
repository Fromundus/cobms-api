<?php

namespace App\Services;

use App\Models\Account;

class AccountService
{
    /**
     * Create a new class instance.
     */

    public static function calculateBudget(Account $account): float
    {
        if ($account->budget_mode === 'manual') {
            // return $this->getBudgetFromTables($account);
            return 0;
        }

        return $account->children->sum(
            fn (Account $child) => $this->calculateBudget($child)
        );
    }
}
