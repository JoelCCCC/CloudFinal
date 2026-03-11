<x-app-layout>
    <div class="relative h-full">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1552152370-fb05b25ff17d?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Ymx1ZSUyMGxhbmRzY2FwZXxlbnwwfHwwfHx8MA%3D%3D" 
                 alt="Blue mountain landscape background" 
                 class="w-full h-full object-cover">
        </div>

        <!-- Main Content Area -->
        <div class="relative z-10 p-4 sm:p-6 lg:p-8 space-y-6">
            <div class="text-sm text-white/80 dark:text-gray-300">
                Creating Budget
            </div>
            
            <div class="bg-white/30 dark:bg-slate-800/30 backdrop-blur-xl rounded-3xl shadow-2xl p-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                    
                    <!-- Left Column: The Form -->
                    <form method="POST" action="{{ route('budgets.store') }}" class="space-y-4">
                        @csrf

                        <!-- Budgeting Name -->
                        <div class="bg-white/70 dark:bg-slate-900/50 p-3 rounded-lg border-2 border-blue-400">
                            <label for="name" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Budgeting Name</label>
                            <input type="text" name="name" id="name" required
                                   class="mt-1 block w-full bg-transparent border-0 p-0 text-gray-900 dark:text-gray-200 placeholder-gray-500 focus:ring-0 sm:text-sm" placeholder="Enter Name">
                        </div>

                        <!-- Duration -->
                        <div class="bg-white/70 dark:bg-slate-900/50 p-3 rounded-lg">
                            <label for="duration" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Duration (End Date)</label>
                            {{-- ID ADDED --}}
                            <input type="date" name="duration" id="duration" required
                                   class="mt-1 block w-full bg-transparent border-0 p-0 text-gray-900 dark:text-gray-200 placeholder-gray-500 focus:ring-0 sm:text-sm">
                        </div>

                        <!-- Saving Goal -->
                        <div class="bg-white/70 dark:bg-slate-900/50 p-3 rounded-lg">
                            <label for="saving_goal" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Saving Goal</label>
                            <div class="relative mt-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-1"><span class="text-gray-500 sm:text-sm">$</span></div>
                                {{-- ID ADDED --}}
                                <input type="number" name="saving_goal" id="saving_goal" step="0.01" required
                                       class="block w-full bg-transparent border-0 py-0 pl-5 text-gray-900 dark:text-gray-200 placeholder-gray-500 focus:ring-0 sm:text-sm" placeholder="Enter Amount">
                            </div>
                        </div>

                        {{-- NEW CALCULATE BUTTON --}}
                        <div class="text-center">
                            <button type="button" id="calculate-btn" class="px-6 py-2 bg-slate-600 text-white font-bold rounded-lg shadow hover:bg-slate-700 transition">
                                CALCULATE
                            </button>
                        </div>
                        
                        <!-- Monthly Deposit -->
                        <div class="bg-white/70 dark:bg-slate-900/50 p-3 rounded-lg">
                            <label for="monthly_deposit" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Monthly Deposit</label>
                             <div class="relative mt-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-1"><span class="text-gray-500 sm:text-sm">$</span></div>
                                {{-- ID ADDED --}}
                                <input type="number" name="monthly_deposit" id="monthly_deposit" step="0.01" required
                                       class="block w-full bg-transparent border-0 py-0 pl-5 text-gray-900 dark:text-gray-200 placeholder-gray-500 focus:ring-0 sm:text-sm" placeholder="Enter Amount">
                            </div>
                        </div>
                        
                       <!-- NEW Share Toggle and Action Buttons -->
<div class="pt-4 space-y-6">
    <!-- Share Toggle Switch -->
    <div class="flex items-center justify-between bg-white/70 dark:bg-slate-900/50 p-3 rounded-lg">
        <label for="is_shared" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Share with Partner</label>
        <label for="is_shared" class="relative inline-flex items-center cursor-pointer">
            {{-- This is a hidden checkbox that will send '1' when checked --}}
            <input type="checkbox" value="1" name="is_shared" id="is_shared" class="sr-only peer">
            {{-- This is the visual part of the toggle --}}
            <div class="w-11 h-6 bg-gray-300 dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-500"></div>
        </label>
    </div>

    <!-- Create Button -->
    <div class="text-center">
        <button type="submit" class="w-full text-center py-3 bg-blue-500 text-white font-bold rounded-lg shadow hover:bg-blue-600 transition">
            CREATE
        </button>
    </div>
</div>
                    </form>

                    <!-- Right Column: Preview Card -->
                    <div class="hidden lg:block ...">
                        {{-- The preview card code remains the same --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ADD THIS SCRIPT AT THE BOTTOM --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get the elements we need
            const calculateBtn = document.getElementById('calculate-btn');
            const savingGoalInput = document.getElementById('saving_goal');
            const durationInput = document.getElementById('duration');
            const monthlyDepositInput = document.getElementById('monthly_deposit');

            // Add a click event listener to the button
            calculateBtn.addEventListener('click', function() {
                // Get the values from the inputs
                const savingGoal = parseFloat(savingGoalInput.value);
                const endDate = new Date(durationInput.value);
                const today = new Date();

                // Validate the inputs
                if (isNaN(savingGoal) || savingGoal <= 0) {
                    alert('Please enter a valid saving goal.');
                    return;
                }
                if (isNaN(endDate.getTime()) || endDate <= today) {
                    alert('Please select a future date for the duration.');
                    return;
                }

                // Calculate the difference in months
                const years = endDate.getFullYear() - today.getFullYear();
                const months = years * 12 + (endDate.getMonth() - today.getMonth());

                if (months <= 0) {
                     alert('The end date must be at least one month in the future.');
                     return;
                }

                // Calculate the monthly deposit
                const monthlyDeposit = savingGoal / months;

                // Set the value in the monthly deposit input field, rounded to 2 decimal places
                monthlyDepositInput.value = monthlyDeposit.toFixed(2);
            });
        });
    </script>
</x-app-layout>