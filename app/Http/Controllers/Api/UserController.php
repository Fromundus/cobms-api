<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Kreait\Firebase\Factory;
use Kreait\Laravel\Firebase\Facades\Firebase;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $allowedSortColumns = [
            'name',
            'username',
            'employeeid',
            'status',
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

        return User::query()
            ->select([
                'id',
                'name',
                'username',
                'employeeid',
                'status',
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->query('search');

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('employeeid', 'like', "%{$search}%");
                });
            })
            ->orderBy($sortBy, $sortDirection)
            ->paginate($perPage);
    }
}