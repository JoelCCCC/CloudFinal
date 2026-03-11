<x-app-layout>
    {{-- Main container that fills the content area --}}
    <div class="p-4 sm:p-6 lg:p-8">
        
        <!-- Header Section: Title and Tab Navigation -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">
                {{-- FIX #1: The title is now correctly "Deposit" --}}
                {{ $budget->name }} - Deposit
            </h1>
            
            <!-- FIX #2: The tab navigation is now present -->
            <div class="flex items-center border-b border-gray-200 dark:border-slate-700">
                <a href="{{ route('budgets.show', $budget) }}" class="px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:border-slate-600 transition">
                    STREAM
                </a>
                {{-- This is now the active tab --}}
                <a href="{{ route('transactions.deposit', $budget) }}" class="px-4 py-2 text-sm font-medium border-b-2 border-purple-500 text-purple-600 dark:text-purple-400">
                    DEPOSIT
                </a>
                <a href="{{ route('transactions.withdraw', $budget) }}" class="px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:border-slate-600 transition">
                    WITHDRAW
                </a>
            </div>
        </div>

        <!-- Deposit Form Card -->
        <div class="max-w-xl mx-auto mt-8">
            {{-- FIX #3: The form is now styled correctly for light and dark modes --}}
            <form method="POST" action="{{ route('transactions.store', $budget) }}" class="bg-white dark:bg-slate-900/70 shadow-md rounded-lg p-8 space-y-6">
                @csrf

                {{-- This hidden input correctly identifies the transaction type --}}
                <input type="hidden" name="type" value="deposit">

                {{-- Amount Input --}}
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Amount</label>
                    <input type="number" name="amount" id="amount" step="0.01" required
                           class="w-full px-4 py-2 bg-gray-50 dark:bg-slate-800 border border-gray-300 dark:border-slate-600 rounded-md text-gray-900 dark:text-gray-200 focus:ring-purple-500 focus:border-purple-500 transition"
                           placeholder="Enter amount to deposit">
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>
                
                {{-- Optional Description Input --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description (Optional)</label>
                    <input type="text" name="description" id="description"
                           class="w-full px-4 py-2 bg-gray-50 dark:bg-slate-800 border border-gray-300 dark:border-slate-600 rounded-md text-gray-900 dark:text-gray-200 focus:ring-purple-500 focus:border-purple-500 transition"
                           placeholder="e.g., Paycheck, Gift">
                </div>

                <!-- Deposit Button -->
                <div class="text-center pt-4">
                    <button type="submit" class="w-full sm:w-auto px-10 py-3 bg-green-500 text-white font-bold rounded-lg shadow hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition">
                        DEPOSIT
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>