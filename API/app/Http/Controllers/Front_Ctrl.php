<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class Front_Ctrl extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at
            ],
            'token' => $token
        ], 201);
    }

    /**
     * Login user
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $user->update(['last_login_at' => now()]);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'last_login_at' => $user->last_login_at
            ],
            'token' => $token
        ]);
    }

    /**
     * Logout user
     */
    public function logout(): JsonResponse
    {
        $user = Auth::user();
        $user->tokens()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    /**
     * Get user profile information
     */
    public function getUserProfile(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'last_login_at' => $user->last_login_at,
                'created_at' => $user->created_at
            ]
        ]);
    }

    /**
     * Get user's budgets
     */
    public function getUserBudgets(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $budgets = $user->budgets()->latest()->get()->map(function ($budget) {
            return [
                'id' => $budget->id,
                'name' => $budget->name,
                'saving_goal' => $budget->saving_goal / 100,
                'monthly_deposit' => $budget->monthly_deposit / 100,
                'duration' => $budget->duration,
                'is_shared' => $budget->is_shared,
                'created_at' => $budget->created_at
            ];
        });

        return response()->json(['budgets' => $budgets]);
    }

    /**
     * Create a new budget
     */
    public function createBudget(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'duration' => 'required|date',
            'saving_goal' => 'required|numeric|min:0',
            'monthly_deposit' => 'required|numeric|min:0',
            'is_shared' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $budget = $user->budgets()->create([
            'name' => $request->name,
            'duration' => $request->duration,
            'saving_goal' => $request->saving_goal * 100,
            'monthly_deposit' => $request->monthly_deposit * 100,
            'is_shared' => $request->has('is_shared'),
        ]);

        return response()->json([
            'message' => 'Budget created successfully',
            'budget' => [
                'id' => $budget->id,
                'name' => $budget->name,
                'saving_goal' => $budget->saving_goal / 100,
                'monthly_deposit' => $budget->monthly_deposit / 100,
                'duration' => $budget->duration,
                'is_shared' => $budget->is_shared,
                'created_at' => $budget->created_at
            ]
        ], 201);
    }

    /**
     * Get budget details with transactions
     */
    public function getBudgetDetails($id): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $budget = $user->budgets()->with('transactions')->find($id);
        
        if (!$budget) {
            return response()->json(['error' => 'Budget not found'], 404);
        }

        $transactions = $budget->transactions()->latest('transaction_date')->get()->map(function ($transaction) {
            return [
                'id' => $transaction->id,
                'type' => $transaction->type,
                'amount' => $transaction->amount / 100,
                'description' => $transaction->description,
                'transaction_date' => $transaction->transaction_date,
                'created_at' => $transaction->created_at
            ];
        });

        $depositsTotal = $budget->transactions()->where('type', 'deposit')->sum('amount');
        $withdrawalsTotal = $budget->transactions()->where('type', 'withdraw')->sum('amount');
        $currentBalance = ($depositsTotal - $withdrawalsTotal) / 100;
        $progressPercentage = ($budget->saving_goal > 0) ? ($currentBalance * 100 / ($budget->saving_goal / 100)) : 0;

        return response()->json([
            'budget' => [
                'id' => $budget->id,
                'name' => $budget->name,
                'saving_goal' => $budget->saving_goal / 100,
                'monthly_deposit' => $budget->monthly_deposit / 100,
                'duration' => $budget->duration,
                'is_shared' => $budget->is_shared,
                'current_balance' => $currentBalance,
                'progress_percentage' => $progressPercentage,
                'created_at' => $budget->created_at
            ],
            'transactions' => $transactions
        ]);
    }

    /**
     * Update budget details
     */
    public function updateBudget(Request $request, $id): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $budget = $user->budgets()->find($id);
        
        if (!$budget) {
            return response()->json(['error' => 'Budget not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'duration' => 'sometimes|date',
            'saving_goal' => 'sometimes|numeric|min:0',
            'monthly_deposit' => 'sometimes|numeric|min:0',
            'is_shared' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updateData = [];
        if ($request->has('name')) $updateData['name'] = $request->name;
        if ($request->has('duration')) $updateData['duration'] = $request->duration;
        if ($request->has('saving_goal')) $updateData['saving_goal'] = $request->saving_goal * 100;
        if ($request->has('monthly_deposit')) $updateData['monthly_deposit'] = $request->monthly_deposit * 100;
        if ($request->has('is_shared')) $updateData['is_shared'] = $request->is_shared;

        $budget->update($updateData);

        return response()->json([
            'message' => 'Budget updated successfully',
            'budget' => [
                'id' => $budget->id,
                'name' => $budget->name,
                'saving_goal' => $budget->saving_goal / 100,
                'monthly_deposit' => $budget->monthly_deposit / 100,
                'duration' => $budget->duration,
                'is_shared' => $budget->is_shared,
                'updated_at' => $budget->updated_at
            ]
        ]);
    }

    /**
     * Delete budget
     */
    public function deleteBudget($id): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $budget = $user->budgets()->find($id);
        
        if (!$budget) {
            return response()->json(['error' => 'Budget not found'], 404);
        }

        $budget->delete();

        return response()->json(['message' => 'Budget deleted successfully']);
    }

    /**
     * Create a transaction (deposit or withdrawal)
     */
    public function createTransaction(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validator = Validator::make($request->all(), [
            'budget_id' => 'required|exists:budgets,id',
            'type' => 'required|in:deposit,withdraw',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $budget = $user->budgets()->find($request->budget_id);
        
        if (!$budget) {
            return response()->json(['error' => 'Budget not found'], 404);
        }

        $transaction = $budget->transactions()->create([
            'user_id' => $user->id,
            'type' => $request->type,
            'amount' => $request->amount * 100,
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
        ]);

        return response()->json([
            'message' => 'Transaction created successfully',
            'transaction' => [
                'id' => $transaction->id,
                'type' => $transaction->type,
                'amount' => $transaction->amount / 100,
                'description' => $transaction->description,
                'transaction_date' => $transaction->transaction_date,
                'created_at' => $transaction->created_at
            ]
        ], 201);
    }

    /**
     * Get user's transactions
     */
    public function getUserTransactions(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $transactions = $user->transactions()->with('budget')->latest('transaction_date')->get()->map(function ($transaction) {
            return [
                'id' => $transaction->id,
                'type' => $transaction->type,
                'amount' => $transaction->amount / 100,
                'description' => $transaction->description,
                'transaction_date' => $transaction->transaction_date,
                'budget' => [
                    'id' => $transaction->budget->id,
                    'name' => $transaction->budget->name
                ],
                'created_at' => $transaction->created_at
            ];
        });

        return response()->json(['transactions' => $transactions]);
    }

    /**
     * Get budget transactions
     */
    public function getBudgetTransactions($budgetId): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $budget = $user->budgets()->find($budgetId);
        
        if (!$budget) {
            return response()->json(['error' => 'Budget not found'], 404);
        }

        $transactions = $budget->transactions()->latest('transaction_date')->get()->map(function ($transaction) {
            return [
                'id' => $transaction->id,
                'type' => $transaction->type,
                'amount' => $transaction->amount / 100,
                'description' => $transaction->description,
                'transaction_date' => $transaction->transaction_date,
                'created_at' => $transaction->created_at
            ];
        });

        return response()->json(['transactions' => $transactions]);
    }

    /**
     * Get user dashboard
     */
    public function getDashboard(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $budgets = $user->budgets()->with('transactions')->get();
        
        $totalBudgets = $budgets->count();
        $totalTransactions = $user->transactions()->count();
        
        $totalBalance = 0;
        $totalGoal = 0;
        
        foreach ($budgets as $budget) {
            $depositsTotal = $budget->transactions->where('type', 'deposit')->sum('amount');
            $withdrawalsTotal = $budget->transactions->where('type', 'withdraw')->sum('amount');
            $totalBalance += ($depositsTotal - $withdrawalsTotal) / 100;
            $totalGoal += $budget->saving_goal / 100;
        }

        $recentTransactions = $user->transactions()->with('budget')->latest('transaction_date')->limit(5)->get()->map(function ($transaction) {
            return [
                'id' => $transaction->id,
                'type' => $transaction->type,
                'amount' => $transaction->amount / 100,
                'description' => $transaction->description,
                'transaction_date' => $transaction->transaction_date,
                'budget' => [
                    'id' => $transaction->budget->id,
                    'name' => $transaction->budget->name
                ]
            ];
        });

        return response()->json([
            'summary' => [
                'total_budgets' => $totalBudgets,
                'total_transactions' => $totalTransactions,
                'total_balance' => $totalBalance,
                'total_goal' => $totalGoal,
                'progress_percentage' => $totalGoal > 0 ? ($totalBalance / $totalGoal) * 100 : 0
            ],
            'recent_transactions' => $recentTransactions
        ]);
    }
} 