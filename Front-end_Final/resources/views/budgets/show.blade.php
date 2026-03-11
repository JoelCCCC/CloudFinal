<x-app-layout>
    {{-- This main div will be placed in the content area of your layout --}}
    <div class="p-4 sm:p-6 lg:p-8">
        
        <!-- Header Section: Title and Tab Navigation -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">
                {{ $budget->name }} - Stream
            </h1>
            
            <!-- Tab Navigation -->
            <div class="flex items-center border-b border-gray-200 dark:border-slate-700">
                <a href="{{ route('budgets.show', $budget) }}" class="px-4 py-2 text-sm font-medium border-b-2 border-purple-500 text-purple-600 dark:text-purple-400">
                    STREAM
                </a>
                <a href="{{ route('transactions.deposit', $budget) }}" class="px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:border-slate-600 transition">
                    DEPOSIT
                </a>
                <a href="{{ route('transactions.withdraw', $budget) }}" class="px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:border-slate-600 transition">
                    WITHDRAW
                </a>
            </div>
        </div>

        <!-- Two-column grid for details and chart -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Left Column: Details and Transaction List -->
            <div class="space-y-6">
                <!-- Saving Goal Card -->
                <div class="bg-white dark:bg-slate-900/70 p-6 rounded-lg shadow-md">
                    <div class="flex justify-between items-start text-gray-700 dark:text-gray-300">
                        <div>
                            <h3 class="font-semibold text-lg">Saving Goal : ${{ number_format($savingGoal, 2) }}</h3>
                            <p class="font-semibold text-lg text-blue-600 dark:text-blue-400">Current : ${{ number_format($currentBalance, 2) }}</p>
                        </div>
                        <div class="text-right">
                            <h3 class="font-semibold text-lg">Monthly Deposit</h3>
                            <p class="text-lg">${{ number_format($budget->monthly_deposit / 100, 2) }}</p>
                        </div>
                    </div>
                    <!-- Progress Bar -->
                    <div class="mt-4 w-full bg-gray-200 dark:bg-slate-700 rounded-full h-2.5">
                        <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $progressPercentage }}%"></div>
                    </div>
                </div>

                <!-- Transaction List Card -->
                <div class="bg-white dark:bg-slate-900/70 p-6 rounded-lg shadow-md space-y-4 max-h-96 overflow-y-auto">
                    @forelse($transactions as $transaction)
                        <div class="flex justify-between items-center border-b border-gray-200 dark:border-slate-700 pb-3 last:border-b-0">
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $transaction->transaction_date->format('d/m/Y') }}</p>
                                <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $transaction->user->name }}</p>
                            </div>
                            <p class="font-semibold {{ $transaction->type === 'deposit' ? 'text-green-500' : 'text-red-500' }}">
                                {{ $transaction->type === 'deposit' ? '+' : '-' }} ${{ number_format($transaction->amount / 100, 2) }}
                            </p>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 dark:text-gray-400">No transactions yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Right Column: Chart -->
            <div class="bg-white dark:bg-slate-900/70 p-4 sm:p-6 rounded-lg shadow-md">
                <div class="text-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white">SAVING FOR {{ strtoupper($budget->name) }}</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Budget Plan Savings Progress (Goal: ${{ number_format($savingGoal, 2) }})</p>
                </div>
                <div id="progressChart"></div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartData = {!! json_encode($chartData) !!};
            const isDarkMode = document.documentElement.classList.contains('dark');

            const options = {
                series: [{ name: 'Savings', data: chartData }],
                chart: { type: 'area', height: 420, background: 'transparent', zoom: { enabled: false }, toolbar: { show: false }},
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2 },
                colors: ['#3B82F6'], // blue-500
                xaxis: {
                    type: 'datetime',
                    labels: {
                        datetimeUTC: false,
                        style: { colors: isDarkMode ? '#94a3b8' : '#475569' }
                    },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        formatter: (val) => '$' + val.toLocaleString(),
                        style: { colors: isDarkMode ? '#94a3b8' : '#475569' }
                    }
                },
                tooltip: {
                    theme: isDarkMode ? 'dark' : 'light',
                    x: { format: 'dd MMM yyyy' },
                },
                grid: {
                    borderColor: isDarkMode ? '#334155' : '#E2E8F0'
                }
            };

            const chart = new ApexCharts(document.querySelector("#progressChart"), options);
            chart.render();
        });
    </script>
</x-app-layout>