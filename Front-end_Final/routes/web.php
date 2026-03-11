<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BudgetController;     
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// in routes/web.php

Route::get('/dashboard', function () {
    // This line gets the budgets for the logged-in user
    $budgets = auth()->user()->budgets()->latest()->get();
    
    // This line sends the $budgets variable to the view
    return view('dashboard', ['budgets' => $budgets]);
    
})->middleware(['auth', 'verified'])->name('dashboard');

// All routes for creating/viewing budgets will require login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // This single line creates routes for:
    // index, create, store, show, edit, update, destroy
    Route::resource('budgets', BudgetController::class);

    // ADD THIS NEW ROUTE: To show the deposit form for a specific budget
    Route::get('/budgets/{budget}/deposit', [\App\Http\Controllers\TransactionController::class, 'depositForm'])->name('transactions.deposit');

    // ADD THIS NEW ROUTE: To show the WITHDRAW form for a specific budget
    Route::get('/budgets/{budget}/withdraw', [\App\Http\Controllers\TransactionController::class, 'withdrawForm'])->name('transactions.withdraw');


    // Route for adding a deposit/withdrawal to a specific budget
    Route::post('/budgets/{budget}/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    
        // ADD THIS NEW ROUTE for the About Us page
    Route::get('/about', function () {
        return view('about');
    })->name('about');
});


require __DIR__.'/auth.php';
