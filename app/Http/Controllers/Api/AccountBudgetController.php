<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AccountBudget;
use App\Models\AnnualBudget;
use App\Services\BroadcastEventService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AccountBudgetController extends Controller
{
    public function index(AnnualBudget $annualBudget)
    {
        $accountBudgets = $annualBudget->accountBudgets()
            ->with(['account', 'lines'])
            ->latest()
            ->paginate(15);

        return response()->json($accountBudgets);
    }

    public function store(Request $request, AnnualBudget $annualBudget)
    {
        $validated = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'budget_name' => ['required', 'string', 'max:150'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.amount' => ['required', 'numeric', 'min:0'],
            'lines.*.details' => ['nullable', 'array'],
        ]);

        $account = Account::findOrFail($validated['account_id']);

        if ($account->budget_mode !== 'manual') {
            throw ValidationException::withMessages([
                'account_id' => 'Budget entries can only be created for manual accounts.',
            ]);
        }

        $accountBudget = DB::transaction(function () use (
            $annualBudget,
            $account,
            $validated
        ) {
            $accountBudget = $annualBudget->accountBudgets()->create([
                'account_id' => $account->id,
                'budget_name' => $validated['budget_name'],
            ]);

            $accountBudget->lines()->createMany($validated['lines']);

            return $accountBudget;
        });

        BroadcastEventService::signal('accounts');

        return response()->json([
            'message' => 'Budget allocation created successfully.',
            'data' => $accountBudget->load(['account', 'lines']),
        ], 201);
    }

    public function show(AccountBudget $accountBudget)
    {
        return response()->json([
            'data' => $accountBudget->load(['account', 'annualBudget', 'lines']),
        ]);
    }

    public function update(Request $request, AccountBudget $accountBudget)
    {
        $validated = $request->validate([
            'budget_name' => ['required', 'string', 'max:150'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.amount' => ['required', 'numeric', 'min:0'],
            'lines.*.details' => ['nullable', 'array'],
        ]);

        $accountBudget->load('annualBudget');
        $accountBudget->load('account');

        if ($accountBudget->account->budget_mode !== 'manual') {
            throw ValidationException::withMessages([
                'account_budget' => 'Only manual accounts can have budget entries.',
            ]);
        }

        DB::transaction(function () use ($accountBudget, $validated) {
            $accountBudget->update([
                'budget_name' => $validated['budget_name'],
            ]);

            // Replace the existing lines with the submitted lines.
            $accountBudget->lines()->delete();
            $accountBudget->lines()->createMany($validated['lines']);
        });

        BroadcastEventService::signal('accounts');

        return response()->json([
            'message' => 'Budget allocation updated successfully.',
            'data' => $accountBudget->fresh()->load(['account', 'lines']),
        ]);
    }

    public function destroy(AccountBudget $accountBudget)
    {
        $accountBudget->delete();

        BroadcastEventService::signal('accounts');

        return response()->json([
            'message' => 'Budget allocation deleted successfully.',
        ]);
    }
}
