<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountBudgetLine extends Model
{
    protected $fillable = [
        'account_budget_id',
        'amount',
        'details',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'details' => 'array',
        ];
    }

    public function accountBudget()
    {
        return $this->belongsTo(AccountBudget::class);
    }
}