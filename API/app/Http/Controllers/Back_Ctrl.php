<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Budget;
use App\Models\Transaction;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class Back_Ctrl extends Controller
{
    /**
     * Admin registration
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $admin->createToken('admin_token')->plainTextToken;

        return response()->json([
            'message' => 'Admin registered successfully',
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
            ],
            'token' => $token
        ], 201);
    }

    /**
     * Admin login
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

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $token = $admin->createToken('admin_token')->plainTextToken;

        return response()->json([
            'message' => 'Admin login successful',
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
            ],
            'token' => $token
        ]);
    }

    /**
     * Admin logout
     */
    public function logout(): JsonResponse
    {
        $admin = Auth::user();
        $admin->tokens()->delete();

        return response()->json(['message' => 'Admin logged out successfully']);
    }

    /**
     * Get admin profile
     */
    public function getAdminProfile($id): JsonResponse
    {
        $admin = Auth::user();
        
        if (!$admin) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $adminProfile = Admin::find($id);
        
        if (!$adminProfile) {
            return response()->json(['error' => 'Admin not found'], 404);
        }

        return response()->json([
            'admin' => [
                'id' => $adminProfile->id,
                'name' => $adminProfile->name,
                'email' => $adminProfile->email,
                'created_at' => $adminProfile->created_at
            ]
        ]);
    }

    /**
     * Get admin dashboard statistics
     */
    public function getDashboardStats(): JsonResponse
    {
        $admin = Auth::user();
        
        if (!$admin) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Core metrics
        $totalUsers = User::count();
        $totalBudgets = Budget::count();
        $totalTransactions = Transaction::count();
        $activeUsers = Transaction::where('created_at', '>=', now()->subDays(30))->distinct('user_id')->count();
        $newUsersToday = User::whereDate('created_at', today())->count();

        // Percentage change calculations
        $newUsersYesterday = User::whereDate('created_at', today()->subDay())->count();
        $newUsersThisMonth = User::where('created_at', '>=', now()->startOfMonth())->count();
        $newUsersLastMonth = User::whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->count();
        $newBudgetsThisMonth = Budget::where('created_at', '>=', now()->startOfMonth())->count();
        $newBudgetsLastMonth = Budget::whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->count();

        return response()->json([
            'metrics' => [
                'total_users' => $totalUsers,
                'active_users' => $activeUsers,
                'new_users_today' => $newUsersToday,
                'total_budgets' => $totalBudgets,
                'total_transactions' => $totalTransactions,
            ],
            'growth_stats' => [
                'total_users_growth' => $this->calculatePercentageChange($newUsersThisMonth, $newUsersLastMonth),
                'budget_plan_growth' => $this->calculatePercentageChange($newBudgetsThisMonth, $newBudgetsLastMonth),
                'new_users_vs_yesterday' => $this->calculatePercentageChange($newUsersToday, $newUsersYesterday),
            ]
        ]);
    }

    /**
     * Get all users with pagination
     */
    public function getUsers(Request $request): JsonResponse
    {
        $admin = Auth::user();
        
        if (!$admin) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $perPage = $request->get('per_page', 15);
        $users = User::withCount(['budgets', 'transactions'])
            ->with(['budgets' => function ($query) {
                $query->latest()->limit(5);
            }])
            ->latest()
            ->paginate($perPage);

        $usersData = $users->getCollection()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'budgets_count' => $user->budgets_count,
                'transactions_count' => $user->transactions_count,
                'last_login_at' => $user->last_login_at,
                'created_at' => $user->created_at,
                'recent_budgets' => $user->budgets->map(function ($budget) {
                    return [
                        'id' => $budget->id,
                        'name' => $budget->name,
                        'saving_goal' => $budget->saving_goal / 100,
                        'created_at' => $budget->created_at
                    ];
                })
            ];
        });

        return response()->json([
            'users' => $usersData,
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem(),
            ]
        ]);
    }

    /**
     * Get user details with budgets and transactions
     */
    public function getUserDetails($id): JsonResponse
    {
        $admin = Auth::user();
        
        if (!$admin) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = User::with(['budgets.transactions'])->find($id);
        
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $budgetsData = $user->budgets->map(function ($budget) {
            $depositsTotal = $budget->transactions->where('type', 'deposit')->sum('amount');
            $withdrawalsTotal = $budget->transactions->where('type', 'withdraw')->sum('amount');
            $currentBalance = ($depositsTotal - $withdrawalsTotal) / 100;
            $progressPercentage = ($budget->saving_goal > 0) ? ($currentBalance * 100 / ($budget->saving_goal / 100)) : 0;

            return [
                'id' => $budget->id,
                'name' => $budget->name,
                'saving_goal' => $budget->saving_goal / 100,
                'monthly_deposit' => $budget->monthly_deposit / 100,
                'duration' => $budget->duration,
                'is_shared' => $budget->is_shared,
                'current_balance' => $currentBalance,
                'progress_percentage' => $progressPercentage,
                'transactions_count' => $budget->transactions->count(),
                'created_at' => $budget->created_at,
                'recent_transactions' => $budget->transactions->take(5)->map(function ($transaction) {
                    return [
                        'id' => $transaction->id,
                        'type' => $transaction->type,
                        'amount' => $transaction->amount / 100,
                        'description' => $transaction->description,
                        'transaction_date' => $transaction->transaction_date,
                        'created_at' => $transaction->created_at
                    ];
                })
            ];
        });

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'last_login_at' => $user->last_login_at,
                'created_at' => $user->created_at,
                'total_budgets' => $user->budgets->count(),
                'total_transactions' => $user->transactions->count(),
            ],
            'budgets' => $budgetsData
        ]);
    }

    /**
     * Get system statistics
     */
    public function getSystemStats(): JsonResponse
    {
        $admin = Auth::user();
        
        if (!$admin) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Monthly statistics for the last 6 months
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyStats[] = [
                'month' => $date->format('Y-m'),
                'new_users' => User::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'new_budgets' => Budget::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'new_transactions' => Transaction::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
            ];
        }

        // Top users by transaction count
        $topUsers = User::withCount('transactions')
            ->orderBy('transactions_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'transactions_count' => $user->transactions_count,
                ];
            });

        return response()->json([
            'monthly_stats' => $monthlyStats,
            'top_users' => $topUsers,
            'total_amount_transacted' => Transaction::sum('amount') / 100,
            'average_transaction_amount' => Transaction::avg('amount') / 100,
        ]);
    }

    /**
     * Get admin timeline
     */
    public function getTimeline(): JsonResponse
    {
        $admin = Auth::user();
        
        if (!$admin) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Get recent activities
        $recentUsers = User::latest()->limit(5)->get()->map(function ($user) {
            return [
                'type' => 'user_registered',
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at
            ];
        });

        $recentBudgets = Budget::with('user')->latest()->limit(5)->get()->map(function ($budget) {
            return [
                'type' => 'budget_created',
                'id' => $budget->id,
                'name' => $budget->name,
                'user' => [
                    'id' => $budget->user->id,
                    'name' => $budget->user->name
                ],
                'created_at' => $budget->created_at
            ];
        });

        $recentTransactions = Transaction::with(['user', 'budget'])->latest()->limit(5)->get()->map(function ($transaction) {
            return [
                'type' => 'transaction_created',
                'id' => $transaction->id,
                'amount' => $transaction->amount / 100,
                'type_transaction' => $transaction->type,
                'user' => [
                    'id' => $transaction->user->id,
                    'name' => $transaction->user->name
                ],
                'budget' => [
                    'id' => $transaction->budget->id,
                    'name' => $transaction->budget->name
                ],
                'created_at' => $transaction->created_at
            ];
        });

        // Combine and sort by created_at
        $timeline = collect([$recentUsers, $recentBudgets, $recentTransactions])
            ->flatten(1)
            ->sortByDesc('created_at')
            ->take(15)
            ->values();

        return response()->json([
            'timeline' => $timeline
        ]);
    }

    /**
     * Helper function to calculate percentage change
     */
    private function calculatePercentageChange($current, $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }
        return (($current - $previous) / $previous) * 100;
    }
} 