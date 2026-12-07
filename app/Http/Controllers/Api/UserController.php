<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BroadcastEventService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Kreait\Firebase\Factory;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // public function index(Request $request)
    // {
    //     $allowedSortColumns = [
    //         'name',
    //         'username',
    //         'employeeid',
    //         'status',
    //     ];

    //     $sortBy = $request->query('sort_by', 'id');

    //     if (!in_array($sortBy, $allowedSortColumns, true)) {
    //         $sortBy = 'id';
    //     }

    //     $sortDirection = $request->query('sort_direction') === 'desc'
    //         ? 'desc'
    //         : 'asc';

    //     $perPage = min(
    //         max((int) $request->query('per_page', 10), 1),
    //         100
    //     );

    //     return User::query()
    //         ->select([
    //             'id',
    //             'name',
    //             'username',
    //             'employeeid',
    //             'status',
    //         ])
    //         ->when($request->filled('search'), function ($query) use ($request) {
    //             $search = $request->query('search');

    //             $query->where(function ($q) use ($search) {
    //                 $q->where('name', 'like', "%{$search}%")
    //                     ->orWhere('username', 'like', "%{$search}%")
    //                     ->orWhere('employeeid', 'like', "%{$search}%");
    //             });
    //         })
    //         ->orderBy($sortBy, $sortDirection)
    //         ->paginate($perPage);
    // }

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

        $users = User::query()
            ->select([
                'id',
                'name',
                'username',
                'employeeid',
                'status',
            ])
            ->with('roles:id,name')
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

        $users->getCollection()->transform(function ($user) {
            $user->role = $user->getRoleNames();

            return $user;
        });

        return $users;
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string',
            'username' => 'required|string',
            'employeeid' => 'required|integer|unique:users,employeeid',
            'role' => 'required|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'employeeid' => $validated['employeeid'],
            'password' => Hash::make(1234),
            'status' => 'active',
        ]);

        $user->assignRole($validated['role']);

        BroadcastEventService::signal('users');

        return response()->json([
            'data' => 'User created successfully',
        ]);
    }

    public function update(Request $request, User $user){
        $validated = $request->validate([
            'name' => 'required|string',
            'username' => 'required|string',
            'employeeid' => [
                Rule::unique('users', 'employeeid')->ignore($user->id),
            ],
            'role' => 'required|string',
        ]);

        $user->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'employeeid' => $validated['employeeid'],
        ]);

        $user->syncRoles([$validated['role']]);

        BroadcastEventService::signal('users');

        return response()->json([
            'data' => 'User updated successfully',
        ]);
    }

    public function updateStatus(User $user){
        if($user->status === "active"){
            $user->update([
                'status' => 'inactive'
            ]);
        } else if ($user->status === "inactive") {
            $user->update([
                'status' => 'active'
            ]);
        }

        BroadcastEventService::signal('users');

        return response()->json(201);
    }

    public function resetPassword(User $user){
        $user->update([
            'password' => Hash::make(1234)
        ]);

        return response()->json(201);
    }

    public function destroy(User $user){
        $user->delete();

        BroadcastEventService::signal('users');

        return response()->json([
            'data' => 'User deleted successfully'
        ]);
    }
}