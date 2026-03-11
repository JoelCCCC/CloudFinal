<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with statistics.
     */
    public function index()
    {
        // --- Core Metrics ---
        // These will all be 0 on a new application.
        $totalUsers = User::count();
        $totalBudgets = Budget::count();
        $totalTransactions = Transaction::count();
        $activeUsers = Transaction::where('created_at', '>=', now()->subDays(30))->distinct('user_id')->count();
        $newUsersToday = User::whereDate('created_at', today())->count();

        // --- Percentage Change Calculations ---
        $newUsersYesterday = User::whereDate('created_at', today()->subDay())->count();
        $newUsersThisMonth = User::where('created_at', '>=', now()->startOfMonth())->count();
        $newUsersLastMonth = User::whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->count();
        $newBudgetsThisMonth = Budget::where('created_at', '>=', now()->startOfMonth())->count();
        $newBudgetsLastMonth = Budget::whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->count();
        
        // --- Pass all data to the view ---
        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'newUsersToday' => $newUsersToday,
            'totalBudgets' => $totalBudgets,
            'totalTransactions' => $totalTransactions,
            // The stats array holds our percentage calculations.
            'stats' => [
                'totalUsersGrowth' => $this->calculatePercentageChange($newUsersThisMonth, $newUsersLastMonth),
                'budgetPlanGrowth' => $this->calculatePercentageChange($newBudgetsThisMonth, $newBudgetsLastMonth),
                'newUsersVsYesterday' => $this->calculatePercentageChange($newUsersToday, $newUsersYesterday),
            ]
        ]);
    }

    /**
     * Helper function to calculate percentage change.
     * This safely handles cases where the previous value was 0, avoiding errors.
     */
    private function calculatePercentageChange($current, $previous): float
    {
        if ($previous == 0) {
            // If previous was 0, any new items are a 100% increase from a base of zero.
            // If current is also 0, the change is 0%.
            return $current > 0 ? 100.0 : 0.0;
        }
        return (($current - $previous) / $previous) * 100;
    }
}