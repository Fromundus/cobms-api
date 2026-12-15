<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AnnualBudget;
use App\Services\AccountService;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(AnnualBudget $annualBudget)
    {
        $accounts = Account::query()
            ->mainAccounts()
            ->with('descendants')
            ->orderBy('code')
            ->get();

        foreach ($accounts as $account) {
            AccountService::calculateBudget($account, $annualBudget);
        }

        return response()->json($accounts);
    }

    public function list(Request $request)
    {
        $allowedSortColumns = [
            'code',
            'name',
            'budget_mode',
        ];

        $sortBy = $request->query('sort_by', 'code');

        if (!in_array($sortBy, $allowedSortColumns, true)) {
            $sortBy = 'code';
        }

        $sortDirection = $request->query('sort_direction') === 'desc'
            ? 'desc'
            : 'asc';

        $perPage = min(
            max((int) $request->query('per_page', 10), 1),
            100
        );

        $accounts = Account::query()
            ->with('parent:id,code,name')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->query('search');

                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy($sortBy, $sortDirection)
            ->paginate($perPage);

        return response()->json($accounts);
    }

    public function show(Request $request, Account $account)
    {
        $year = $request->query('year');

        $annualBudget = AnnualBudget::where('year', $year)->first();

        $account->load([
            'parent',
            'descendants',
        ]);

        $account->setAttribute(
            'budget_amount',
            AccountService::calculateBudget($account, $annualBudget)
        );

        $accountBudgets = $account->accountBudgets()
            ->when($annualBudget, function ($query) use ($annualBudget) {
                $query->where('annual_budget_id', $annualBudget->id);
            })
            ->with(['lines', 'annualBudget'])
            ->latest()
            ->get();

        return response()->json([
            'data' => [
                ...$account->toArray(),
                'annual_budget_id' => $annualBudget?->id,
                'annual_budget_status' => $annualBudget?->status,
                'account_budgets' => $accountBudgets,
            ],
        ]);
}
}
