<?php

// app/Http/Controllers/BudgetController.php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    // ... other methods like index, create, store ...

    /**
     * Display the specified budget's stream page.
     */
        public function create()
    {
        // This method simply returns the view with the form.
        return view('budgets.create');
    }

    /**
     * Store a newly created budget in storage.
     */
// app/Http/Controllers/BudgetController.php
public function store(Request $request)
{
    // 1. Validate the incoming form data.
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'duration' => 'required|date',
        'saving_goal' => 'required|numeric|min:0',
        'monthly_deposit' => 'required|numeric|min:0',
        //'is_shared' => 'nullable|boolean', // <-- Add validation for the new field
    ]);

    // 2. Get the authenticated user.
    $user = auth()->user();

    // 3. Create the new budget.
    $user->budgets()->create([
        'name' => $validated['name'],
        'duration' => $validated['duration'],
        'saving_goal' => $validated['saving_goal'] * 100,
        'monthly_deposit' => $validated['monthly_deposit'] * 100,
        // Check if the 'is_shared' checkbox was sent, default to false if not.
        //'is_shared' => $request->has('is_shared'), 
    ]);

    // 4. Redirect the user back to the dashboard.
    return redirect()->route('dashboard')->with('success', 'Budget created successfully!');
}

    public function show(Budget $budget)
    {
        // 1. Authorization: Ensure the logged-in user owns this budget.
        if (auth()->user()->id !== $budget->user_id) {
            abort(403, 'Unauthorized action.');
        }

        // 2. Fetch all transactions for this budget, newest first for the list.
        $transactions = $budget->transactions()->latest('transaction_date')->get();

        // 3. Calculate financial totals (assuming amounts are stored in cents).
        $depositsTotal = $transactions->where('type', 'deposit')->sum('amount');
        $withdrawalsTotal = $transactions->where('type', 'withdraw')->sum('amount');
        $currentBalance = ($depositsTotal - $withdrawalsTotal);

        // 4. Calculate progress for the progress bar
        $progressPercentage = ($budget->saving_goal > 0) ? ($currentBalance / $budget->saving_goal) * 100 : 0;
        
        // 5. Prepare data for the chart (needs to be chronological)
        $chartTransactions = $budget->transactions()->orderBy('transaction_date', 'asc')->get();
        $cumulativeAmount = 0;
        $chartData = $chartTransactions->map(function ($transaction) use (&$cumulativeAmount) {
            $cumulativeAmount += ($transaction->type === 'deposit' ? $transaction->amount : -$transaction->amount);
            return [
                // ApexCharts expects a timestamp in milliseconds for the x-axis
                'x' => $transaction->transaction_date->getTimestamp() * 1000, 
                'y' => $cumulativeAmount / 100 // Convert back to dollars for display
            ];
        });

        // 6. Pass all the prepared data to the view
        return view('budgets.show', [
            'budget' => $budget,
            'transactions' => $transactions,
            'currentBalance' => $currentBalance / 100,
            'savingGoal' => $budget->saving_goal / 100,
            'progressPercentage' => $progressPercentage,
            'chartData' => $chartData,
        ]);
    }

    // ... other methods like edit, update, destroy ...
}
