<?php

use App\Http\Controllers\Api\AccountBudgetController;
use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\AnnualBudgetController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DebtController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\DeviceHistoryController;
use App\Http\Controllers\Api\Payroll\EmployeeController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\UserController;
use App\Models\Payroll\Employee;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function(){
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/permissions', [PermissionController::class, 'index']);
    
    Route::prefix('/users')->group(function(){
        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::put('/{user}', [UserController::class, 'update']);
        Route::put('/update-status/{user}', [UserController::class, 'updateStatus']);
        Route::put('/reset-password/{user}', [UserController::class, 'resetPassword']);
        Route::delete('/{user}', [UserController::class, 'destroy']);
    });

    Route::prefix('/roles')->group(function(){
        Route::get('/', [RoleController::class, 'index']);
        Route::get('/all', [RoleController::class, 'all']);
        Route::post('/', [RoleController::class, 'store']);
        Route::put('/{role}', [RoleController::class, 'update']);
    });

    Route::prefix('/accounts')->group(function(){
        Route::get('/all/{annualBudget}', [AccountController::class, 'index']);
        Route::get('/list', [AccountController::class, 'list']);
        Route::get('/{account}', [AccountController::class, 'show']);
    });

    Route::prefix('/annual-budgets')->group(function(){
        Route::get('/', [AnnualBudgetController::class, 'index']);
        Route::get('/all', [AnnualBudgetController::class, 'all']);
        Route::post('/', [AnnualBudgetController::class, 'store']);
        Route::put('/{annualBudget}', [AnnualBudgetController::class, 'update']);
        //ACCOUNT BUDGETS
        Route::post('/{annualBudget}/account-budgets', [AccountBudgetController::class, 'store']);
    });

    Route::prefix('/account-budgets')->group(function(){
        Route::put('/{accountBudget}', [AccountBudgetController::class, 'update']);
        Route::delete('/{accountBudget}', [AccountBudgetController::class, 'destroy']);
    });
    
    Route::put('/change-password', [UserController::class, 'changePassword']);
});
    
Route::post('/login', [AuthController::class, 'login']);

Route::get('/test', function(){
    return response()->json([
        "message" => "success"
    ], 200);
});