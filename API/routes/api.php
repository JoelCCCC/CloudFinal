<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front_Ctrl;
use App\Http\Controllers\Back_Ctrl;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// User Routes---------------------------------------------------------------------------
// http://127.0.0.1:8092/api/user/....
Route::prefix('user')->group(function(){

    // http://127.0.0.1:8092/api/user/register
    Route::post('register', [Front_Ctrl::class, 'register']);
    // http://127.0.0.1:8092/api/user/login
    Route::post('login', [Front_Ctrl::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        // http://127.0.0.1:8092/api/user/profile
        Route::get('profile', [Front_Ctrl::class, 'getUserProfile']);
        // http://127.0.0.1:8092/api/user/logout
        Route::post('logout', [Front_Ctrl::class, 'logout']);

        // Budgets
        // http://127.0.0.1:8092/api/user/budgets
        Route::get('/budgets', [Front_Ctrl::class, 'getUserBudgets']);
        // http://127.0.0.1:8092/api/user/add_budget
        Route::post('/add_budget', [Front_Ctrl::class, 'createBudget']);
        // http://127.0.0.1:8092/api/user/budget/{id}
        Route::get('/budget/{id}', [Front_Ctrl::class, 'getBudgetDetails']);
        // http://127.0.0.1:8092/api/user/edit_budget/{id}
        Route::post('/edit_budget/{id}', [Front_Ctrl::class, 'updateBudget']);
        // http://127.0.0.1:8092/api/user/budget/{id}
        Route::delete('/budget/{id}', [Front_Ctrl::class, 'deleteBudget']);

        // Transactions
        // http://127.0.0.1:8092/api/user/add_transaction
        Route::post('/add_transaction', [Front_Ctrl::class, 'createTransaction']);
        // http://127.0.0.1:8092/api/user/transactions
        Route::get('/transactions', [Front_Ctrl::class, 'getUserTransactions']);
        // http://127.0.0.1:8092/api/user/budget/{budgetId}/transactions
        Route::get('/budget/{budgetId}/transactions', [Front_Ctrl::class, 'getBudgetTransactions']);

        // Dashboard
        // http://127.0.0.1:8092/api/user/dashboard
        Route::get('/dashboard', [Front_Ctrl::class, 'getDashboard']);
    });
});

// Admin Routes---------------------------------------------------------------------------
// http://127.0.0.1:8092/api/admin/....
Route::prefix('admin')->group(function(){

    // http://127.0.0.1:8092/api/admin/register
    Route::post('register', [Back_Ctrl::class, 'register']);
    // http://127.0.0.1:8092/api/admin/admin_login
    Route::post('admin_login', [Back_Ctrl::class, 'login']);

    Route::middleware('auth:sanctum')->group(function(){

        // http://127.0.0.1:8092/api/admin/logout
        Route::post('logout', [Back_Ctrl::class, 'logout']);

        // http://127.0.0.1:8092/api/admin/dashboard
        Route::get('dashboard', [Back_Ctrl::class, 'getDashboardStats']);

        // User Management
        // http://127.0.0.1:8092/api/admin/users
        Route::get('users', [Back_Ctrl::class, 'getUsers']);
        // http://127.0.0.1:8092/api/admin/user/{id}
        Route::get('user/{id}', [Back_Ctrl::class, 'getUserDetails']);

        // System Statistics
        // http://127.0.0.1:8092/api/admin/stats
        Route::get('stats', [Back_Ctrl::class, 'getSystemStats']);

        // http://127.0.0.1:8092/api/admin/{id}/profile
        Route::get('{id}/profile', [Back_Ctrl::class, 'getAdminProfile']);

        // http://127.0.0.1:8092/api/admin/timeline
        Route::get('timeline', [Back_Ctrl::class, 'getTimeline']);
    });
});
