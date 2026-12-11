<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
        'parent_id',
        'code',
        'name',
        'cash_flow',
        'budget_mode',
        'approved_budget',
    ];

    protected function casts(): array
    {
        return [
            'approved_budget' => 'decimal:2',
        ];
    }

    /**
     * Parent account.
     */
    public function parent()
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    /**
     * Direct subaccounts.
     */
    public function children()
    {
        return $this->hasMany(Account::class, 'parent_id')
            ->orderBy('code');
    }

    /**
     * Get all descendants recursively.
     */
    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    /**
     * Get the full account hierarchy.
     */
    public function scopeMainAccounts($query)
    {
        return $query->whereNull('parent_id');
    }

    public function isSummary(): bool
    {
        return $this->budget_mode === 'sum_children';
    }

    public function accountBudgets()
    {
        return $this->hasMany(AccountBudget::class);
    }
}
