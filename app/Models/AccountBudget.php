<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountBudget extends Model
{
    protected $fillable = [
        'annual_budget_id',
        'account_id',
        'budget_name',
    ];

    public function annualBudget()
    {
        return $this->belongsTo(AnnualBudget::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function lines()
    {
        return $this->hasMany(AccountBudgetLine::class);
    }
}
