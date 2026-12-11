<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnnualBudget;
use App\Services\BroadcastEventService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnnualBudgetController extends Controller
{
    public function index(Request $request)
    {
        $allowedSortColumns = [
            'year',
        ];

        $sortBy = $request->query('sort_by', 'id');

        if (!in_array($sortBy, $allowedSortColumns, true)) {
            $sortBy = 'id';
        }

        $sortDirection = $request->query('sort_direction') === 'desc'
            ? 'desc'
            : 'asc';

        $perPage = min(
            max((int) $request->query('per_page', 10), 1),
            100
        );

        return AnnualBudget::query()
            ->select([
                'id',
                'year',
                'status',
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->query('search');

                $query->where(function ($q) use ($search) {
                    $q->where('year', 'like', "%{$search}%");
                });
            })
            ->orderBy($sortBy, $sortDirection)
            ->paginate($perPage);
    }

    public function all(){
        return response()->json(AnnualBudget::orderBy('year', 'asc')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
                'unique:annual_budgets,year',
            ],
            'status' => [
                'sometimes',
                Rule::in(['draft', 'active', 'closed']),
            ],
        ]);

        $annualBudget = AnnualBudget::create([
            'year' => $validated['year'],
            'status' => $validated['status'] ?? 'draft',
        ]);

        BroadcastEventService::signal('annual-budgets');

        return response()->json([
            'message' => 'Annual budget created successfully.',
            'data' => $annualBudget,
        ], 201);
    }

    /**
     * Update the specified annual budget.
     */
    public function update(Request $request, AnnualBudget $annualBudget)
    {
        // if ($annualBudget->status !== 'draft') {
        //     return response()->json([
        //         'message' => 'Only draft annual budgets can be updated.',
        //     ], 422);
        // }

        $validated = $request->validate([
            'year' => [
                'sometimes',
                'required',
                'integer',
                'min:2000',
                'max:2100',
                Rule::unique('annual_budgets', 'year')
                    ->ignore($annualBudget->id),
            ],
            'status' => [
                'sometimes',
                Rule::in(['draft', 'active', 'closed']),
            ],
        ]);

        $annualBudget->update($validated);

        BroadcastEventService::signal('annual-budgets');

        return response()->json([
            'message' => 'Annual budget updated successfully.',
            'data' => $annualBudget->fresh(),
        ]);
    }

    /**
     * Remove the specified annual budget.
     */
    public function destroy(AnnualBudget $annualBudget)
    {
        if ($annualBudget->status !== 'draft') {
            return response()->json([
                'message' => 'Only draft annual budgets can be deleted.',
            ], 422);
        }

        if ($annualBudget->accountBudgets()->exists()) {
            return response()->json([
                'message' => 'This annual budget cannot be deleted because it already has account budget allocations.',
            ], 422);
        }

        $annualBudget->delete();

        BroadcastEventService::signal('annual-budgets');

        return response()->json([
            'message' => 'Annual budget deleted successfully.',
        ]);
    }
}
