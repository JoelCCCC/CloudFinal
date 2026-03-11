<?php

// app/Http/Controllers/TransactionController.php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Show the form for creating a new deposit.
     */
    public function depositForm(Budget $budget)
    {
        // Make sure the user is authorized to deposit into this budget
        if (auth()->user()->id !== $budget->user_id) {
            abort(403);
        }

        // Return the view, passing the specific budget object
        return view('transactions.deposit', ['budget' => $budget]);
    }

       /**
     * ADD THIS NEW METHOD: Show the form for creating a new withdrawal.
     */
    public function withdrawForm(Budget $budget)
    {
        // Make sure the user is authorized to withdraw from this budget
        if (auth()->user()->id !== $budget->user_id) {
            abort(403);
        }

        // Return the view, passing the specific budget object
        return view('transactions.withdraw', ['budget' => $budget]);
    }

    public function store(Request $request, Budget $budget)
    {
        // Make sure the user is authorized
        if (auth()->user()->id !== $budget->user_id) {
            abort(403);
        }

        // Validate the incoming data
        $validated = $request->validate([
            'type' => 'required|in:deposit,withdraw',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255', // Optional description field
        ]);

        // Create the transaction and link it to the budget and user
        $budget->transactions()->create([
            'user_id' => auth()->user()->id,
            'type' => $validated['type'],
            'amount' => $validated['amount'] * 100, // Store in cents
            'description' => $validated['description'],
            'transaction_date' => now(),
        ]);

        // THIS IS THE KEY LINE:
        // It redirects back to the 'show' route (the Stream Page)
        // for the specific budget that was just updated.
        return redirect()->route('budgets.show', $budget)->with('success', 'Transaction recorded successfully!');
    }
}
